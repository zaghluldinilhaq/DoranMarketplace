<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Support\ImageStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BannerController extends Controller
{
    public function index(): View
    {
        $banners = Banner::orderBy('sort_order')->get();

        return view('admin.banners.index', compact('banners'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'badge_text' => ['nullable', 'string', 'max:60'],
            'image' => ['required_without:image_file', 'nullable', 'string', 'max:1000'],
            'image_file' => ['required_without:image', 'nullable', 'image', 'max:3072'],
            'link' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if ($request->hasFile('image_file')) {
            $validated['image'] = ImageStorage::storeUploaded($request->file('image_file'), 'banners');
        }
        unset($validated['image_file']);

        $validated['is_active'] = $request->boolean('is_active', true);
        Banner::create($validated);

        return back()->with('success', 'Banner slider ditambahkan.');
    }

    public function update(Request $request, Banner $banner): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'badge_text' => ['nullable', 'string', 'max:60'],
            'image' => ['nullable', 'string', 'max:1000'],
            'image_file' => ['nullable', 'image', 'max:3072'],
            'link' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['required', 'integer', 'min:0'],
        ]);

        if ($request->hasFile('image_file')) {
            ImageStorage::deleteIfLocal($banner->image);
            $validated['image'] = ImageStorage::storeUploaded($request->file('image_file'), 'banners');
        } elseif (empty($validated['image'])) {
            $validated['image'] = $banner->image;
        }
        unset($validated['image_file']);

        $banner->update($validated);

        return back()->with('success', 'Banner diperbarui.');
    }

    public function toggle(Banner $banner): RedirectResponse
    {
        $banner->update(['is_active' => ! $banner->is_active]);

        return back()->with('success', 'Status banner diperbarui.');
    }

    public function destroy(Banner $banner): RedirectResponse
    {
        ImageStorage::deleteIfLocal($banner->image);
        $banner->delete();

        return back()->with('success', 'Banner dihapus.');
    }
}
