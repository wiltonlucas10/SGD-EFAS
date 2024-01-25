<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class RoleUser extends Model
{
    protected $fillable = [
        'id', 'role_id', 'user_id'
    ];

    protected $table = 'role_user';

    public function user()
    {
      return $this->belongsTo('App\User', 'user_id');
    }
}
