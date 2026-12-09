<?php

namespace App\Http\Controllers;

use App\Mail\NewDonationPledge;
use App\Models\DonationPledge;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class DonationPledgeController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'amount' => ['nullable', 'numeric', 'min:0'],
            'category' => ['nullable', 'string', 'max:120'],
            'message' => ['nullable', 'string', 'max:2000'],
        ]);

        $pledge = DonationPledge::create($data);

        $this->notify(new NewDonationPledge($pledge));

        $message = 'Thank you, ' . $pledge->name . '! Your pledge has been received. Please use the bank details above to complete your donation — every gift becomes healthcare, education, food and hope for those who need it most.';

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'name' => $pledge->name, 'message' => $message]);
        }

        return back()->with('success', $message);
    }

    private function notify($mailable): void
    {
        try {
            if (Setting::get('smtp_host')) {
                Mail::to(Setting::get('notify_email', Setting::get('contact_email')))->send($mailable);
            }
        } catch (\Throwable $e) {
            Log::warning('Notification email failed: ' . $e->getMessage());
        }
    }
}
