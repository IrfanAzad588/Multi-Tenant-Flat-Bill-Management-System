<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bill extends Model
{
    use HasFactory;
    protected $fillable = ['flat_id', 'category_id', 'month', 'amount', 'due_amount', 'status', 'notes', 'paid_amount'];


    public function flat()
    {
        return $this->belongsTo(Flat::class);
    }
    public function category()
    {
        return $this->belongsTo(BillCategory::class);
    }


    public function scopeForOwner($query, $ownerId)
    {
        return $query->whereHas('flat.building', function ($q) use ($ownerId) {
            $q->where('owner_id', $ownerId);
        });
    }
}
