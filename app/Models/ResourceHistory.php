<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResourceHistory extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'resource_id',
        'version',
        'title',
        'content',
        'tags',
        'changed_by',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'version' => 'integer',
    ];

    public function resource(): BelongsTo
    {
        return $this->belongsTo(Resource::class);
    }
}
