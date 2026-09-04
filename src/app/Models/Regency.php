<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Regency extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'latitude',
        'longitude',
        'total_subdistrict',
        'total_sar_officer',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function parameters()
    {
        return $this->hasMany(Parameter::class);
    }
}