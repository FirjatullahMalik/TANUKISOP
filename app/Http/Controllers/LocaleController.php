<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use illuminate\Support\Facades\Redirect;
use illuminate\Support\Facades\Session;

class LocaleController extends Controller
{
    public function set_locale($locale)
    {
        session()->put('locale', $locale);
        return redirect()->back();
    }
}
