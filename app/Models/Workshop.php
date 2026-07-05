<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Workshop extends Model
{
    use HasFactory;

    protected $fillable = [
        'workshop_code',
        'title',
        'description',
        'start_date',
        'end_date',
        'venue',
        'capacity',
        'status'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    // Relationship with participants through registrations
    public function participants()
    {
        return $this->belongsToMany(Participant::class, 'registrations')
                    ->withPivot('registration_date', 'payment_status', 'fee')
                    ->withTimestamps();
    }

    // Relationship with registrations
    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }
}