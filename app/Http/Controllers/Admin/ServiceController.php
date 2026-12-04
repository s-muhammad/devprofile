<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    /**
     * Display a listing of the services.
     */
    public function index()
    {
        $services = Service::ordered()->paginate(10);

        return view('admin.services.index', compact('services'));
    }

    /**
     * Show the form for creating a new service.
     */
    public function create()
    {
        return view('admin.services.create');
    }

    /**
     * Store a newly created service in storage.
     */
    public function store(Request $request)
    {
        $data = $this->validated($request);

        $data['slug'] = $this->uniqueSlug($data['slug'] ?: $data['title']);
        $data['image'] = $request->hasFile('image')
            ? $this->uploader($request->file('image'))
            : null;

        Service::create($data);

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'خدمت جدید با موفقیت ایجاد شد.');
    }

    /**
     * Show the form for editing the specified service.
     */
    public function edit(Service $service)
    {
        return view('admin.services.edit', compact('service'));
    }

    /**
     * Update the specified service in storage.
     */
    public function update(Request $request, Service $service)
    {
        $data = $this->validated($request);

        $data['slug'] = $this->uniqueSlug($data['slug'] ?: $data['title'], $service->id);
        $data['image'] = $service->image;

        if ($request->hasFile('image')) {
            $this->deleteImage($service->image);
            $data['image'] = $this->uploader($request->file('image'));
        } elseif ($request->boolean('remove_image')) {
            $this->deleteImage($service->image);
            $data['image'] = null;
        }

        $service->update($data);

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'خدمت با موفقیت بروزرسانی شد.');
    }

    /**
     * Toggle the active/inactive status of the service.
     */
    public function toggleActive(Service $service)
    {
        $service->update(['is_active' => ! $service->is_active]);

        $message = $service->is_active
            ? 'خدمت فعال شد و در سایت نمایش داده می‌شود.'
            : 'خدمت غیرفعال شد و از سایت پنهان می‌شود.';

        return back()->with('success', $message);
    }

    /**
     * Remove the specified service from storage.
     */
    public function destroy(Service $service)
    {
        $this->deleteImage($service->image);
        $service->delete();

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'خدمت با موفقیت حذف شد.');
    }

    /**
     * Validate and normalize the request data.
     */
    private function validated(Request $request): array
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|alpha_dash',
            'tagline' => 'nullable|string|max:255',
            'summary' => 'nullable|string|max:500',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:4096',
            'remove_image' => 'nullable|boolean',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'description' => 'nullable|string',
            'chips' => 'nullable|string',
            'features' => 'nullable|string',
            'deliverables' => 'nullable|string',
            'process' => 'nullable|string',
            'faqs' => 'nullable|string',
            'related' => 'nullable|string',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        return [
            'title' => $validated['title'],
            'slug' => $validated['slug'] ?? null,
            'tagline' => $validated['tagline'] ?? null,
            'summary' => $validated['summary'] ?? null,
            'meta_title' => $validated['meta_title'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
            'description' => $validated['description'] ?? null,
            'chips' => $this->parseLines($validated['chips'] ?? null),
            'features' => $this->parsePairs($validated['features'] ?? null, 'title', 'text'),
            'deliverables' => $this->parseLines($validated['deliverables'] ?? null),
            'process' => $this->parsePairs($validated['process'] ?? null, 'title', 'text'),
            'faqs' => $this->parsePairs($validated['faqs'] ?? null, 'q', 'a'),
            'related' => $this->parseList($validated['related'] ?? null),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ];
    }

    /**
     * Split a textarea into a clean list (one item per line or comma separated).
     */
    private function parseLines(?string $value): array
    {
        if (blank($value)) {
            return [];
        }

        return collect(preg_split('/[\r\n,]+/', $value))
            ->map(fn ($item) => trim($item))
            ->filter()
            ->values()
            ->all();
    }

    /**
     * Split a comma separated list of slugs.
     */
    private function parseList(?string $value): array
    {
        return collect(preg_split('/[\r\n,]+/', (string) $value))
            ->map(fn ($item) => Str::slug(trim($item)))
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    /**
     * Parse lines formatted as "key | value" into structured arrays.
     */
    private function parsePairs(?string $value, string $key, string $second): array
    {
        if (blank($value)) {
            return [];
        }

        return collect(preg_split('/\r?\n/', $value))
            ->map(function ($line) use ($key, $second) {
                $line = trim($line);

                if ($line === '') {
                    return null;
                }

                [$first, $rest] = array_pad(explode('|', $line, 2), 2, '');

                return [
                    $key => trim($first),
                    $second => trim($rest),
                ];
            })
            ->filter(fn ($item) => $item !== null && $item[$key] !== '')
            ->values()
            ->all();
    }

    /**
     * Generate a unique slug for the service.
     */
    private function uniqueSlug(string $value, ?int $ignoreId = null): string
    {
        $base = Str::slug($value);

        if ($base === '') {
            $base = 'service';
        }

        $slug = $base;
        $counter = 1;

        while (
            Service::where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }

    /**
     * Store the uploaded image in the public directory.
     */
    private function uploader($file): string
    {
        $path = 'uploads/services/';
        $filename = time() . '-' . Str::random(6) . '.' . $file->getClientOriginalExtension();
        $file->move($path, $filename);

        return $path . $filename;
    }

    /**
     * Delete a service image from the public directory.
     */
    private function deleteImage(?string $image): void
    {
        if (blank($image)) {
            return;
        }

        $path = public_path($image);

        if (File::exists($path)) {
            File::delete($path);
        }
    }
}
