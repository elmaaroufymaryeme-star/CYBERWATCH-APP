<?php

namespace App\Http\Controllers;

use App\Models\SecurityLog;

class LogController extends Controller
{
    public function index()
    {
        $logs = SecurityLog::latest()->paginate(30);
        return view('logs.index', compact('logs'));
    }
}