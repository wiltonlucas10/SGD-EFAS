<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use App\Role;
use App\Permission;
use App\PermissionRole;

class RoleController extends Controller
{
  public function index()
  {
    if(Gate::denies('read-role')){
      abort(403, 'Unauthorized');
    }
    // $roles = Role::paginate(10);
    $roles = Role::all();
    return view('erp.role.list', compact('roles'));
  }

  public function create()
  {
    if(Gate::denies('create-role')){
      abort(403, 'Unauthorized');
    }
    return view('erp.role.forms/create');
  }

  public function store(Request $request)
  {
    if(Gate::denies('create-role')){
      abort(403, 'Unauthorized');
    }
    $role = new Role();
    $role->label = $request->get('label');
    $role->description = $request->get('description');
    $role->save();

    return redirect('/role')->with('success', 'Role cadastrado com sucesso!');
  }

  public function edit($id)
  {
    if(Gate::denies('update-role')){
      abort(403, 'Unauthorized');
    }
    $role = Role::find($id);
    $permissions = Permission::all();
    return view('erp.role.forms.edit', compact('role', 'permissions'));
  }

  public function update(Request $request, $id)
  {
    if(Gate::denies('update-role')){
      abort(403, 'Unauthorized');
    }
    $role = Role::find($id);
    $role->label = $request->get('label');
    $role->description = $request->get('description');

    $permission_ids = $request->get('permissions');
    $permission_atual = PermissionRole::where('role_id', $id)->get();

    if($permission_ids != null){
      //se houver permissões selecionadas
      foreach ($permission_atual as $atual) {
        if(!in_array($atual->permission_id, $permission_ids)){
          $atual->delete();
        }
      }
      foreach ($permission_ids as $permission_id) {
        if( PermissionRole::where('role_id', $id)->where('permission_id', $permission_id)->get()->count() > 0){
          echo "ok";
        }else{
          $permissionRole = new PermissionRole([
            'role_id' => $id,
            'permission_id' => $permission_id
          ]);
          $permissionRole->save();
        }
      }
    }else{
      //nenhuma permissão selecionada
      foreach ($permission_atual as $atual) {
        $atual->delete();
      }
    }

    $role->save();
    return redirect('/role')->with('success', 'Função atualizada com sucesso!');
  }

  public function destroy($id)
  {
    if(Gate::denies('delete-role')){
      abort(403, 'Unauthorized');
    }
    $role = Role::find($id);
    $role->delete();
    return redirect('/role')->with('success', 'Função excluida com sucesso!');
  }
}
