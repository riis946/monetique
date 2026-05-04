<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    // On définit les champs qui peuvent être remplis via un formulaire
    protected $fillable = [
        'title',
        'description',
        'goal',
        'contract_address'
    ];
}