<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GroomingService extends Model
{
    use HasFactory;
    public function staff()
    {
        return $this->belongsToMany(Staff::class, 'grooming_service_staff');
    }

}
