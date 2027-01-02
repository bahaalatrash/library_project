<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
#[Fillable(['fcm_token','user_id','device_type'])]
class DeviceToken extends Model
{
    public function user(){
        return $this->belongsTo(User::class);
    }
}
