<?php

namespace App\Http\Controllers;

use App\Models\UsefulSite;

class UsefulSiteController extends Controller
{
    public function index()
    {
        $sites = UsefulSite::all()->groupBy('category');
        return view('useful-sites', compact('sites'));
    }
}