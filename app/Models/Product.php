<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    protected $fillable = [
    'name','brand_id','description','category_id','weight','gender','brand','colors','price','discount','image','status','sale_price','disable'
    ];

    public function category(){
        return $this->belongsTo('App\Models\ProductCat','category_id','id');
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    
    public function orders()
    {
        return $this->belongsToMany(Order::class, 'order_product')
                    ->withPivot('quantity', 'price') // Include pivot data
                    ->withTimestamps();
    }
}
