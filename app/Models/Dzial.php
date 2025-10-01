<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dzial extends Model
{
    //
    protected $fillable = [
        'dzial',
        'dzial_desc',
    ];

    public function users()
    {
        return $this->hasMany(User::class, 'department_id');
    }
}