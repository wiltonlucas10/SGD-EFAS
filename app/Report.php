<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $dates = ['created_at'];

    public function militar()
    {
      return $this->belongsTo('App\Militar', 'militar_id');
    }

    public function countNovos()
    {
      return  $this->whereNull('status')->count();
    }
}
