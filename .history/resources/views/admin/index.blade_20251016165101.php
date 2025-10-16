@extends('layouts.backend') 
@section('content')
        
          <!-- ==================================================== -->
          <!-- Start right Content here -->
          <!-- ==================================================== -->
          <div class="page-content">

               <!-- Start Container Fluid -->
               <div class="container-fluid">

                    <!-- Start here.... -->
                    <div class="row">
                         <div class="col-xxl-5">
                              <div class="row">
                                   <div class="col-md-6">
                                        <div class="card overflow-hidden">
                                             <div class="card-body">
                                                  <div class="row">
                                                       <div class="col-6">
                                                            <div class="avatar-md bg-soft-primary rounded">
                                                                 <iconify-icon icon="solar:cart-5-bold-duotone" class="avatar-title fs-32 text-primary"></iconify-icon>
                                                            </div>
                                                       </div> <!-- end col -->
                                                       <div class="col-6 text-end">
                                                            <p class="text-muted mb-0 text-truncate">Total Orders</p>
                                                            <h3 class="text-dark mt-1 mb-0">{{ $totalOrder->count() ?? 0 }}</h3>
                                                       </div> <!-- end col -->
                                                  </div> <!-- end row-->
                                             </div> <!-- end card body -->
                                             <div class="card-footer py-2 bg-light bg-opacity-50">
                                                  <div class="d-flex align-items-center justify-content-between">
                                                       <div>
                                                            <span class="text-success"> <i class="bx bxs-up-arrow fs-12"></i> 2.3%</span>
                                                            {{-- <span class="text-muted ms-1 fs-12">Last Week</span> --}}
                                                       </div>
                                                       {{-- --}}
                                                  </div>
                                             </div> <!-- end card body -->
                                        </div> <!-- end card -->
                                   </div> <!-- end col -->
                                   <div class="col-md-6">
                                        <div class="card overflow-hidden">
                                             <div class="card-body">
                                                  <div class="row">
                                                       <div class="col-6">
                                                            <div class="avatar-md bg-soft-primary rounded">
                                                                 <i class="bx bx-award avatar-title fs-24 text-primary"></i>
                                                            </div>
                                                       </div> <!-- end col -->
                                                       <div class="col-6 text-end">
                                                            <p class="text-muted mb-0 text-truncate">In Progress</p>
                                                            <h3 class="text-dark mt-1 mb-0">{{ $orderCounts['In Progress'] ?? 0 }}</h3>
                                                       </div> <!-- end col -->
                                                  </div> <!-- end row-->
                                             </div> <!-- end card body -->
                                             <div class="card-footer py-2 bg-light bg-opacity-50">
                                                  <div class="d-flex align-items-center justify-content-between">
                                                       <div>
                                                            <span class="text-success"> <i class="bx bxs-up-arrow fs-12"></i> 8.1%</span>
                                                            
                                                       </div>
                                                      
                                                  </div>
                                             </div> <!-- end card body -->
                                        </div> <!-- end card -->
                                   </div> <!-- end col -->
                                   <div class="col-md-6">
                                        <div class="card overflow-hidden">
                                             <div class="card-body">
                                                  <div class="row">
                                                       <div class="col-6">
                                                            <div class="avatar-md bg-soft-primary rounded">
                                                                 <i class="bx bxs-backpack avatar-title fs-24 text-primary"></i>
                                                            </div>
                                                       </div> <!-- end col -->
                                                       <div class="col-6 text-end">
                                                            <p class="text-muted mb-0 text-truncate">Delivered</p>
                                                            <h3 class="text-dark mt-1 mb-0">{{ $orderCounts['Delivered'] ?? 0 }}</h3>
                                                       </div> <!-- end col -->
                                                  </div> <!-- end row-->
                                             </div> <!-- end card body -->
                                             <div class="card-footer py-2 bg-light bg-opacity-50">
                                                  <div class="d-flex align-items-center justify-content-between">
                                                       <div>
                                                            <span class="text-success"> <i class="bx bxs-down-arrow fs-12"></i> 12.3%</span>
                                                            
                                                       </div>
                                                      
                                                  </div>
                                             </div> <!-- end card body -->
                                        </div> <!-- end card -->
                                   </div> <!-- end col -->
                                   <div class="col-md-6">
                                        <div class="card overflow-hidden">
                                             <div class="card-body">
                                                  <div class="row">
                                                       <div class="col-6">
                                                            <div class="avatar-md bg-soft-primary rounded">
                                                                 <i class="bx bx-dollar-circle avatar-title text-primary fs-24"></i>
                                                            </div>
                                                       </div> <!-- end col -->
                                                       <div class="col-6 text-end">
                                                            <p class="text-muted mb-0 text-truncate">Total Sales</p>
                                                            <h3 class="text-dark mt-1 mb-0">{{ $orderCounts['Total Sales'] ?? 0 }} MMK</h3>
                                                       </div> <!-- end col -->
                                                  </div> <!-- end row-->
                                             </div> <!-- end card body -->
                                             <div class="card-footer py-2 bg-light bg-opacity-50">
                                                  <div class="d-flex align-items-center justify-content-between">
                                                       <div>
                                                            <span class="text-success"> <i class="bx bxs-down-arrow fs-12"></i> 10.6%</span>
                                                            
                                                       </div>
                                                      
                                                  </div>
                                             </div> <!-- end card body -->
                                        </div> <!-- end card -->
                                   </div> <!-- end col -->
                              </div> <!-- end row -->
                         </div> <!-- end col -->

                         <div class="col-xxl-7">
                              <div class="card">
                                   <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center">
                                             <h4 class="card-title">Performance</h4>
                                             <div>
                                                  <button type="button" class="btn btn-sm btn-outline-light">ALL</button>
                                                  <button type="button" class="btn btn-sm btn-outline-light">1M</button>
                                                  <button type="button" class="btn btn-sm btn-outline-light">6M</button>
                                                  <button type="button" class="btn btn-sm btn-outline-light active">1Y</button>
                                             </div>
                                        </div> <!-- end card-title-->

                                        <div dir="ltr">
                                             <div id="dash-performance-chart" class="apex-charts"></div>
                                        </div>
                                   </div> <!-- end card body -->
                              </div> <!-- end card -->
                         </div> <!-- end col -->
                    </div> <!-- end row -->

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
                                                                 <th>Created at</th>
                                                                 <th>Customer Name</th> {{-- Changed from Customer --}}
                                                                 <th>Customer Email</th> {{-- Added --}}
                                                                 <th>Total Amount</th> {{-- Changed from Total --}}
                                                                 <th>Payment Type</th> {{-- Changed from Payment Status --}}
                                                                 <th>Items Qty</th> {{-- Changed from Items --}}
                                                                 {{-- <th>Delivery Number</th> --}}
                                                                 <th>Order Status</th> {{-- Consolidated --}}
                                                                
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
                                                                 <td> {{ number_format( (float) $order->billing_total, 2) }} MMK</td> Cast to float to ensure calculation
                                                                 <td>
                                                                      @php
                                                                           $paymentTypeBadgeClass = '';
                                                                           if ($order->billing_payment_type == 1) $paymentTypeBadgeClass = 'bg-info text-light'; // COD
                                                                           elseif ($order->billing_payment_type == 0) $paymentTypeBadgeClass = 'bg-success text-light'; // Online
                                                                           else $paymentTypeBadgeClass = 'bg-secondary text-light';
                                                                      @endphp
                                                                      {{-- <span class="badge {{ $paymentTypeBadgeClass }} px-2 py-1 fs-13">{{ $order->payment_type_name }}</span> --}}
                                                                      <span class="badge {{ $paymentTypeBadgeClass }} px-2 py-1 fs-13">Cash On Delivery</span>
                                                                 </td>
                                                                 <td> {{ $order->products_count }}</td> {{-- Uses withCount('products') --}}
                                                                 {{-- <td> {{ $order->delivery_number ?? '-' }}</td> --}}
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
                                        
                                   </div>
                              </div>
                         </div>

               </div>
               <!-- End Container Fluid -->
@endsection
               