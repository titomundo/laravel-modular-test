<?php

namespace Modules\Api\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Api\Database\Factories\TagFactory;

class Tag extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [];

    protected static function newFactory(): TagFactory
    {
        return TagFactory::new();
    }

    public function jobs() {
        return $this->belongsToMany(Job::class, relatedPivotKey: 'job_listing_id');
    }
}
