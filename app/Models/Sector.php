<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Sector extends Model {
    protected $guarded = [];
    public function port() { return $this->hasOne(Port::class); }
}