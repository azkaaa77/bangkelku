<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mechanic;
use App\Models\Product;
use App\Models\ServicePackage;
use App\Models\Transaction;
use App\Services\OrderProcessingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;

class TransactionController extends Controller
{
    public function __construct(
        protected OrderProcessingService $orderProcessingService,
    ) {}

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');

        $transactions = Transaction::query()
            ->with(['mechanic', 'items', 'timelines'])
            ->when($search !== '', function ($q) use ($search): void {
                $q->where(function ($sub) use ($search): void {
                    $sub->where('invoice_code', 'like', "%{$search}%")
                        ->orWhere('customer_name', 'like', "%{$search}%")
                        ->orWhere('customer_phone', 'like', "%{$search}%");
                });
            })
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $statusSummary = [];
        foreach (Transaction::STATUSES as $key => $label) {
            $statusSummary[$key] = [
                'label' => $label,
                'count' => Transaction::where('status', $key)->count(),
            ];
        }

        return view('admin.transactions.index', [
            'transactions' => $transactions,
            'mechanics' => Mechanic::active()->orderBy('name')->get(),
            'products' => Product::active()->orderBy('name')->get(),
            'servicePackages' => ServicePackage::active()->orderBy('name')->get(),
            'search' => $search,
            'status' => $status,
            'statusSummary' => $statusSummary,
            'totalOrders' => Transaction::count(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_phone' => ['required', 'string', 'max:32'],
            'complaint' => ['nullable', 'string', 'max:1000'],
            'product_id' => ['nullable', 'exists:products,id'],
            'product_qty' => ['nullable', 'integer', 'min:1', 'max:50'],
            'service_package_id' => ['nullable', 'exists:service_packages,id'],
        ]);

        $items = [];
        if (! empty($validated['product_id'])) {
            $items[] = [
                'type' => 'product',
                'id' => (int) $validated['product_id'],
                'quantity' => (int) ($validated['product_qty'] ?? 1),
            ];
        }
        if (! empty($validated['service_package_id'])) {
            $items[] = [
                'type' => 'service',
                'id' => (int) $validated['service_package_id'],
                'quantity' => 1,
            ];
        }

        if ($items === []) {
            return back()->withErrors(['items' => 'Pilih minimal satu sparepart atau paket servis.']);
        }

        try {
            $transaction = $this->orderProcessingService->createFromCart(
                Auth::user(),
                $items,
                $validated
            );
            $this->orderProcessingService->updateStatus(
                $transaction,
                Auth::user(),
                'antre',
                'unpaid',
                null,
                'Antrean servis dicatat langsung oleh staf bengkel.'
            );
        } catch (RuntimeException $e) {
            return back()->withErrors(['items' => $e->getMessage()]);
        }

        return back()->with('status', "Order {$transaction->invoice_code} berhasil dibuat.");
    }

    public function updateStatus(Request $request, Transaction $transaction): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(Transaction::STATUSES))],
            'payment_status' => ['required', Rule::in(['unpaid', 'paid'])],
            'mechanic_id' => ['nullable', 'exists:mechanics,id'],
            'timeline_note' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $this->orderProcessingService->updateStatus(
                $transaction,
                Auth::user(),
                $validated['status'],
                $validated['payment_status'],
                ! empty($validated['mechanic_id']) ? (int) $validated['mechanic_id'] : null,
                $validated['timeline_note'] ?? null
            );
        } catch (RuntimeException $e) {
            return back()->withErrors(['status' => $e->getMessage()]);
        }

        return back()->with('status', "Status {$transaction->invoice_code} berhasil diperbarui.");
    }

    public function destroy(Transaction $transaction): RedirectResponse
    {
        if (! in_array($transaction->status, ['pending_wa', 'dibatalkan'], true)) {
            return back()->withErrors(['transaction' => 'Hanya order berstatus Menunggu WA atau Dibatalkan yang dapat dihapus.']);
        }

        $transaction->delete();

        return back()->with('status', 'Transaksi berhasil dihapus.');
    }
}
