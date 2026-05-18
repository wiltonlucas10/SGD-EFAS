<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;

class GraficosAdmController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $curso = Auth::user()->militar->curso_id;

        $pelotoes = DB::table('pelotaos')
            ->where('curso_id', $curso)
            ->where('curso_id', '<>', 28)
            ->where('c_a_id', '<>', 'null')
            ->get();

        if (Gate::allows('dashboard')) {
            return view('graficos.index', compact('user', 'pelotoes'));
        }

      
    }
}
