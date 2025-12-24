<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'uuid',
        'name',
        'category',
        'price',
        'stock',
        'description',
        'file_path'
    ];

    protected $casts = [
        'price' => 'integer',
        'stock' => 'integer',
    ];

    protected static function booted()
    {
        static::creating(function ($product) {
            $product->uuid = Str::uuid();
        });
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
