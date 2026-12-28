<?php

namespace Modules\Guaranty\Models;

use Illuminate\Database\Eloquent\Model;

class Guaranty extends Model
{
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'title',
        'slug'
    ];
}
