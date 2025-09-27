<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Flat extends Model
{
    use HasFactory;
    protected $fillable = ['building_id', 'flat_number', 'owner_name', 'owner_contact', 'owner_email'];

    public function building()
    {
        return $this->belongsTo(Building::class);
    }

    public function bills()
    {
        return $this->hasMany(Bill::class);
    }

    // scope to restrict to owner
    public function scopeForOwner($query, $ownerId)
    {
        return $query->whereHas('building', function ($q) use ($ownerId) {
            $q->where('owner_id', $ownerId);
        });
    }
}
