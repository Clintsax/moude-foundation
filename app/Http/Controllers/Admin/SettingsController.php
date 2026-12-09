<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\TestEmail;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class SettingsController extends Controller
{
    public const GROUPS = [
        'general' => [
            'site_name', 'site_tagline', 'contact_email', 'contact_phone', 'contact_address',
            'office_nigeria', 'office_us',
            'social_facebook', 'social_instagram', 'social_linkedin', 'social_youtube',
        ],
        'impact' => [
            'stat_people_supported', 'stat_students_assisted', 'stat_healthcare_beneficiaries',
            'stat_families_reached', 'stat_communities_served',
        ],
        'donations' => [
            'bank_name', 'bank_account_name', 'bank_account_number', 'bank_currency', 'donate_intro', 'notify_email',
        ],
        'smtp' => [
            'smtp_host', 'smtp_port', 'smtp_encryption', 'smtp_username', 'smtp_password',
            'smtp_from_address', 'smtp_from_name',
        ],
    ];

    public function edit()
    {
        $values = [];
        foreach (self::GROUPS as $keys) {
            foreach ($keys as $key) {
                $values[$key] = Setting::get($key);
            }
        }

        return view('admin.settings.edit', ['values' => $values]);
    }

    public function update(Request $request)
    {
        $group = $request->input('group', 'general');
        $keys = self::GROUPS[$group] ?? self::GROUPS['general'];

        foreach ($keys as $key) {
            if ($key === 'smtp_password' && blank($request->input($key))) {
                continue; // keep existing password when field left blank
            }

            Setting::set($key, $request->input($key));
        }

        return redirect()
            ->route('admin.settings.edit', ['tab' => $group])
            ->with('success', ucfirst($group) . ' settings saved.');
    }

    public function testEmail(Request $request)
    {
        $data = $request->validate([
            'test_recipient' => ['required', 'email'],
        ]);

        if (! Setting::get('smtp_host')) {
            return back()->with('error', 'Please save your SMTP settings before sending a test email.');
        }

        try {
            Mail::to($data['test_recipient'])->send(new TestEmail);

            return back()->with('success', 'Test email sent to ' . $data['test_recipient'] . ' — check the inbox (and spam folder).');
        } catch (\Throwable $e) {
            return back()->with('error', 'Test email failed: ' . $e->getMessage());
        }
    }
}
