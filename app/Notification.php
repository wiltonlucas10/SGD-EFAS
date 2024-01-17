<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Notification extends Model
{
  protected $dates = ['created_at', 'updated_at'];

  public function militar()
  {
    return $this->belongsTo('App\Militar', 'created_by');
  }

  public function role()
  {
    return $this->belongsTo('App\Role', 'role_id');
  }

  public static function getNotification()
  {
    $roles = Auth::user()->roles;
    return Notification::selectRaw('notifications.id, notifications.text, notifications.title')
    ->leftJoin('notification_views', 'notifications.id', 'notification_views.notification_id')
    ->whereIn('notifications.role_id', $roles)
    ->whereNull('notification_views.id')
    ->first();
  }

  public function visualizacoes()
  {
    return $this->hasMany('App\NotificationView');
  }
}
