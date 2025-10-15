<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Venue extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'capacity',
        'length',
        'width',
        'height',
        'image',
    ];

    protected $casts = [
        'capacity' => 'integer',
        'length' => 'decimal:2',
        'width' => 'decimal:2',
        'height' => 'decimal:2',
    ];

    public function leader()
    {
        return $this->hasOne(User::class, 'venue_id')->role('leader');
    }

    public function missions()
    {
        return $this->hasMany(Mission::class);
    }
}
