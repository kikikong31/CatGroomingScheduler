<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Pet;
use App\Models\GroomingService;
use App\Models\Staff;
use App\Models\User;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'pet_id',
        'grooming_service_id',
        'staff_id',
        'start_time',
        'end_time',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pet()
    {
        return $this->belongsTo(Pet::class);
    }

    public function groomingService()
    {
        return $this->belongsTo(GroomingService::class);
    }

    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }
}
