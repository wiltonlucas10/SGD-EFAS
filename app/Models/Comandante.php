<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comandante extends Model
{
    public static function get_todos()
    {
        return self::all();
    }

    public static function buscar_por_id($id)
    {
        return self::find($id);
    }
}
