<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'message',
        'type',
        'read'
    ];

    protected $casts = [
        'read' => 'boolean',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}