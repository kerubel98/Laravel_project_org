<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Units extends Model
{
    /** @use HasFactory<\Database\Factories\UnitsFactory> */
    use HasFactory;

    protected $guarded = [];

    public function creat(){
        return Organization::created($this);
    }

}
