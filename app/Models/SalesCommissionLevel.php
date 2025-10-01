<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalesCommissionLevel extends Model
{
    use HasFactory;

    protected $fillable = [
        'dzial_id',
        'position',
        'commission_percent',
    ];

    public function dzial()
    {
        return $this->belongsTo(Dzial::class);
    }
}
