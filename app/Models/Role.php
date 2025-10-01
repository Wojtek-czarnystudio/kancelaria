<?php
namespace App\Models;

use Spatie\Permission\Models\Role as SpatieRole;
use App\Models\Dzial;

class Role extends SpatieRole
{
    public $guard_name = 'web';
    public const TEAM_FOREIGN_KEY = 'dzial_id';
    
    protected $fillable = [
        'name',
        'guard_name',
        'dzial_id',
    ];

    public function dzial()
    {
        return $this->belongsTo(Dzial::class);
    }
}