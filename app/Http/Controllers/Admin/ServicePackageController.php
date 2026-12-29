<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServicePackage;
use App\Services\ImageStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ServicePackageController extends Controller
{
    public function __construct(
        protected ImageStorageService $imageStorageService,
    ) {}

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $packages = ServicePackage::query()
            ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->orderBy('price')
            ->paginate(15)
            ->withQueryString();

        return view('admin.services.index', [
            'packages' => $packages,
            'search' => $search,
            'activePackagesCount' => ServicePackage::where('is_active', true)->count(),
            'avgMinutes' => (int) round((float) ServicePackage::avg('estimated_minutes')),
            'avgPrice' => (int) round((float) ServicePackage::avg('price')),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:140'],
            'description' => ['nullable', 'string', 'max:2000'],
            'price' => ['required', 'integer', 'min:0'],
            'estimated_minutes' => ['required', 'integer', 'min:10', 'max:1440'],
            'is_active' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $this->imageStorageService->store($request->file('image'), 'services');
        }

        ServicePackage::create([
            'name' => $validated['name'],
            'slug' => $this->uniqueSlug($validated['name']),
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'estimated_minutes' => $validated['estimated_minutes'],
            'is_active' => $request->boolean('is_active', true),
            'image_path' => $imagePath,
        ]);

        return back()->with('status', 'Paket servis berhasil ditambahkan.');
    }

    public function update(Request $request, ServicePackage $servicePackage): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:140'],
            'description' => ['nullable', 'string', 'max:2000'],
            'price' => ['required', 'integer', 'min:0'],
            'estimated_minutes' => ['required', 'integer', 'min:10', 'max:1440'],
            'is_active' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
        ]);

        $imagePath = $servicePackage->image_path;
        if ($request->boolean('remove_image') && $imagePath) {
            $this->imageStorageService->delete($imagePath);
            $imagePath = null;
        }

        if ($request->hasFile('image')) {
            $imagePath = $this->imageStorageService->store($request->file('image'), 'services', $imagePath);
        }

        $servicePackage->update([
            'name' => $validated['name'],
            'slug' => $servicePackage->name === $validated['name'] ? $servicePackage->slug : $this->uniqueSlug($validated['name'], $servicePackage->id),
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'estimated_minutes' => $validated['estimated_minutes'],
            'is_active' => $request->boolean('is_active'),
            'image_path' => $imagePath,
        ]);

        return back()->with('status', 'Paket servis berhasil diperbarui.');
    }

    public function destroy(ServicePackage $servicePackage): RedirectResponse
    {
        $this->imageStorageService->delete($servicePackage->image_path);
        $servicePackage->delete();

        return back()->with('status', 'Paket servis berhasil dihapus.');
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $counter = 1;

        while (
            ServicePackage::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
