<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
    'name', 'email', 'datetime', 'no_of_people', 'special_request', 'status'
];

    protected $casts = [
        'datetime' => 'datetime',
    ];
}
