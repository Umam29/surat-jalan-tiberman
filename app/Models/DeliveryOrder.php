<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DeliveryOrder extends Model
{
    public $timestamps = true;
    protected $fillable = ['number', 'receiver', 'address', 'description', 'created_by'];

    public function details(): HasMany
    {
        return $this->hasMany(DeliveryOrderDetail::class, 'delivery_order_id', 'id');
    }

    public function pods(): HasMany
    {
        return $this->hasMany(ProofOfDelivery::class, 'delivery_order_id', 'id');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(DoLog::class, 'delivery_order_id', 'id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }
}
