<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use App\Notification;
use App\NotificationView;
use App\Role;

class NotificationController extends Controller
{
    public function index()
    {
      if(Gate::denies('create_notification')) abort(403, 'Você não tem permissão para acessar esta área.');
      $notifications = Notification::orderBy('id', 'DESC')->paginate(5);
      return view('notification.index', compact('notifications'));
    }

    public function new()
    {
      if(Gate::denies('create_notification')) abort(403, 'Você não tem permissão para acessar esta área.');
      $roles = Role::all();
      return view('notification.form', compact('roles'));
    }

    public function store(Request $request)
    {
      if(Auth::user()->militar == null){
        abort(403, 'O root não pode cadastrar notificações, use um perfil de militar com a permissão de super usuário.');
      }

      foreach( $request->roles as $role_id){
        $ntf = new Notification();
        $ntf->title = $request->title;
        $ntf->text = $request->text;
        $ntf->role_id = $role_id;
        $ntf->created_by = Auth::user()->militar->id;
        $ntf->save();
      }
      return redirect()->route('notifications')->with('success', 'Notificação cadastrada com sucesso!');
    }

    public function saveVisualizacao(Request $request)
    {
      $nv = new NotificationView();
      $nv->notification_id = $request->id;
      $nv->militar_id = Auth::user()->militar->id;
      $nv->save();
      return response()->json($nv ,200);
    }

    public function delete(Request $request)
    {
      Notification::find($request->id)->delete();
      return redirect()->back()->with('success', 'Notificação excluida com sucesso!');
    }
}
