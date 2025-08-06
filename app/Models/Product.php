<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'image',
        'base_price',
        'category_id',
        'status',
        'promotion',
    ];

    protected $casts = [
        'base_price' => 'decimal:2',
        'status' => 'boolean',
        'promotion' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function flavors()
    {
        return $this->variants()->where('type', 'flavor');
    }

    public function addons()
    {
        return $this->variants()->where('type', 'addon');
    }

    public function complements()
    {
        return $this->variants()->where('type', 'complement');
    }

    public function drinks()
    {
        return $this->variants()->where('type', 'drink');
    }
}
