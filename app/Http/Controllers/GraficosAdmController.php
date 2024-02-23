<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class GraficosAdmController extends Controller
{
    public function index()
    {
      $user = Auth::user();
      if (Gate::allows('dashboard')) {
        return view('graficos.index', compact('user'));
      }
    }
}
