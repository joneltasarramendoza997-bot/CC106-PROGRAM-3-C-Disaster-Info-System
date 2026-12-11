<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EvacuationCenter extends Model
{
    protected $fillable = ['name', 'address', 'landmark', 'capacity', 'is_published'];
}
