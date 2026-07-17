<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'publisher',
        'year',
        'cover_image',
        'category_id',
        'type',
        'ebook_link',
        'status',
        'borrower_name',
        'loan_duration',
        'fine_per_day',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
