@extends('layouts.backend')

@section('content')
{{-- <div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">Users</div>

                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif

                    <table class="table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Roles</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                            <tr>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    @foreach($user->roles as $role)
                                        <span class="badge bg-primary">{{ $role->name }}</span>
                                    @endforeach
                                </td>
                                <td>
                                    <a href="{{ route('users.edit', $user->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                    <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <a href="{{ route('users.create') }}" class="btn btn-success">Create New User</a>
                </div>
            </div>
        </div>
    </div>
</div> --}}
<div class="page-content">

            <!-- Start Container Fluid -->
            <div class="container-xxl">
                <div class="row">
                    <div class="col-xl-12">
                         <div class="card">
                              <div class="d-flex card-header justify-content-between align-items-center">
                                   <div>
                                        <h4 class="card-title">All Customers List</h4>
                                   </div>
                              </div>
                              <div>
                                   <div class="table-responsive">
                                        <table class="table align-middle mb-0 table-hover table-centered">
                                             <thead class="bg-light-subtle">
                                                  <tr>
                                                       <th>ID</th>
                                                       {{-- <th>Customer Image</th> --}}
                                                       <th> Name</th>
                                                       <th>Email</th>
                                                       <th>Created Date</th>
                                                       {{-- <th>Payment Method</th> --}}
                                                       {{-- <th>Status</th> --}}
                                                       {{-- <th>Action</th> --}}
                                                  </tr>
                                             </thead>
                                             <tbody>
                                                @foreach($users as $user)
                                                    <tr> 
                                                        <td>{{ $loop->iteration }}</td>
                                                       {{-- <td><img src="assets/images/users/avatar-2.jpg" class="avatar-sm rounded-circle me-2" alt="..."> </td> --}}
                                                       <td><a href="javascript: void(0);" class="text-body">{{ $user->name }}</a> </td>
                                                       <td>{{ $user->email }}</td>
                                                       <td>{{ $user->created_at }}</td>
                                                       {{-- <td>Cash On Delivery</td> --}}
                                                       
                                                       {{-- <td> 
                                                        @if ($user->disable == 0)
                                                            <span class="badge bg-success-subtle text-success py-1 px-2">Active</span> 
                                                        @else
                                                            <span class="badge bg-danger-subtle text-danger py-1 px-2">Disabled</span> 
                                                        @endif
                                                        
                                                    </td> --}}
                                                       {{-- <td>
                                                            <div class="d-flex gap-2">
                                                                 <a href="#!" class="btn btn-soft-danger btn-sm">Ban User</a>
                                                            </div>
                                                       </td> --}}
                                                  </tr>
                                                @endforeach
                                                  
                                             </tbody>
                                        </table>
                                   </div>
                                   <!-- end table-responsive -->
                              </div>
                              <div class="card-footer border-top">
                            {{-- Laravel's Pagination Links --}}
                            <nav aria-label="Page navigation example">
                                <ul class="pagination justify-content-end mb-0">
                                    <div class="d-flex ">
                                        {!! $users->links('vendor.pagination.custom') !!}
                                    </div>
                                </ul>
                            </nav>
                        </div>
                         </div>
                    </div>

               </div>
            </div>
@endsection