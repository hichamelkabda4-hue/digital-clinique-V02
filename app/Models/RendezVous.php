<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RendezVous extends Model
{
    protected $fillable = ['nom', 'prenom', 'telephone', 'date', 'id_patient', 'id_time', 'id_acte', 'statut'];
}
