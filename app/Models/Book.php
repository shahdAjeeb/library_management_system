<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'name_ar',
        'name_en',
        'author_ar',
        'author_en',
        'description_ar',
        'description_en',
        'freeQuantity',
        'price',
        'category_id',
        'image',
    ];

    // لما الكتاب يطلع داخل الطلبات (order->books) بيطلع نظيف.
    // الأدمن بياخد التفاصيل الكاملة عبر BookResource.
    protected $hidden = [
        'name_ar',
        'name_en',
        'author_ar',
        'author_en',
        'description_ar',
        'description_en',
        'image',
        'freeQuantity',
        'reservedQuantity',
        'created_at',
        'updated_at',
    ];

    protected $appends = ['name', 'author', 'description', 'available_quantity', 'image_url'];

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

    private function localized(string $field): ?string
    {
        $locale = app()->getLocale();
        $other  = $locale === 'ar' ? 'en' : 'ar';

        return $this->{$field . '_' . $locale} ?: $this->{$field . '_' . $other};
    }

    public function getNameAttribute()        { return $this->localized('name'); }
    public function getAuthorAttribute()      { return $this->localized('author'); }
    public function getDescriptionAttribute() { return $this->localized('description'); }

    public function getAvailableQuantityAttribute()
    {
        return $this->freeQuantity - $this->reservedQuantity;
    }

    public function getImageUrlAttribute()
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }
}
