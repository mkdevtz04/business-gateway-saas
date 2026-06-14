<?php

namespace App\Http\Controllers;

use App\Services\TenantManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TenantSettingController extends Controller
{
    public function edit()
    {
        $tenant = app(TenantManager::class)->get();
        return view('settings.edit', compact('tenant'));
    }

    public function update(Request $request)
    {
        $tenant = app(TenantManager::class)->get();

        $request->validate([
            'name'            => 'required|string|max:255',
            'currency_symbol' => 'required|string|max:10',
            'receipt_header'  => 'nullable|string|max:255',
            'receipt_footer'  => 'nullable|string|max:255',
            'logo'            => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->only(['name', 'currency_symbol', 'receipt_header', 'receipt_footer']);

        if ($request->hasFile('logo')) {
            if ($tenant->logo_path) {
                Storage::disk('public')->delete($tenant->logo_path);
            }
            $data['logo_path'] = $request->file('logo')->store("logos/{$tenant->id}", 'public');
        }

        $tenant->update($data);

        return back()->with('success', 'Settings saved successfully.');
    }
}
