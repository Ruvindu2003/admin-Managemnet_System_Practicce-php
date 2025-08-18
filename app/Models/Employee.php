<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Employee extends Model
{
    use HasFactory;

    protected $table = 'employees';

    protected $fillable = [
        'country_id',
        'state_id',
        'city_id',
        'firstName',
        'lastName',
        'email',
        'adress',
        'zip_code',
        'date_of_birth',
        'hire_date',
    ];

    /**
     * An employee belongs to a country
     */
    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    /**
     * An employee belongs to a state
     */
    public function state()
    {
        return $this->belongsTo(State::class);
    }

    /**
     * An employee belongs to a city
     */
    public function city()
    {
        return $this->belongsTo(City::class);
    }
}