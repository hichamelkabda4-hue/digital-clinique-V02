<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medicament extends Model
{
    protected $fillable = [
        'Nom_medicament',
        'Dosage',
        'Unite',
        'Quantite',
        'Jours',
        'Comprimes',
        'Posologie',
    ];
    protected $casts = [
    'Posologie' => 'array',
];
}
