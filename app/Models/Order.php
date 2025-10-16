<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id','billing_firstname','billing_lastname','billing_email','billing_phone','billing_address1','billing_address2','billing_town','billing_payment_type','billing_payment_image','billing_discount','billing_discount_code','billing_subtotal','billing_total','shipped','delivery_date','delivery_number','disabled'
    ];

    // Cast 'shipped' and 'disabled' to boolean
    protected $casts = [
        'shipped' => 'boolean',
        'disabled' => 'boolean',
    ];

    // Relationship: An order belongs to a user (nullable if guest order)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relationship: An order has many products through the 'order_product' pivot table
    public function products()
    {
        // The pivot table is 'order_product'
        // The foreign keys on the pivot table are 'order_id' and 'product_id'
        // The extra pivot columns are 'quantity' and 'price'
        return $this->belongsToMany(Product::class, 'order_product')
                    ->withPivot('quantity', 'price') // Include pivot data
                    ->withTimestamps(); // If your pivot table also has timestamps
    }

    // Helper to get payment type name
    public function getPaymentTypeNameAttribute()
    {
        switch ($this->billing_payment_type) {
            case 0: return 'Cash on Delivery';
            case 1: return 'Online Payment';
            default: return 'Unknown';
        }
    }

    // Helper to get payment status based on type
    public function getPaymentStatusNameAttribute()
    {
        // This is a simplified example; you might have a more complex payment system
        if ($this->billing_payment_type == 0) {
            return $this->shipped ? 'Paid (COD)' : 'Pending (COD)'; // COD is paid on delivery
        } else {
            // For online payments, you'd typically have another field, e.g., 'is_paid'
            return 'Online (Status Unknown)'; // Placeholder, refine based on your actual payment integration
        }
    }

    // Helper to get order status (combining shipped and disabled)
    public function getOrderStatusNameAttribute()
    {
        if ($this->disabled) {
            return 'Canceled';
        }
        if ($this->shipped && $this->delivery_date) {
            // Assuming if shipped is true and has a delivery date, it's delivered
            return 'Delivered';
        }
        if ($this->shipped) {
            return 'Shipped/Delivering'; // If shipped but no delivery date, it's in transit
        }
        // You might introduce other statuses like 'Processing', 'Packaging' based on 'status' column if you add it.
        // For now, based on provided schema, using simple states.
        return 'Pending';
    }

}
