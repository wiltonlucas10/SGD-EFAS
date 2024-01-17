<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use App\Permission;

class PermissionController extends Controller
{
  public function index()
  {
    if(Gate::denies('read-permission')){
      abort(403, 'Unauthorized');
    }
    $permissions = Permission::all();
    return view('erp.permission.list', compact('permissions'));
  }

  public function create()
  {
    if(Gate::denies('create-permission')){
      abort(403, 'Unauthorized');
    }
    return view('erp.permission.forms/create');
  }

  public function store(Request $request)
  {
    if(Gate::denies('create-permission')){
      abort(403, 'Unauthorized');
    }
    $permission = new Permission();
    $permission->name = $request->get('name');
    $permission->label = $request->get('label');
    $permission->description = $request->get('descricao');
    $permission->save();

    return redirect('/permission')->with('success', 'Permission cadastrado com sucesso!');
  }

  public function edit($id)
  {
    if(Gate::denies('update-permission')){
      abort(403, 'Unauthorized');
    }
    $permission = Permission::find($id);
    return view('erp.permission.forms.edit', compact('permission'));
  }

  public function update(Request $request, $id)
  {
    if(Gate::denies('update-permission')){
      abort(403, 'Unauthorized');
    }
    $permission = Permission::find($id);
    $permission->label = $request->get('label');
    $permission->name = $request->get('name');
    $permission->description = $request->get('description');
    $permission->save();

    return redirect('/permission')->with('success', 'Permissão atualizada com sucesso!');
  }

  public function destroy($id)
  {
    if(Gate::denies('delete-permission')){
      abort(403, 'Unauthorized');
    }
    $permission = Permission::findOrFail($id);
    $permission->delete();
    return redirect('/permission')->with('success','Permissão excluida com sucesso!');
  }
}
