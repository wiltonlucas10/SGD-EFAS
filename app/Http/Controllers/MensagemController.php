<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use App\Mensagem;

class MensagemController extends Controller
{
  public function index()
  {
    if (Gate::denies('mensagens'))
      abort(403, 'Unauthorized');
    $user = Auth::user();
    $msgs = Mensagem::where('destinatario_id', $user->militar->id)->orderBy('id', 'desc')->get();
    return view('mensagens.caixa_entrada', compact('msgs'));
  }

  public function view($id)
  {

    if (Gate::denies('mensagens'))
      abort(403, 'Unauthorized');
    $user = Auth::user();
    $msg = Mensagem::find($id);
    if (Gate::denies('ver-todas-mensagens')) {
      if ($msg->destinatario_id == $user->militar->id) {
        $msg->visualizacao = now()->format('Y-m-d H:i');
        $msg->save();
        return view('mensagens.visualizar', compact('msg'));
      } else {
        abort(403, 'Unauthorized');
      }
    }
    $msg->visualizacao = now()->format('Y-m-d H:i');
    $msg->save();
    return view('mensagens.visualizar', compact('msg'));
  }

  public function send(Request $request)
  {

    if (Gate::denies('mensagens'))
      abort(403, 'Unauthorized');
    $msg = new Mensagem();
    $msg->destinatario_id = $request->destinatario_id;
    $msg->remetente_id = $request->remetente_id;
    $msg->assunto = $request->assunto;
    $msg->texto = $request->texto;
    // var_dump($msg->toArray());
    $msg->save();
    return redirect()->back()->with('success', 'Mensagem envidada com sucesso!');
  }

  public function destroy($id)
  {
    $msg = Mensagem::find($id);
    if ($msg != null)
      $msg->delete();
    return redirect()->back();
  }

  public function destroySelected(Request $request)
  {
    $selectedValues = $request->input('selectedValues');

    foreach ($selectedValues as $selectedValue) {
      $mensagem = Mensagem::where('id', $selectedValue)->first();
      if ($mensagem) {
          $mensagem->delete();
      }       
    }

    return response()->json(['success' => true]);
  }
}
