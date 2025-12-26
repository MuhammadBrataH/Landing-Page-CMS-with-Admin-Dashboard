<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Hero;
use App\Models\Feature;
use App\Models\Gallery;
use App\Models\Cta;
use App\Models\Setting;
use App\Models\User;

class AdminController extends Controller
{
    /**
     * Tampilkan dashboard admin
     */
    public function dashboard()
    {
        return view('admin.dashboard', [
            'hero' => Hero::first(),
            'features' => Feature::orderBy('order')->get(),
            'galleries' => Gallery::latest()->get(),
            'cta' => Cta::first(),
            'settings' => Setting::first(),
            'users' => User::latest()->get(),
        ]);
    }

    /**
     * Update Hero Section
     */
    public function updateHero(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'required|string',
        ]);

        $hero = Hero::first();
        if ($hero) {
            $hero->update($validated);
        } else {
            Hero::create($validated);
        }

        return redirect()->route('admin.dashboard')->with('success', 'Hero section berhasil diupdate!');
    }

    /**
     * Update CTA Section
     */
    public function updateCta(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'required|string',
        ]);

        $cta = Cta::first();
        if ($cta) {
            $cta->update($validated);
        } else {
            Cta::create($validated);
        }

        return redirect()->route('admin.dashboard', ['section' => 'cta'])->with('success', 'CTA section berhasil diupdate!');
    }

    /**
     * Store Feature Baru
     */
    public function storeFeature(Request $request)
    {
        // Tentukan validasi berdasarkan tipe input icon
        $iconType = $request->input('icon_type', 'fontawesome');

        $rules = [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'icon_type' => 'required|in:fontawesome,upload',
        ];

        if ($iconType === 'fontawesome') {
            $rules['icon'] = 'required|string';
        } else {
            $rules['icon_file'] = 'required|file|mimes:png,jpg,jpeg,gif,svg,webp,ico|max:2048';
        }

        $validated = $request->validate($rules);

        // Handle icon
        if ($iconType === 'upload' && $request->hasFile('icon_file')) {
            $file = $request->file('icon_file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('icons', $filename, 'public');
            $iconValue = '/storage/' . $path;
        } else {
            $iconValue = $validated['icon'];
        }

        // Set order ke paling akhir
        $maxOrder = Feature::max('order') ?? 0;

        Feature::create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'icon' => $iconValue,
            'order' => $maxOrder + 1,
        ]);

        return redirect()->route('admin.dashboard', ['section' => 'features'])->with('success', 'Feature baru berhasil ditambahkan!');
    }

    /**
     * Delete Feature
     */
    public function deleteFeature($id)
    {
        $feature = Feature::findOrFail($id);

        // Hapus file icon jika menggunakan upload
        if (str_starts_with($feature->icon, '/storage/')) {
            $path = str_replace('/storage/', '', $feature->icon);
            Storage::disk('public')->delete($path);
        }

        $feature->delete();

        return redirect()->route('admin.dashboard', ['section' => 'features'])->with('success', 'Feature berhasil dihapus!');
    }

    /**
     * Store Gallery Baru
     */
    public function storeGallery(Request $request)
    {
        // Tentukan validasi berdasarkan tipe input
        $imageType = $request->input('image_type', 'url');

        $rules = [
            'title' => 'required|string|max:255',
            'image_type' => 'required|in:url,upload',
        ];

        if ($imageType === 'url') {
            $rules['image'] = 'required|url';
        } else {
            $rules['image_file'] = 'required|file|mimes:png,jpg,jpeg,gif,webp|max:5120';
        }

        $validated = $request->validate($rules);

        // Handle image
        if ($imageType === 'upload' && $request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('galleries', $filename, 'public');
            $imageValue = '/storage/' . $path;
        } else {
            $imageValue = $validated['image'];
        }

        Gallery::create([
            'title' => $validated['title'],
            'image' => $imageValue,
        ]);

        return redirect()->route('admin.dashboard', ['section' => 'gallery'])->with('success', 'Gallery berhasil ditambahkan!');
    }

    /**
     * Delete Gallery
     */
    public function deleteGallery($id)
    {
        $gallery = Gallery::findOrFail($id);

        // Hapus file jika menggunakan upload lokal
        if (str_starts_with($gallery->image, '/storage/')) {
            $path = str_replace('/storage/', '', $gallery->image);
            Storage::disk('public')->delete($path);
        }

        $gallery->delete();

        return redirect()->route('admin.dashboard', ['section' => 'gallery'])->with('success', 'Gallery berhasil dihapus!');
    }

    /**
     * Update Settings
     */
    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'site_name' => 'required|string|max:255',
            'site_title' => 'required|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
            'footer_about' => 'nullable|string',
        ]);

        $settings = Setting::first();
        if ($settings) {
            $settings->update($validated);
        } else {
            Setting::create($validated);
        }

        return redirect()->route('admin.dashboard', ['section' => 'settings'])->with('success', 'Settings berhasil diupdate!');
    }

    /**
     * Update User Role
     */
    public function updateUserRole(Request $request, $id)
    {
        $validated = $request->validate([
            'role' => 'required|in:user,admin',
        ]);

        $user = User::findOrFail($id);

        // Cegah admin mengubah rolenya sendiri
        if ($user->id === auth()->id() && $validated['role'] !== 'admin') {
            return redirect()->route('admin.dashboard', ['section' => 'users'])
                ->with('error', 'Anda tidak bisa mengubah role Anda sendiri!');
        }

        $user->update($validated);

        return redirect()->route('admin.dashboard', ['section' => 'users'])
            ->with('success', 'Role user berhasil diupdate!');
    }

    /**
     * Delete User
     */
    public function deleteUser($id)
    {
        $user = User::findOrFail($id);

        // Cegah admin menghapus diri sendiri
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.dashboard', ['section' => 'users'])
                ->with('error', 'Anda tidak bisa menghapus akun Anda sendiri!');
        }

        $user->delete();

        return redirect()->route('admin.dashboard', ['section' => 'users'])
            ->with('success', 'User berhasil dihapus!');
    }
}
