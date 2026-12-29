<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mechanic;
use App\Services\ImageStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MechanicController extends Controller
{
    public function __construct(
        protected ImageStorageService $imageStorageService,
    ) {}

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $mechanics = Mechanic::query()
            ->withCount(['transactions as active_jobs_count' => fn ($q) => $q->whereIn('status', ['antre', 'proses'])])
            ->withCount(['transactions as completed_jobs_count' => fn ($q) => $q->whereIn('status', ['selesai', 'lunas'])])
            ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.mechanics.index', [
            'mechanics' => $mechanics,
            'search' => $search,
            'activeCount' => Mechanic::where('is_active', true)->count(),
            'totalCount' => Mechanic::count(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'specialty' => ['nullable', 'string', 'max:140'],
            'phone' => ['nullable', 'string', 'max:32'],
            'is_active' => ['nullable', 'boolean'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $this->imageStorageService->store($request->file('photo'), 'mechanics');
        }

        Mechanic::create([
            'name' => $validated['name'],
            'specialty' => $validated['specialty'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'is_active' => $request->boolean('is_active', true),
            'photo_path' => $photoPath,
        ]);

        return back()->with('status', 'Mekanik berhasil ditambahkan.');
    }

    public function update(Request $request, Mechanic $mechanic): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'specialty' => ['nullable', 'string', 'max:140'],
            'phone' => ['nullable', 'string', 'max:32'],
            'is_active' => ['nullable', 'boolean'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_photo' => ['nullable', 'boolean'],
        ]);

        $photoPath = $mechanic->photo_path;
        if ($request->boolean('remove_photo') && $photoPath) {
            $this->imageStorageService->delete($photoPath);
            $photoPath = null;
        }

        if ($request->hasFile('photo')) {
            $photoPath = $this->imageStorageService->store($request->file('photo'), 'mechanics', $photoPath);
        }

        $mechanic->update([
            'name' => $validated['name'],
            'specialty' => $validated['specialty'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'is_active' => $request->boolean('is_active'),
            'photo_path' => $photoPath,
        ]);

        return back()->with('status', 'Data mekanik berhasil diperbarui.');
    }

    public function destroy(Mechanic $mechanic): RedirectResponse
    {
        $this->imageStorageService->delete($mechanic->photo_path);
        $mechanic->delete();

        return back()->with('status', 'Mekanik berhasil dihapus.');
    }
}
