<?php

namespace Modules\Api\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\Api\Database\Factories\EmployerFactory;

class Employer extends Model
{
    /** @use HasFactory<\Database\Factories\EmployerFactory> */
    use HasFactory;

    protected static function newFactory() :EmployerFactory
    {
        return EmployerFactory::new();
    }

    public function jobs() {
        return $this->hasMany(Job::class);
    }
}
