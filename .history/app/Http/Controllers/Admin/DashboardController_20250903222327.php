<?php

namespace App\Http\Controllers\Admin;

use App\Models\Order;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
       /// Fetch all orders with their associated user and eager load products count via the pivot
        $orders = Order::with('user')
                    ->withCount('products') // Count products via the many-to-many relationship
                    ->orderBy('created_at', 'desc')
                    ->limit(5)                     // Limit the results to 5
                              ->get();
        $totalOrder  = Order::get();                     // Limit the results to 5
                        

        // Get counts for dashboard cards based on the new schema
        $orderCounts = [
            'Payment Refund' => Order::where('billing_payment_type', 1)->where('shipped', true)->whereNotNull('delivery_date')->count(), // Example: online payments delivered
            'Order Cancel' => Order::where('disabled', true)->count(), // Using 'disabled' for canceled orders
            'Order Shipped' => Order::where('shipped', true)->whereNull('delivery_date')->count(), // Shipped but not yet delivered
            'Order Delivering' => Order::where('shipped', true)->whereNull('delivery_date')->count(), // Assuming 'shipped' implies delivering until delivery_date is set
            'Pending Payment' => Order::where('billing_payment_type', 0)->where('shipped', false)->count(), // Example for COD pending payment
            'Delivered' => Order::where('shipped', true)->whereNotNull('delivery_date')->count(),
            'In Progress' => Order::where('shipped', false)->where('disabled', false)->count(), // Orders not yet shipped and not canceled
             'Total Sales' => Order::where('shipped', true) // Only include shipped orders
                                   ->whereNotNull('delivery_date') // And those with a delivery date (implying delivered)
                                   ->sum('billing_total')
        ];

        return view('admin.index',compact('orders','orderCounts','totalOrder'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}