<?php

namespace App\Modules\Admin\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Core\Models\Series;
use App\Modules\Shared\Media\ImageUploader;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Kelola seri koleksi + banner untuk bagian "Shop by Collection" di beranda & filter katalog.
 */
class AdminSeriesController extends Controller
{
    public function index()
    {
        $series = Series::withCount('products')->orderByDesc('is_active')->orderBy('name')->get();

        return view('admin.store.series.index', compact('series'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['code'] = Str::upper(Str::slug($request->input('code') ?: $data['name'], '-'));
        $request->merge(['code' => $data['code']])->validate(['code' => 'unique:series,code'], ['code.unique' => 'Kode seri sudah dipakai.']);

        if ($request->hasFile('banner_file')) {
            $data['banner_image'] = ImageUploader::store($request->file('banner_file'), 'series');
        }
        $data['ulid'] = (string) Str::ulid();
        $data['is_active'] = true;
        Series::create($data);

        return back()->with('success', "Koleksi '{$data['name']}' ditambahkan.");
    }

    public function edit(int $id)
    {
        return view('admin.store.series.edit', ['collection' => Series::withCount('products')->findOrFail($id)]);
    }

    public function update(Request $request, int $id)
    {
        $collection = Series::findOrFail($id);
        $data = $this->validated($request, $collection);
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('banner_file')) {
            ImageUploader::delete($collection->banner_image);
            $data['banner_image'] = ImageUploader::store($request->file('banner_file'), 'series');
        } elseif ($request->boolean('remove_banner')) {
            ImageUploader::delete($collection->banner_image);
            $data['banner_image'] = null;
        }

        $collection->update($data);

        return redirect()->route('admin.store.series.index')->with('success', "Koleksi '{$collection->name}' diperbarui.");
    }

    private function validated(Request $request, ?Series $series = null): array
    {
        $request->validate([
            'name' => 'required|string|max:150',
            'code' => ['nullable', 'string', 'max:50', Rule::unique('series', 'code')->ignore($series?->id)],
            'description' => 'nullable|string|max:500',
            'banner_file' => 'nullable|' . ImageUploader::RULE,
        ], ['banner_file.image' => 'Banner harus berupa gambar.', 'banner_file.max' => 'Ukuran banner maksimal 5 MB.']);

        return $request->only(['name', 'description']);
    }
}
