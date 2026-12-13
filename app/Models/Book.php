<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'name',
        'author',
        'freeQuantity',
        'price',
        'description',
        'category_id',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function orders()
    {
        return $this->belongsToMany(Order::class, 'book_order')
            ->withPivot('quantity', 'return_date', 'returned_at')
            ->withTimestamps();
    }


    protected $appends = ['available_quantity'];

   public function getAvailableQuantityAttribute()
   {
        return $this->freeQuantity - $this->reservedQuantity;
   }
}
