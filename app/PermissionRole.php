<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PermissionRole extends Model
{
  protected $fillable = [
      'id', 'role_id', 'permission_id'
  ];
 protected $table = 'permission_role';
}
