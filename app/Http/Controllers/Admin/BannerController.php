<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
    public function index()
    {
        $banner = Banner::first();
        if (!$banner) {
            $banner = new Banner();
        }
        return view('admin.banners.index', compact('banner'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'main_link' => 'nullable|url|max:255',
            'sub_link_1' => 'nullable|url|max:255',
            'sub_link_2' => 'nullable|url|max:255',
            'sub_link_3' => 'nullable|url|max:255',
            'bottom_link' => 'nullable|url|max:255',
            'main_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'sub_image_1' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'sub_image_2' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'sub_image_3' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'bottom_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $banner = Banner::first();
        if (!$banner) {
            $banner = new Banner();
        }

        $banner->main_link = $validated['main_link'] ?? null;
        $banner->sub_link_1 = $validated['sub_link_1'] ?? null;
        $banner->sub_link_2 = $validated['sub_link_2'] ?? null;
        $banner->sub_link_3 = $validated['sub_link_3'] ?? null;
        $banner->bottom_link = $validated['bottom_link'] ?? null;

        $images = ['main_image', 'sub_image_1', 'sub_image_2', 'sub_image_3', 'bottom_image'];
        foreach ($images as $img) {
            $urlField = $img . '_url';

            // Xử lý xóa banner nếu được check
            if ($request->has('delete_' . $img)) {
                if ($banner->$urlField && str_starts_with($banner->$urlField, '/storage/')) {
                    Storage::disk('public')->delete(str_replace('/storage/', '', $banner->$urlField));
                }
                $banner->$urlField = null;
                // Có thể xóa luôn link nếu xóa banner
                $linkField = str_replace('_image', '_link', $img);
                $banner->$linkField = null;
            }

            // Xử lý upload banner mới
            if ($request->hasFile($img)) {
                if ($banner->$urlField && str_starts_with($banner->$urlField, '/storage/')) {
                    Storage::disk('public')->delete(str_replace('/storage/', '', $banner->$urlField));
                }
                $path = $request->file($img)->store('banners', 'public');
                $banner->$urlField = '/storage/' . $path;
            }
        }

        $banner->save();

        return redirect()->route('admin.banners.index')->with('success', 'Banner đã được cập nhật thành công!');
    }
}
