<?php

declare(strict_types=1);

namespace App\Http\Controllers;

final class LandingPageController extends Controller
{
    public function index()
    {
        return view('landing');
    }
}
