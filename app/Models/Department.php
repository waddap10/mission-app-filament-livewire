<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Department extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'description',
    ];

    public function workers()
    {
        return $this->hasMany(User::class, 'department_id')->role('worker');
    }

    public function missions()
    {
        return $this->hasMany(Mission::class);
    }
}
