<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Olt;
use App\Models\Onu;
use App\Models\PopBranch;
use Illuminate\Http\Request;

class NetworkController extends Controller
{
    public function diagram()
    {
        $olts = Olt::withCount('onus')->where('status', 'active')->get();
        $pops = PopBranch::withCount(['customers', 'areas'])->where('status', 'active')->get();
        $totalOnus = Onu::count();
        $assignedOnus = Onu::whereNotNull('customer_id')->count();
        $unassignedOnus = Onu::whereNull('customer_id')->count();
        $totalCustomers = Customer::whereIn('status', ['active', 'online'])->count();

        return view('network.diagram', compact(
            'olts', 'pops', 'totalOnus', 'assignedOnus', 'unassignedOnus', 'totalCustomers'
        ));
    }
}
