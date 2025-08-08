<?php

namespace Modules\Api\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Api\Database\Factories\JobFactory;

class Job extends Model {
    use HasFactory;
    protected $table = 'job_list';
    protected $fillable = ['title', 'salary']; // para pruebas solamente

    protected static function newFactory() :JobFactory
    {
        return JobFactory::new();
    }

    public function employer() {
        return $this->belongsTo(Employer::class);
    }

    public function tags() {
        return $this->belongsToMany(Tag::class, foreignPivotKey: 'job_listing_id');
    }
}
