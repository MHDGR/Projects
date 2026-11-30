<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Airplane extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'company',
        'model',
        'manufacture_year',
        'passenger_capacity',
        'status',
    ];
}
