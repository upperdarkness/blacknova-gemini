<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Port extends Model {
    protected $guarded = [];
    protected $casts = ['commodities' => 'array'];
}