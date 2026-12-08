<?php

namespace App\Http\Controllers;

use App\Models\Subscriber;
use Illuminate\Http\Request;

class SubscriberController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        $existing = Subscriber::where('email', $data['email'])->first();

        if ($existing) {
            return back()->with('success', 'You are already part of our family — thank you for your continued support!');
        }

        Subscriber::create($data);

        return back()->with('success', 'Welcome to the family! You will now receive updates on our outreaches and impact.');
    }
}
