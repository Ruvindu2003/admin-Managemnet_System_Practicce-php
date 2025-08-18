<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Country;

class City extends Model
{
    use HasFactory;

    protected $table = 'states';

    protected $fillable = [
        'country_id',
        'name',
    ];

    /**
     * A state belongs to a country
     */
    public function country()
    {
        return $this->belongsTo(Country::class);
    }
}
