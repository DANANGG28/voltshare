<?php

namespace App\Http\Controllers\Prosumer;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('prosumer.dashboard');
    }
}
