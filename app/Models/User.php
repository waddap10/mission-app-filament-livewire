<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, HasRoles, Notifiable, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'password',
        'venue_id',
        'department_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function venue()
    {
        return $this->belongsTo(Venue::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function assignedMissions()
    {
        return $this->hasMany(Mission::class, 'worker_id');
    }

    public function receivesBroadcastNotificationsOn(): string
    {
        return 'users.'.$this->id;
    }
}
