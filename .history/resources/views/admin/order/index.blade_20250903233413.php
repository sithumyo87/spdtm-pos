@extends('layouts.backend')
@section('content')
     <div class="page-content">

                    <!-- Start Container Fluid -->
                    <div class="container-xxl">

                         <div class="row">
                              <div class="col-md-6 col-xl-3">
                                   <div class="card">
                                        <div class="card-body">
                                             <div class="d-flex align-items-center justify-content-between">
                                                  <div>
                                                       <h4 class="card-title mb-2">All Orders</h4>
                                                       <p class="text-muted fw-medium fs-22 mb-0">{{ $totalOrder->count() ?? 0 }}</p>
                                                  </div>
                                                  <div>
                                                      <div class="avatar-md bg-primary bg-opacity-10 rounded">
                                                            <iconify-icon icon="solar:document-text-broken" class="fs-32 text-primary avatar-title"></iconify-icon>
                                                       </div>
                                                  </div>
                                             </div>
                                        </div>
                                   </div>
                              </div>      

                              <div class="col-md-6 col-xl-3">
                                   <div class="card">
                                        <div class="card-body">
                                             <div class="d-flex align-items-center justify-content-between">
                                                  <div>
                                                       <h4 class="card-title mb-2">In Progress Orders</h4>
                                                       <p class="text-muted fw-medium fs-22 mb-0">{{ $orderCounts['In Progress'] ?? 0 }}</p>
                                                  </div>
                                                  <div>
                                                       <div class="avatar-md bg-primary bg-opacity-10 rounded">
                                                            <iconify-icon icon="solar:inbox-line-broken" class="fs-32 text-primary avatar-title"></iconify-icon>
                                                       </div>
                                                  </div>
                                             </div>
                                        </div>
                                   </div>
                              </div>

                               <div class="col-md-6 col-xl-3">
                                   <div class="card">
                                        <div class="card-body">
                                             <div class="d-flex align-items-center justify-content-between">
                                                  <div>
                                                       <h4 class="card-title mb-2">Delivered Orders</h4>
                                                       <p class="text-muted fw-medium fs-22 mb-0">{{ $orderCounts['Delivered'] ?? 0 }}</p>
                                                  </div>
                                                  <div>
                                                       <div class="avatar-md bg-primary bg-opacity-10 rounded">
                                                            <iconify-icon icon="solar:clipboard-check-broken" class="fs-32 text-primary avatar-title"></iconify-icon>
                                                       </div>
                                                  </div>
                                             </div>
                                        </div>
                                   </div>
                              </div>

                              <div class="col-md-6 col-xl-3">
                                   <div class="card">
                                        <div class="card-body">
                                             <div class="d-flex align-items-center justify-content-between">
                                                  <div>
                                                       <h4 class="card-title mb-2">Canceled Orders</h4>
                                                       <p class="text-muted fw-medium fs-22 mb-0">{{ $orderCounts['Order Cancel'] ?? 0 }}</p>
                                                  </div>
                                                  <div>
                                                       <div class="avatar-md bg-primary bg-opacity-10 rounded">
                                                            <iconify-icon icon="solar:cart-cross-broken" class="fs-32 text-primary avatar-title"></iconify-icon>
                                                       </div>
                                                  </div>
                                             </div>
                                        </div>
                                   </div>
                              </div>
                         </div>

                         <div class="row">
                              <div class="col-xl-12">
                                   <div class="card">
                                        <div class="d-flex card-header justify-content-between align-items-center">
                                             <div>
                                                  <h4 class="card-title">All Order List</h4>
                                             </div>
                                             {{-- <div class="dropdown">
                                                  <a href="#" class="dropdown-toggle btn btn-sm btn-outline-light rounded" data-bs-toggle="dropdown" aria-expanded="false">
                                                       This Month
                                                  </a>
                                                  <div class="dropdown-menu dropdown-menu-end">
                                                       <!-- item-->
                                                       <a href="#!" class="dropdown-item">Download</a>
                                                       <!-- item-->
                                                       <a href="#!" class="dropdown-item">Export</a>
                                                       <!-- item-->
                                                       <a href="#!" class="dropdown-item">Import</a>
                                                  </div>
                                             </div> --}}
                                        </div>
                                        <div class="card-body p-0">
                                             <div class="table-responsive">
                                                  <table class="table align-middle mb-0 table-hover table-centered">
                                                       <thead class="bg-light-subtle">
                                                            <tr>
                                                                 <th>Order ID</th>
                                                                 <th>Ordered at</th>
                                                                 <th>Customer Name</th> {{-- Changed from Customer --}}
                                                                 <th>Customer Email</th> {{-- Added --}}
                                                                 <th>Total Amount</th> {{-- Changed from Total --}}
                                                                 <th>Payment Type</th> {{-- Changed from Payment Status --}}
                                                                 <th>Items Qty</th> {{-- Changed from Items --}}
                                                                 <th>Delivery Number</th>
                                                                 <th>Order Status</th> {{-- Consolidated --}}
                                                                 <th>Action</th>
                                                            </tr>
                                                       </thead>
                                                       <tbody>
                                                            @forelse($orders as $order)
                                                            <tr>
                                                                 <td>
                                                                      #{{ $order->id }}
                                                                 </td>
                                                                 <td>{{ $order->created_at->format('M d , Y') }}</td>
                                                                 <td>
                                                                      <a href="#!" class="link-primary fw-medium">{{ $order->user->name ?? $order->billing_firstname . ' ' . $order->billing_lastname }}</a>
                                                                 </td>
                                                                 <td>{{ $order->billing_email }}</td>
                                                                 <td>{{ number_format( (float) $order->billing_total, 2) }} MMK</td> {{-- Cast to float to ensure calculation --}}
                                                                 <td>
                                                                      @php
                                                                           $paymentTypeBadgeClass = '';
                                                                           if ($order->billing_payment_type == 0) $paymentTypeBadgeClass = 'bg-info text-light'; // COD
                                                                           elseif ($order->billing_payment_type == 1) $paymentTypeBadgeClass = 'bg-success text-light'; // Online
                                                                           else $paymentTypeBadgeClass = 'bg-secondary text-light';
                                                                      @endphp
                                                                      {{-- <span class="badge {{ $paymentTypeBadgeClass }} px-2 py-1 fs-13">{{ $order->payment_type_name }}</span> --}}
                                                                      <span class="badge {{ $paymentTypeBadgeClass }} px-2 py-1 fs-13">Cash On Delivery</span>
                                                                 </td>
                                                                 <td> {{ $order->products->sum('pivot.quantity') ?? 0 }}</td> {{-- Uses withCount('products') --}}
                                                                 <td> {{ $order->delivery_number ?? '-' }}</td>
                                                                 <td>
                                                                      @php
                                                                           $orderStatusBadgeClass = '';
                                                                           if ($order->order_status_name == 'Delivered') $orderStatusBadgeClass = 'border border-success text-success';
                                                                           elseif ($order->order_status_name == 'Canceled') $orderStatusBadgeClass = 'border border-danger text-danger';
                                                                           elseif ($order->order_status_name == 'Shipped/Delivering') $orderStatusBadgeClass = 'border border-warning text-warning';
                                                                           else $orderStatusBadgeClass = 'border border-primary text-primary'; // Pending, Processing, etc.
                                                                      @endphp
                                                                      <span class="badge {{ $orderStatusBadgeClass }} px-2 py-1 fs-13">{{ $order->order_status_name }}</span>
                                                                 </td>
                                                                 <td>
                                                                      <div class="d-flex gap-2">
                                                                           <a href="{{ route('order.show', $order->id) }}" class="btn btn-light btn-sm"><iconify-icon icon="solar:eye-broken" class="align-middle fs-18"></iconify-icon></a>
                                                                           <a href="{{ route('order.edit', $order->id) }}" class="btn btn-soft-primary btn-sm"><iconify-icon icon="solar:pen-2-broken" class="align-middle fs-18"></iconify-icon></a>
                                                                           {{-- Delete Button with confirmation --}}
                                                                           <form action="{{ route('order.destroy', $order->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this order? This action cannot be undone.');">
                                                                                @csrf
                                                                                @method('DELETE')
                                                                                <button type="submit" class="btn btn-soft-danger btn-sm"><iconify-icon icon="solar:trash-bin-minimalistic-2-broken" class="align-middle fs-18"></iconify-icon></button>
                                                                           </form>
                                                                      </div>
                                                                 </td>
                                                            </tr>
                                                            @empty
                                                            <tr>
                                                                 <td colspan="10" class="text-center py-4">No orders found.</td>
                                                            </tr>
                                                            @endforelse
                                                       </tbody>
                                                  </table>
                                             </div>
                                             <!-- end table-responsive -->
                                        </div>
                                        <div class="card-footer border-top">
                                             <nav aria-label="Page navigation example">
                                                  <ul class="pagination justify-content-end mb-0">
                                                       {{ $orders->links() }} {{-- Laravel Pagination Links --}}
                                                  </ul>
                                             </nav>
                                        </div>
                                   </div>
                              </div>
                         </div>

                    </div>
                    <!-- End Container Fluid -->

     </div>
@endsection
