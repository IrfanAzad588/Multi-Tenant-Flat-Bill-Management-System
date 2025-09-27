<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BillCategory extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'owner_id'];

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    // scope to limit to an owner (multi-tenant isolation)
    public function scopeForOwner($query, $ownerId)
    {
        return $query->where('owner_id', $ownerId);
    }

    public function bills()
    {
        return $this->hasMany(Bill::class, 'category_id');
    }
    
    // protected $fillable = ['name', 'owner_id'];

    // public function owner()
    // {
    //     return $this->belongsTo(User::class, 'owner_id');
    // }


    // public function scopeForOwner($query, $ownerId)
    // {
    //     return $query->where('owner_id', $ownerId);
    // }
}
