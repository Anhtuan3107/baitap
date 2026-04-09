<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    // Tên bảng (không bắt buộc nhưng nên có)
    protected $table = 'categories';

    // Các field cho phép insert/update
    protected $fillable = [
        'name'
    ];

    // Quan hệ: 1 Category có nhiều Product
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    // Scope: tìm kiếm category theo tên
    public function scopeSearch($query, $keyword)
    {
        if ($keyword) {
            return $query->where('name', 'like', '%' . $keyword . '%');
        }
        return $query;
    }
}