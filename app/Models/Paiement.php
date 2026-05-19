<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paiement extends Model
{
    protected $fillable = ['id_facture', 'id_seance', 'montant', 'date'];

}
