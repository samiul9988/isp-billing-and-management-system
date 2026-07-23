<?php

namespace App\Http\Controllers;

use App\Models\HotspotVoucher;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HotspotVoucherController extends Controller
{
    public function index(Request $request): View
    {
        $vouchers = HotspotVoucher::with('batch:id,name')
            ->when($request->search, fn ($q, $s) => $q->where('code', 'like', "%{$s}%"))
            ->when($request->batch_id, fn ($q, $id) => $q->where('hotspot_voucher_batch_id', $id))
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest()
            ->paginate(15);

        $batches = \App\Models\HotspotVoucherBatch::orderBy('name')->get();

        return view('hotspot.vouchers.index', compact('vouchers', 'batches'));
    }

    public function sold(Request $request): View
    {
        $vouchers = HotspotVoucher::with('batch:id,name')
            ->where('status', 'sold')
            ->when($request->search, fn ($q, $s) => $q->where('code', 'like', "%{$s}%"))
            ->latest()
            ->paginate(15);

        return view('hotspot.vouchers.sold', compact('vouchers'));
    }
}
