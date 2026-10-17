<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;

class VpnBrowserController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('VpnBrowser/Index');
    }
}
