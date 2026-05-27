<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = ['client_name', 'phone', 'idea_description', 'appointment_date', 'status'];
}
