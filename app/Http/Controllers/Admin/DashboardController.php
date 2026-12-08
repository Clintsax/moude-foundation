<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\DonationPledge;
use App\Models\GalleryPhoto;
use App\Models\Subscriber;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'pledgeCount' => DonationPledge::count(),
            'pledgeTotal' => DonationPledge::sum('amount'),
            'newPledges' => DonationPledge::where('status', 'new')->count(),
            'unreadMessages' => ContactMessage::whereNull('read_at')->count(),
            'subscriberCount' => Subscriber::count(),
            'photoCount' => GalleryPhoto::count(),
            'recentPledges' => DonationPledge::latest()->take(5)->get(),
            'recentMessages' => ContactMessage::latest()->take(5)->get(),
        ]);
    }
}
