<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name_ar',
        'name_en',
    ];

    protected $hidden = [
        'name_ar',
        'name_en',
        'created_at',
        'updated_at',
    ];

    protected $appends = ['name'];

    public function books()
    {
        return $this->hasMany(Book::class);
    }

    private function localized(string $field): ?string
    {
        $locale = app()->getLocale();
        $other  = $locale === 'ar' ? 'en' : 'ar';

        return $this->{$field . '_' . $locale} ?: $this->{$field . '_' . $other};
    }

    public function getNameAttribute()
    {
        return $this->localized('name');
    }
}
