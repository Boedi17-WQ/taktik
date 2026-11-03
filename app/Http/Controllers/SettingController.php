<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdatePasswordSettingRequest;
use App\Http\Requests\UpdatePreferencesSettingRequest;
use App\Http\Requests\UpdateProfileSettingRequest;
use App\Http\Requests\UpdateStoreSettingRequest;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class SettingController extends Controller
{
    /**
     * Display settings page.
     */
    public function index(): View
    {
        $settings = Setting::getAll();
        $user = Auth::user();

        $systemInfo = [
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'environment' => app()->environment(),
            'database_driver' => config('database.default'),
            'total_products' => Product::count(),
            'total_sales' => Sale::count(),
            'total_customers' => Customer::count(),
            'total_active_debts' => Sale::where('payment_status', 'Pending')->count(),
        ];

        return view('pages.settings.index', compact('settings', 'user', 'systemInfo'));
    }

    /**
     * Update store and receipt information.
     */
    public function updateStore(UpdateStoreSettingRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        Setting::set('store_name', $validated['store_name'], 'store');
        Setting::set('store_phone', $validated['store_phone'] ?? '', 'store');
        Setting::set('store_address', $validated['store_address'] ?? '', 'store');
        Setting::set('receipt_footer', $validated['receipt_footer'] ?? '', 'store');

        return redirect()->route('settings.index')
            ->with('success', 'Profil toko dan format struk berhasil disimpan.');
    }

    /**
     * Update operational and POS preferences.
     */
    public function updatePreferences(UpdatePreferencesSettingRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        Setting::set('default_payment_method', $validated['default_payment_method'], 'pos');
        Setting::set('default_min_stock', (string) $validated['default_min_stock'], 'pos');
        Setting::set('debt_due_days', (string) $validated['debt_due_days'], 'pos');

        return redirect()->route('settings.index')
            ->with('success', 'Preferensi operasional & kasir berhasil disimpan.');
    }

    /**
     * Update user profile (name and email).
     */
    public function updateProfile(UpdateProfileSettingRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        Auth::user()->update($validated);

        return redirect()->route('settings.index')
            ->with('success', 'Data profil pengguna berhasil diperbarui.');
    }

    /**
     * Update user password.
     */
    public function updatePassword(UpdatePasswordSettingRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        Auth::user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('settings.index')
            ->with('success', 'Kata sandi berhasil diperbarui.');
    }

    /**
     * Clear application cache.
     */
    public function clearCache(): RedirectResponse
    {
        Artisan::call('optimize:clear');

        return redirect()->route('settings.index')
            ->with('success', 'Cache aplikasi dan konfigurasi berhasil dibersihkan.');
    }
}
