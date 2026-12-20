<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\InvitationAccess;
use App\Services\WhatsAppGateway;
use App\Support\GoogleOAuth;
use App\Support\ImageUploader;
use App\Support\SettingSecret;
use App\Support\SiteContent;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Profil aplikasi & manajemen konten seluruh halaman statis situs. */
class SettingController extends Controller
{
    public function edit(WhatsAppGateway $whatsapp)
    {
        return view('admin.settings.general', [
            'settings' => Setting::allValues(),
            'billingModes' => InvitationAccess::BILLING_MODES,
            'hasGoogleSecret' => GoogleOAuth::hasStoredSecret(),
            'googleCallbackUrl' => GoogleOAuth::callbackUrl(),
            'waDrivers' => WhatsAppGateway::DRIVERS,
            'waDefaultUrls' => WhatsAppGateway::DEFAULT_URLS,
            'hasWaApiKey' => $whatsapp->hasStoredApiKey(),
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
            'google_login_enabled' => ['nullable', 'boolean'],
            'google_client_id' => ['nullable', 'string', 'max:255'],
            'google_client_secret' => ['nullable', 'string', 'max:500'],
            'clear_google_secret' => ['nullable', 'boolean'],
            'wa_gateway_enabled' => ['nullable', 'boolean'],
            'wa_gateway_driver' => ['nullable', Rule::in(array_keys(WhatsAppGateway::DRIVERS))],
            'wa_gateway_url' => ['nullable', 'url', 'max:500'],
            'wa_gateway_api_key' => ['nullable', 'string', 'max:500'],
            'wa_gateway_sender' => ['nullable', 'string', 'max:100'],
            'clear_wa_api_key' => ['nullable', 'boolean'],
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

        if ($request->exists('google_settings_present')) {
            $data['google_login_enabled'] = $request->boolean('google_login_enabled') ? '1' : '0';
            $data['google_client_id'] = ! empty($data['google_client_id']) ? trim((string) $data['google_client_id']) : null;

            if ($request->boolean('clear_google_secret')) {
                $data['google_client_secret'] = null;
            } elseif (! empty($data['google_client_secret'])) {
                $data['google_client_secret'] = GoogleOAuth::encryptSecret((string) $data['google_client_secret']);
            } else {
                unset($data['google_client_secret']);
            }
        } else {
            unset($data['google_login_enabled'], $data['google_client_id'], $data['google_client_secret']);
        }
        unset($data['clear_google_secret']);

        if ($request->exists('wa_settings_present')) {
            $data['wa_gateway_enabled'] = $request->boolean('wa_gateway_enabled') ? '1' : '0';
            $data['wa_gateway_driver'] = $data['wa_gateway_driver'] ?? 'wablast';
            $data['wa_gateway_url'] = ! empty($data['wa_gateway_url']) ? trim((string) $data['wa_gateway_url']) : null;
            $data['wa_gateway_sender'] = ! empty($data['wa_gateway_sender']) ? trim((string) $data['wa_gateway_sender']) : null;

            if ($request->boolean('clear_wa_api_key')) {
                $data['wa_gateway_api_key'] = null;
            } elseif (! empty($data['wa_gateway_api_key'])) {
                $data['wa_gateway_api_key'] = SettingSecret::encrypt((string) $data['wa_gateway_api_key']);
            } else {
                unset($data['wa_gateway_api_key']);
            }
        } else {
            unset($data['wa_gateway_enabled'], $data['wa_gateway_driver'], $data['wa_gateway_url'], $data['wa_gateway_api_key'], $data['wa_gateway_sender']);
        }
        unset($data['clear_wa_api_key']);

        Setting::put($data);

        return redirect('/admin/settings/general')->with('status', 'Pengaturan disimpan.');
    }

    public function editContent()
    {
        return view('admin.settings.content', [
            'settings' => Setting::allValues(),
        ]);
    }

    public function updateContent(Request $request)
    {
        $textKeys = array_values(array_diff(
            array_keys(SiteContent::DEFAULTS),
            ['site_hero_image', 'site_logo_url']
        ));

        $rules = [
            'site_hero_image' => ['nullable', 'image', 'max:4096'],
            'site_logo_url' => ['nullable', 'image', 'max:2048'],
            'reset_hero_image' => ['nullable', 'boolean'],
            'reset_logo' => ['nullable', 'boolean'],
        ];

        foreach ($textKeys as $key) {
            $max = str_ends_with($key, '_body') ? 30000 : (str_ends_with($key, '_intro') || str_contains($key, 'subtitle') ? 1000 : 255);
            $rules[$key] = ['nullable', 'string', 'max:' . $max];
        }

        $data = $request->validate($rules, [
            'site_hero_image.max' => 'Ukuran foto hero maksimal 4 MB.',
            'site_logo_url.max' => 'Ukuran logo situs maksimal 2 MB.',
        ]);

        $payload = [];
        foreach ($textKeys as $key) {
            if (! $request->exists($key)) {
                continue;
            }
            $val = isset($data[$key]) ? trim((string) $data[$key]) : '';
            $payload[$key] = $val === '' ? (SiteContent::DEFAULTS[$key] ?? '') : $val;
        }

        $currentHero = Setting::value('site_hero_image');
        if ($request->hasFile('site_hero_image')) {
            $payload['site_hero_image'] = ImageUploader::replacePublic($request->file('site_hero_image'), 'site', $currentHero, 1600, 90);
        } elseif ($request->boolean('reset_hero_image')) {
            $payload['site_hero_image'] = null;
        }

        $currentLogo = Setting::value('site_logo_url');
        if ($request->hasFile('site_logo_url')) {
            $payload['site_logo_url'] = ImageUploader::replacePublic($request->file('site_logo_url'), 'site', $currentLogo, 600, 92);
        } elseif ($request->boolean('reset_logo')) {
            $payload['site_logo_url'] = null;
        }

        Setting::put($payload);

        return redirect()->route('admin.settings.content')->with('status', 'Konten halaman & gambar utama berhasil diperbarui.');
    }
}
