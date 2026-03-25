<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donor extends Model
{
    protected $fillable = ['name', 'blood_type', 'city', 'district', 'latitude', 'longitude', 'phone', 'availability'];
}
