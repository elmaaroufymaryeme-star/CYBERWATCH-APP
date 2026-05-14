<?php

namespace App\Http\Controllers;

use App\Models\Alert;

class AlertController extends Controller
{
    public function index()
    {
        $alerts = Alert::latest()->paginate(20);
        return view('alerts.index', compact('alerts'));
    }

    public function resolve(Alert $alert)
    {
        $alert->update(['resolved' => true]);
        return back()->with('success', 'Alerte résolue.');
    }
}