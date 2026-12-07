<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DashboardRedirectController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $user = $request->user();

        if (!$user || !$user->is_active) {
            auth()->logout();

            return redirect()->route('login');
        }

        return match ($user->role) {
            'owner' => redirect()->route('owner.dashboard'),
            'employee' => redirect()->route('employee.dashboard'),
            'customer' => redirect()->route('customer.dashboard'),
            default => abort(403),
        };
    }
}