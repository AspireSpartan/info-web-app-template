<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Dashboard;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $dashboard = new Dashboard(
            period: $request->string('period')->toString(),
            month: $request->string('month')->toString(),
        );

        return view('admin.dashboard', ['dashboard' => $dashboard]);
    }
}
