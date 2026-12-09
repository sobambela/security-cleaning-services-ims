<?php

namespace App\Http\Controllers;

use App\Models\Site;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function index(): View
    {
        return view('app', [
            'page' => 'sites',
            'props' => [
                'sites' => Site::query()
                    ->where('status', true)
                    ->orderBy('name')
                    ->get(['id', 'name', 'notes', 'date_modified']),
            ],
        ]);
    }
}
