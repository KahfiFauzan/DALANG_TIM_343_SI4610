<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Catalog;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $catalogs = Catalog::query()->latest()->limit(3)->get();

        return view('Dashboard', compact('catalogs'));
    }
}
