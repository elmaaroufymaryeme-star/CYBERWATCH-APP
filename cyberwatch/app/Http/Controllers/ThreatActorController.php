<?php

namespace App\Http\Controllers;

use App\Models\ThreatActor;

class ThreatActorController extends Controller
{
    public function index()
    {
        $actors = ThreatActor::all();
        return view('threat-actors', compact('actors'));
    }
}