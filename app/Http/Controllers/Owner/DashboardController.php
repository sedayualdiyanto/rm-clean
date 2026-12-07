<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalCustomers = User::where('role', 'customer')
            ->where('is_active', true)
            ->count();

        $totalEmployees = User::where('role', 'employee')
            ->where('is_active', true)
            ->count();

        return view('owner.dashboard', [
            'totalCustomers' => $totalCustomers,
            'totalEmployees' => $totalEmployees,
            'totalOrders' => 0,
            'totalRevenue' => 0,
        ]);
    }
}
