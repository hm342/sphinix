<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.edit', [
            'settings' => SiteSetting::allMap(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'years_label' => ['required', 'string', 'max:20'],
            'clients_count_label' => ['required', 'string', 'max:20'],
            'projects_count_label' => ['required', 'string', 'max:20'],
            'industries_count_label' => ['required', 'string', 'max:20'],
            'primary_email' => ['required', 'email', 'max:160'],
            'primary_phone' => ['required', 'string', 'max:40'],
            'studio_phone' => ['required', 'string', 'max:40'],
            'whatsapp_number' => ['required', 'string', 'max:30', 'regex:/^\+?[0-9\s-]{6,25}$/'],
            'head_office_address' => ['required', 'string', 'max:300'],
            'studio_address' => ['required', 'string', 'max:300'],
            'studio_hours' => ['required', 'string', 'max:160'],
            'agency_reel_url' => ['nullable', 'url:http,https', 'max:500'],
            'company_profile_pdf' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
        ]);

        unset($validated['company_profile_pdf']);

        $currentPdf = SiteSetting::getValue('company_profile_pdf', '');

        if ($request->boolean('remove_company_profile') && $currentPdf) {
            Media::deleteIfStored($currentPdf);
            $validated['company_profile_pdf'] = '';
            $currentPdf = '';
        }

        if ($request->hasFile('company_profile_pdf')) {
            Media::deleteIfStored($currentPdf);
            $validated['company_profile_pdf'] = $request->file('company_profile_pdf')->store('brochures', 'public');
        }

        SiteSetting::setMany($validated, 'agency');

        return back()->with('status', 'Agency settings updated.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'string', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = $request->user();
        $user->forceFill([
            'password' => Hash::make($validated['password']),
        ])->save();

        $request->session()->regenerate();
        $request->session()->regenerateToken();

        return back()->with('status', 'Admin password updated and securely hashed.');
    }
}
