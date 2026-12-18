<?php

namespace App;

use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Coffee extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'nama', 'warung_id', 'password',
    ];

    protected $hidden = [
        'password'
    ];

}

