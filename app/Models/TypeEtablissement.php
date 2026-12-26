<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\HasUuid;

class TypeEtablissement extends Model
{
    use HasUuid;
    protected $table = 'type_etablissements';

    protected $fillable = [
        'nom',
    ];

    protected $casts = [
        'id' => 'string',
    ];
}
