<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    // Tên bảng (Laravel tự hiểu nhưng ghi rõ cho chắc)
    protected $table = 'products';

    // Các field cho phép insert/update (tránh lỗi mass assignment)
    protected $fillable = [
        'name',
        'price',
        'quantity',
        'image',
        'category_id'
    ];

    // Quan hệ: Product thuộc về Category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Scope: tìm kiếm theo tên
    public function scopeSearch($query, $keyword)
    {
        if ($keyword) {
            return $query->where('name', 'like', '%' . $keyword . '%');
        }
        return $query;
    }

    // Scope: sắp xếp theo giá
    public function scopeSortPrice($query, $sort)
    {
        if ($sort == 'asc') {
            return $query->orderBy('price', 'asc');
        } elseif ($sort == 'desc') {
            return $query->orderBy('price', 'desc');
        }
        return $query;
    }
}