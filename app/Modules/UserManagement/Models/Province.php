<?php

namespace App\Modules\UserManagement\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Province extends Model
{
    protected $fillable = ['name'];

    // Province has many Districts
    public function districts(): HasMany
    {
        return $this->hasMany(District::class);
    }

    // Direct access to Municipalities from Province
    public function municipalities(): HasManyThrough
    {
        return $this->hasManyThrough(Municipality::class, District::class);
    }
}
