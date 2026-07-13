<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TopUpController extends Controller
{
    public function mobileLegends()
    {
        return view('ml_topup');  
    }
 
    public function honkaiStarRail()
    {
        return view('hsr_topup');  
    }
     
    public function genshinImpact()
    {
        return view('genshin_topup'); 
    }

    public function freeFire()
    {
        return view('freefire_topup'); 
    }

    public function login()
    {
        return view('login');
    }

    public function tanuki()
    {
        return view('tanuki');
    }
}
