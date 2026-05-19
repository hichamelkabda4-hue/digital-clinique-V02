<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seance extends Model
{
    protected $fillable = ['id_soin_dentaire', 'date', 'notes', 'numero'];
}
