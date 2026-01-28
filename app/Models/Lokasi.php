<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lokasi extends Model
{
    use HasFactory;

    protected $table = 'lokasis'; 

    protected $fillable = [
        'nama_lokasi',
    ];

    // Optional: Add relationship back to events
    public function events()
    {
        return $this->hasMany(Event::class);
    }
}