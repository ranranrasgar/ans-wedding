<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\InvitationAccess;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Profil aplikasi: nama, tagline, dan kontak yang tampil di footer situs. */
class SettingController extends Controller
{
    public function edit()
    {
        return view('admin.settings.general', [
            'settings' => Setting::allValues(),
            'billingModes' => InvitationAccess::BILLING_MODES,
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'site_name' => ['required', 'string', 'max:100'],
            'site_tagline' => ['nullable', 'string', 'max:200'],
            'contact_email' => ['nullable', 'email', 'max:150'],
            'contact_phone' => ['nullable', 'string', 'max:30'],
            'instagram_url' => ['nullable', 'url', 'max:255'],
            'platform_commission_percent' => ['nullable', 'numeric', 'min:0', 'max:50'],
            'invitation_billing_mode' => ['nullable', Rule::in(array_keys(InvitationAccess::BILLING_MODES))],
            'invitation_price' => ['nullable', 'integer', 'min:0', 'max:100000000'],
            'invitation_free_for_booking_client' => ['nullable', 'boolean'],
        ]);

        if (($data['platform_commission_percent'] ?? null) !== null && $data['platform_commission_percent'] !== '') {
            $data['platform_commission_percent'] = (string) round((float) $data['platform_commission_percent'], 2);
        } else {
            unset($data['platform_commission_percent']);
        }

        if (empty($data['invitation_billing_mode'])) {
            unset($data['invitation_billing_mode'], $data['invitation_price'], $data['invitation_free_for_booking_client']);
        } else {
            $data['invitation_price'] = (string) ((int) ($data['invitation_price'] ?? 149000));
            $data['invitation_free_for_booking_client'] = $request->boolean('invitation_free_for_booking_client') ? '1' : '0';
        }

        Setting::put($data);

        return redirect('/admin/settings/general')->with('status', 'Pengaturan disimpan.');
    }
}
