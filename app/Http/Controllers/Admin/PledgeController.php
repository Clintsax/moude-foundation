<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DonationPledge;
use Illuminate\Http\Request;

class PledgeController extends Controller
{
    public function index(Request $request)
    {
        $query = DonationPledge::latest();

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        return view('admin.pledges.index', [
            'pledges' => $query->paginate(20)->withQueryString(),
            'statuses' => DonationPledge::STATUSES,
        ]);
    }

    public function show(DonationPledge $pledge)
    {
        return view('admin.pledges.show', ['pledge' => $pledge]);
    }

    public function updateStatus(Request $request, DonationPledge $pledge)
    {
        $data = $request->validate([
            'status' => ['required', 'in:' . implode(',', array_keys(DonationPledge::STATUSES))],
        ]);

        $pledge->update($data);

        return back()->with('success', 'Pledge status updated to ' . DonationPledge::STATUSES[$data['status']] . '.');
    }

    public function destroy(DonationPledge $pledge)
    {
        $pledge->delete();

        return redirect()->route('admin.pledges.index')->with('success', 'Pledge deleted.');
    }
}
