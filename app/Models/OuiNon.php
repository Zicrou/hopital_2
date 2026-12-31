<?php

namespace App\Models;

use App\Models\Concerns\HasUuid;
use Illuminate\Database\Eloquent\Model;

class OuiNon extends Model
{
    use HasUuid;

    protected $table = 'oui_nons';

    protected $fillable = [
        'libelle',
    ];

    protected $casts = [
        'id' => 'string',
    ];
}
