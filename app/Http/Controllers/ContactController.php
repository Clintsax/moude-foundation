<?php

namespace App\Http\Controllers;

use App\Mail\NewContactMessage;
use App\Models\ContactMessage;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:60'],
            'country' => ['nullable', 'string', 'max:120'],
            'interest' => ['nullable', 'string', 'max:60'],
            'form_source' => ['nullable', 'string', 'max:60'],
            'subject' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        // Get-involved submissions: fold the interest type into the subject line
        if (! empty($data['interest'])) {
            $data['subject'] = '[' . $data['interest'] . '] Get Involved Registration';
        }
        unset($data['interest'], $data['form_source']);

        $message = ContactMessage::create($data);

        try {
            if (Setting::get('smtp_host')) {
                Mail::to(Setting::get('notify_email', Setting::get('contact_email')))
                    ->send(new NewContactMessage($message));
            }
        } catch (\Throwable $e) {
            Log::warning('Contact notification email failed: ' . $e->getMessage());
        }

        return back()->with('success', 'Thank you for reaching out! We have received your message and will respond as soon as possible.');
    }
}
