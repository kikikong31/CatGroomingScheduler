<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'bio', 'started_at'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function services()
    {
        return $this->belongsToMany(GroomingService::class, 'grooming_service_staff');
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}
