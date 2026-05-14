<?php

namespace App\Http\Controllers;

use App\Models\WikiPage;

class WikiController extends Controller
{
    public function index()
    {
        $pages = WikiPage::all();
        return view('wiki.index', compact('pages'));
    }

    public function show($slug)
    {
        $page = WikiPage::where('slug', $slug)->firstOrFail();
        return view('wiki.show', compact('page'));
    }
}