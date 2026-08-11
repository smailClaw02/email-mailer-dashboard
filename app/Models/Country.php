<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Country extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'iso_code',
        'flag_emoji',
        'timezone',
        'peak_start_hour',
        'peak_end_hour',
    ];

    public function isps(): HasMany
    {
        return $this->hasMany(ISP::class);
    }

    public function resources(): HasManyThrough
    {
        return $this->hasManyThrough(Resource::class, ISP::class, 'country_id', 'isp_id');
    }
}
