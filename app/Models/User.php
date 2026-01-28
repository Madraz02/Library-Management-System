<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        "name",
        'first_name',
        'last_name',
        'email',
        'password',
        'phone',
        'address',
        'photo',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->created_at = $model->freshTimestamp()->timezone('Asia/Kuala_Lumpur');
            $model->updated_at = $model->freshTimestamp()->timezone('Asia/Kuala_Lumpur');
        });

        static::updating(function ($model) {
            $model->updated_at = $model->freshTimestamp()->timezone('Asia/Kuala_Lumpur');
        });
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isUser()
    {
        return $this->role === 'user';
    }

    public function borrowRequests()
    {
        return $this->hasMany(BorrowRequest::class);
    }
}
