<?php

namespace App\Models\Product;

use App\Models\Admin\Admin;
use App\Models\User\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'name',
        'description',
        'quantity',
        'unit',
        'price',
        'unlock_cost',
        'status',
        'user_id',
        'category_id',
        'reviewed_by',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function reviewer()
    {
        return $this->belongsTo(Admin::class, 'reviewed_by');
    }
    public function images()
    {
        return $this->hasMany(Image::class);
    }
    public function unlockedByUsers()
    {
        return $this->belongsToMany(User::class, 'product_unlocks')->withTimestamps();
    }
}
