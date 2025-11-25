<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Ship extends Model {
    protected $guarded = [];
    protected $casts = [
        'cargo' => 'array',
        'components' => 'array',
    ];
}