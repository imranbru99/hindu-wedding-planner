<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VivahaPlan extends Model
{
    protected $table = 'vivaha_plans';

    protected $fillable = ['couple_names', 'muhurta_on', 'priest_name', 'mandap', 'families_told', 'city_name', 'note'];

    protected $casts = ['muhurta_on' => 'datetime', 'families_told' => 'boolean'];
}
