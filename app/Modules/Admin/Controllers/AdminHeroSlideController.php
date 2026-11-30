<?php

namespace App\Modules\Admin\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Shared\Media\ImageUploader;
use App\Modules\Store\Models\HeroSlide;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AdminHeroSlideController extends Controller
{
    public function index()
    {
        $slides = HeroSlide::orderBy('sort_order')->orderBy('id')->get();

        return view('admin.store.slides.index', compact('slides'));
    }

    public function create()
    {
        $slide = new HeroSlide([
            'is_active' => true,
            'cta_label' => 'Belanja Sekarang',
            'cta_url' => '/collections',
            'display_mode' => 'cover',
            'sort_order' => (HeroSlide::max('sort_order') ?? 0) + 10,
        ]);

        return view('admin.store.slides.form', compact('slide'));
    }

    public function store(Request $request)
    {
        $slide = HeroSlide::create($this->validated($request));

        return redirect()->route('admin.store.slides.index')->with('success', "Slide hero '{$slide->title}' ditambahkan.");
    }

    public function edit(int $id)
    {
        $slide = HeroSlide::findOrFail($id);

        return view('admin.store.slides.form', compact('slide'));
    }

    public function update(Request $request, int $id)
    {
        $slide = HeroSlide::findOrFail($id);
        $slide->update($this->validated($request, $slide));

        return redirect()->route('admin.store.slides.index')->with('success', "Slide hero '{$slide->title}' diperbarui.");
    }

    public function toggle(int $id)
    {
        $slide = HeroSlide::findOrFail($id);
        $slide->update(['is_active' => ! $slide->is_active]);

        return back()->with('success', "Slide '{$slide->title}' " . ($slide->is_active ? 'ditampilkan' : 'disembunyikan') . '.');
    }

    public function destroy(int $id)
    {
        $slide = HeroSlide::findOrFail($id);
        ImageUploader::delete($slide->media_path);
        $slide->delete();

        return back()->with('success', "Slide '{$slide->title}' dihapus.");
    }

    private function validated(Request $request, ?HeroSlide $slide = null): array
    {
        $safeUrl = function (string $attribute, $value, \Closure $fail) {
            if ($value === null || $value === '') {
                return;
            }
            $ok = str_starts_with($value, '/')
                || str_starts_with($value, '#')
                || (filter_var($value, FILTER_VALIDATE_URL) && preg_match('#^https?://#i', $value));
            if (! $ok) {
                $fail('URL tombol harus diawali /, #, http://, atau https://.');
            }
        };

        $request->validate([
            'eyebrow' => 'nullable|string|max:100',
            'title' => 'required|string|max:180',
            'subtitle' => 'nullable|string|max:400',
            'cta_label' => 'required|string|max:60',
            'cta_url' => ['required', 'string', 'max:255', $safeUrl],
            'secondary_label' => 'nullable|string|max:60',
            'secondary_url' => ['nullable', 'string', 'max:255', $safeUrl],
            'display_mode' => 'required|in:cover,contain',
            'sort_order' => 'nullable|integer|between:0,100000',
            'is_active' => 'nullable|boolean',
            'media_file' => 'nullable|file|mimes:jpg,jpeg,png,webp,avif,mp4,webm|max:20480',
            'media_path' => 'nullable|string|max:500',
        ]);

        $mediaPath = $slide?->media_path;
        $mediaType = $slide?->media_type ?? 'image';

        if ($request->hasFile('media_file')) {
            $file = $request->file('media_file');
            $ext = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension() ?: 'jpg');
            if (in_array($ext, ['mp4', 'webm'], true)) {
                $dir = public_path('uploads/slides');
                if (! is_dir($dir)) {
                    mkdir($dir, 0755, true);
                }
                $name = strtolower((string) Str::ulid()) . '.' . $ext;
                $file->move($dir, $name);
                $mediaPath = '/uploads/slides/' . $name;
                $mediaType = 'video';
            } else {
                $mediaPath = ImageUploader::store($file, 'slides');
                $mediaType = 'image';
            }
            if ($slide && $slide->media_path !== $mediaPath) {
                ImageUploader::delete($slide->media_path);
            }
        } elseif ($request->filled('media_path')) {
            $mediaPath = $request->input('media_path');
            $mediaType = Str::endsWith(strtolower($mediaPath), ['.mp4', '.webm']) ? 'video' : 'image';
        }

        if (empty($mediaPath)) {
            throw ValidationException::withMessages(['media_file' => 'Unggah gambar/video banner atau isi path media.']);
        }

        return [
            'eyebrow' => $request->input('eyebrow'),
            'title' => $request->input('title'),
            'subtitle' => $request->input('subtitle'),
            'cta_label' => $request->input('cta_label'),
            'cta_url' => $request->input('cta_url'),
            'secondary_label' => $request->input('secondary_label'),
            'secondary_url' => $request->input('secondary_url'),
            'display_mode' => $request->input('display_mode', 'cover'),
            'media_path' => $mediaPath,
            'media_type' => $mediaType,
            'sort_order' => (int) $request->input('sort_order', 0),
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
