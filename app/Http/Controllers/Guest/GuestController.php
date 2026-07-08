<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Major;
use App\Models\ClassModel;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth; // ✅ JANGAN LUPA IMPORT INI

class GuestController extends Controller
{
    public function home()
    {
        return view('pages.guest.home');
    }

    public function about()
    {
        return view('pages.guest.about');
    }

}