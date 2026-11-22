<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /** /dashboard بيحوّل كل دور للوحته */
    public function index(Request $request)
    {
        return redirect($request->user()->roleEnum()->home());
    }

    public function panel(Request $request)
    {
        $user = $request->user();

        return view('panel', ['user' => $user, 'role' => $user->roleEnum()]);
    }
}
