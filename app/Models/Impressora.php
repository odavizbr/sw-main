<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Impressora extends Model
{
    protected $table = 'impressoras';

    protected $fillable = [
        'marca',
        'tipo',
        'multi',
        'datacad',
        'foto'
    ];

    public $timestamps = true;
}

