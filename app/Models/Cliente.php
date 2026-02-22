<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\CanResetPassword;
use Illuminate\Auth\Passwords\CanResetPassword as CanResetPasswordTrait;
use App\Notifications\ResetPasswordCliente;

class Cliente extends Authenticatable implements CanResetPassword
{
    use HasApiTokens, Notifiable, CanResetPasswordTrait;

    protected $table = 'clientes';

    protected $fillable = [
        'nombre',
        'email',
        'password',
        'estado'
    ];

    protected $hidden = [
        'password'
    ];

    public function sendPasswordResetNotification($token)
    {
        $this->notify(new ResetPasswordCliente($token));
    }
}