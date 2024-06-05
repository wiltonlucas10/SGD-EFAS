<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class TurmasController extends Controller
{
    public function index()
    {
      $user = Auth::user();
      if (Gate::allows('dashboard')) {
        return view('turmas.index', compact('user'));
      }
    }
}
