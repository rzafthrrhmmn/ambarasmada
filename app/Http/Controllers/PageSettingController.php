<?php

namespace App\Http\Controllers;

use App\Models\PageSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PageSettingController extends Controller
{
    public function index(Request $request): Response
    {
        abort_unless($request->user()->role === 'Admin', 403);

        $settings = PageSetting::orderBy('label')->get()->map(fn ($setting) => [
            'page_key' => $setting->page_key,
            'label' => $setting->label,
            'route_prefix' => $setting->route_prefix,
            'is_enabled' => (bool) $setting->is_enabled,
            'coming_soon_title' => $setting->coming_soon_title,
            'coming_soon_message' => $setting->coming_soon_message,
        ]);

        return Inertia::render('PageSetting/Index', [
            'settings' => $settings,
        ]);
    }

    public function update(Request $request, PageSetting $pageSetting): RedirectResponse
    {
        abort_unless($request->user()->role === 'Admin', 403);

        $validated = $request->validate([
            'is_enabled' => ['required', 'boolean'],
            'coming_soon_title' => ['nullable', 'string', 'max:255'],
            'coming_soon_message' => ['nullable', 'string'],
        ]);

        $pageSetting->update($validated);

        return redirect()->route('page-settings.index')->with('success', 'Status halaman berhasil diperbarui.');
    }

    public function destroy(Request $request, PageSetting $pageSetting): RedirectResponse
    {
        abort_unless($request->user()->role === 'Admin', 403);

        $pageSetting->delete();

        return redirect()->route('page-settings.index')->with('success', 'Pengaturan halaman berhasil dihapus.');
    }
}
