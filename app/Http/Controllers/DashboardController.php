<?php

namespace App\Http\Controllers;

use App\Models\Reading;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
{
    $latest = Reading::latest()->first();
    $data = Reading::latest()->take(10)->get();

    return view('dashboard', compact('latest', 'data'));
}
}
