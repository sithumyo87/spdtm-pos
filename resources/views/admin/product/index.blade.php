@extends('layouts.backend')
@section('content')
    <div class="page-content">

        <!-- Start Container Fluid -->
        <div class="container-fluid">

            <div class="row">
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center gap-1">
                            <h4 class="card-title flex-grow-1">All Product List</h4>

                            <a href="{{ route('product.create') }}" class="btn btn-sm btn-primary">
                                Add Product
                            </a>
                        </div>
                        <div>

                            <div class="table-responsive">
                                <table class="table align-middle mb-0 table-hover table-centered">
                                    <thead class="bg-light-subtle">
                                        <tr>
                                            <th>No</th>
                                            <th>Image</th>
                                            {{-- <th>Product</th> --}}
                                            {{-- <th>Summary</th> --}}
                                            <th>Description</th>
                                            <th>Category</th>
                                            {{-- <th>Sub Category</th> --}}
                                            {{-- <th>Colors</th> --}}
                                            <th>Price</th>
                                            <th>Discount</th>
                                            <th>Sale Price</th>
                                            {{-- <th>Status</th> --}}
                                            <!-- <th>Created At</th> -->
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i = 1; ?>
                                        @foreach ($products as $key => $p)
                                            {{-- <td>{{$p->name}}</td>
                        <td>{{ Str::limit($p->summary, 20) }}</td>
                        <td>{{ Str::limit($p->description, 20) }}</td>
                        <td>{{$p->category_prod->name ?? ''}}</td>
                        <td>{{$p->sub_category->name ?? ''}}</td> --}}
                                            <tr>
                                                <td>{{ $products->firstItem() + $key }}</td>
                                                <td>
                                                    <div class="d-flex align-items-center gap-2">
                                                        <div
                                                            class="rounded bg-light avatar-md d-flex align-items-center justify-content-center">

                                                            @if ($p->image)
                                                                @php $img = explode('|', $p->image); @endphp
                                                                <img src="{{ Storage::url($img[0]) }}" alt=""
                                                                    class="avatar-md">
                                                            @endif
                                                        </div>
                                                        <div>
                                                            <a href="#!"
                                                                class="text-dark fw-medium fs-15">{{ $p->name }}</a>
                                                            <p class="text-muted mb-0 mt-1 fs-13">{{ $p->brand->name }} </p>
                                                        </div>
                                                    </div>

                                                </td>
                                                <td>{{ $p->description }}</td>

                                                <td> {{ $p->category->name }}</td>
                                                <td> {{ $p->price }}</td>
                                                <td> {{ $p->discount }}%</td>
                                                <td> {{ $p->sale_price }}</td>
                                                {{-- <td> {{ $p->status }}</td> --}}
                                                <td>
                                                    <div class="d-flex gap-2">
                                                        <a href="{{ route('product.product_detail', $p->id) }}"
                                                            class="btn btn-light btn-sm"><iconify-icon
                                                                icon="solar:eye-broken"
                                                                class="align-middle fs-18"></iconify-icon></a>
                                                        <a href="{{ route('product.edit', $p->id) }}"
                                                            class="btn btn-soft-primary btn-sm"><iconify-icon
                                                                icon="solar:pen-2-broken"
                                                                class="align-middle fs-18"></iconify-icon></a>
                                                        <button type="button"
                                                            class="btn btn-soft-danger btn-sm delete-product-btn"
                                                            data-product-id="{{ $p->id }}">
                                                            <iconify-icon icon="solar:trash-bin-minimalistic-2-broken"
                                                                class="align-middle fs-18"></iconify-icon>
                                                        </button>

                                                        {{-- Hidden Delete Form for each product --}}
                                                        <form id="delete-form-{{ $p->id }}"
                                                            action="{{ route('product.destroy', $p->id) }}" method="POST"
                                                            style="display: none;">
                                                            @csrf
                                                            @method('DELETE')
                                                        </form>
                                                    </div>
                                                </td>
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
                                        {!! $products->links('vendor.pagination.custom') !!}
                                    </div>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>

            </div>

        </div>
        <!-- End Container Fluid -->
    @endsection

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const deleteButtons = document.querySelectorAll('.delete-product-btn');

                deleteButtons.forEach(button => {
                    button.addEventListener('click', function() {
                        const productId = this.dataset.productId; // Get product ID from data attribute

                        // Show native browser confirmation dialog
                        if (confirm(
                                'Are you sure you want to delete this item? This action cannot be undone.'
                                )) {
                            // User confirmed, submit the corresponding hidden form
                            const deleteForm = document.getElementById('delete-form-' + productId);
                            if (deleteForm) {
                                deleteForm.submit();
                            } else {
                                console.error('Error: Delete form not found for product ID:',
                                productId);
                            }
                        }
                        // If user cancels, do nothing.
                    });
                });
            });
        </script>
    @endpush
