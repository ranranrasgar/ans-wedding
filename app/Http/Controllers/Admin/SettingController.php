<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

/** Profil aplikasi: nama, tagline, dan kontak yang tampil di footer situs. */
class SettingController extends Controller
{
    public function edit()
    {
        return view('admin.settings.general', ['settings' => Setting::allValues()]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'site_name' => ['required', 'string', 'max:100'],
            'site_tagline' => ['nullable', 'string', 'max:200'],
            'contact_email' => ['nullable', 'email', 'max:150'],
            'contact_phone' => ['nullable', 'string', 'max:30'],
            'instagram_url' => ['nullable', 'url', 'max:255'],
        ]);

        Setting::put($data);

        return redirect('/admin/settings/general')->with('status', 'Pengaturan disimpan.');
    }
}
