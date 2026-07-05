<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Participant extends Model
{
    use HasFactory;

    protected $fillable = [
        'participant_id', 'user_id', 'first_name', 'last_name',
        'email', 'phone', 'organization', 'status'
    ];

    // Relationship with user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relationship with workshops through registrations
    public function workshops()
    {
        return $this->belongsToMany(Workshop::class, 'registrations')
                    ->withPivot('registration_date', 'payment_status', 'fee')
                    ->withTimestamps();
    }

    // Relationship with registrations
    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    // Accessor for full name
    public function getFullNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }
}