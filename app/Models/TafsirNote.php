<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TafsirNote extends Model
{
    protected $table = 'tafsir_notes';

    protected $fillable = ['ayah_ref', 'mufassir', 'read_on', 'teach_point', 'volume', 'will_teach', 'excerpt'];

    protected $casts = ['read_on' => 'date', 'will_teach' => 'boolean'];
}
