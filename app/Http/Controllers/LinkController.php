<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class LinkController extends Controller
{
    public function showDashboard(Request $request){
        return Inertia::render('Admin/Dashboard');
    }
}
