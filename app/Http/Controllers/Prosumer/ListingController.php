<?php

namespace App\Http\Controllers\Prosumer;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class ListingController extends Controller
{
    public function index(): View
    {
        return view('prosumer.listings.index');
    }

    public function create(): View
    {
        return view('prosumer.listings.create');
    }
}
