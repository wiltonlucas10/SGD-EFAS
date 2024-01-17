<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Report;

class ReportsController extends Controller
{
  public function index()
  {
    // code...
    $reports = Report::where('status', '!=' ,'Resolvido')->orWhereNull('status')->get();
    return view('report.index', compact('reports'));
  }

  public function store(Request $request)
  {
    $report = new Report();
    $report->militar_id = Auth::user()->militar->id;
    $report->tipo = $request->tipo;
    $report->texto = $request->texto;
    $report->save();

    $msg = $request->tipo == 'falha'?'Falha reportada com sucesso!':'Sua sugestão será avaliada para implementações futuras.';
    return redirect()->back()->with('success', $msg);
  }

  public function sugestoes()
  {
    $tipo = 'sugestao';
    return view('report.form', compact('tipo'));
  }

  public function bugs()
  {
    $tipo = 'falha';
    return view('report.form', compact('tipo'));
  }

  public function check($id)
  {
    $report = Report::find($id);
    $report->status = 'Resolvido';
    $report->save();

    $msg = 'Marcado como resolvido.';
    return redirect()->back()->with('success', $msg);
  }
}
