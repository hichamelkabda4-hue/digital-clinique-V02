<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SoinDentaire extends Model
{
    protected $fillable = ['id_acte', 'id_dent', 'id_patient', 'date', 'remarque'];
}
