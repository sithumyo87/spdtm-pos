@extends('layouts.backend')
@section('content')

    <div class="page-content">

        <!-- Start Container Fluid -->
        <div class="container-xxl">

            <div class="row">
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-body">
                            <!-- Crossfade -->
                            <div id="carouselExampleFade" class="carousel slide carousel-fade" data-bs-ride="carousel">
                                <div class="carousel-inner" role="listbox">
                                    @if ($product->image)
                                        @php
                                            $imgPaths = explode('|', $product->image);
                                            $first = true; // Flag to mark the first item as active
                                        @endphp
                                        @foreach ($imgPaths as $i)
                                            <div class="carousel-item {{ $first ? 'active' : '' }}">
                                                <img src="{{ Storage::url($i) }}" alt="Product Image"
                                                    class="d-block w-100 img-fluid bg-light rounded">
                                            </div>
                                            @php $first = false; @endphp {{-- Set flag to false after the first item --}}
                                        @endforeach
                                    @else
                                        {{-- Fallback if no images are available --}}
                                        <div class="carousel-item active">
                                            <img src="{{ asset('path/to/your/default-image.png') }}"
                                                alt="No Image Available" class="d-block w-100 img-fluid bg-light rounded">
                                        </div>
                                    @endif

                                    {{-- Carousel controls --}}
                                    <a class="carousel-control-prev rounded" href="#carouselExampleFade" role="button"
                                        data-bs-slide="prev">
                                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                        <span class="visually-hidden">Previous</span>
                                    </a>
                                    <a class="carousel-control-next rounded" href="#carouselExampleFade" role="button"
                                        data-bs-slide="next">
                                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                        <span class="visually-hidden">Next</span>
                                    </a>
                                </div>

                                {{-- Carousel Indicators --}}
                                <div class="carousel-indicators m-0 mt-2 d-lg-flex d-none position-static h-100">
                                    @if ($product->image)
                                        @php
                                            $imgPaths = explode('|', $product->image);
                                            $firstIndicator = true;
                                            $slideIndex = 0;
                                        @endphp
                                        @foreach ($imgPaths as $i)
                                            <button type="button" data-bs-target="#carouselExampleFade"
                                                data-bs-slide-to="{{ $slideIndex }}"
                                                aria-current="{{ $firstIndicator ? 'true' : 'false' }}"
                                                aria-label="Slide {{ $slideIndex + 1 }}"
                                                class="w-auto h-auto rounded bg-light {{ $firstIndicator ? 'active' : '' }}">
                                                <img src="{{ Storage::url($i) }}" class="d-block avatar-xl"
                                                    alt="Slide Thumbnail {{ $slideIndex + 1 }}">
                                            </button>
                                            @php
                                                $firstIndicator = false;
                                                $slideIndex++;
                                            @endphp
                                        @endforeach
                                    @else
                                        {{-- Fallback indicator if no images are available --}}
                                        <button type="button" data-bs-target="#carouselExampleFade" data-bs-slide-to="0"
                                            aria-current="true" aria-label="Slide 1"
                                            class="w-auto h-auto rounded bg-light active">
                                            <img src="{{ asset('path/to/your/default-thumbnail.png') }}"
                                                class="d-block avatar-xl" alt="Default Thumbnail">
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="badge bg-success text-light fs-14 py-1 px-2">{{ $product->status }}</h4>
                            <p class="mb-1">
                                <a href="#!" class="fs-24 text-dark fw-medium">{{ $product->name }}</a>
                            </p>

                            <h2 class="fw-medium my-3">{{ $product->sale_price }}Ks
                                @if($product->discount > 0)
                                <span
                                    class="fs-16 text-decoration-line-through">{{ $product->price }}Ks</span><small
                                    class="text-danger ms-2">({{ $product->discount }}%Off)</small>
                                @endif
                            </h2>

                            <ul class="d-flex flex-column gap-2 list-unstyled fs-14 text-muted mb-0">

                                <li><span class="fw-medium text-dark">Item Weight</span><span class="mx-2">:</span>{{ $product->weight }}
                                </li>
                    
                                <li><span class="fw-medium text-dark">Category</span><span
                                        class="mx-2">:</span>{{ $product->category->name }}</li>
                                         <li><span class="fw-medium text-dark">Brand</span><span
                                        class="mx-2">:</span>{{ $product->brand->name }}</li>
                                <li><span class="fw-medium text-dark">Gender</span><span
                                        class="mx-2">:</span>{{ $product->gender ?? 'N/A' }}</li>
                            </ul>
                            <br>
                            <h4 class="text-dark fw-medium">Description :</h4>
                            <p class="text-muted">{{ $product->description }}</p>
                            <h4 class="text-dark fw-medium mt-3">Available offers :</h4>
                            <div class="d-flex align-items-center mt-2">
                                <i class="bx bxs-bookmarks text-success me-3 fs-20 mt-1"></i>
                                <p class="mb-0"><span class="fw-medium text-dark">Bank Offer</span> 10% instant discount
                                    on Bank Debit Cards, up to $30 on orders of $50 and above</p>
                            </div>
                            <div class="d-flex align-items-center mt-2">
                                <i class="bx bxs-bookmarks text-success me-3 fs-20 mt-1"></i>
                                <p class="mb-0"><span class="fw-medium text-dark">Bank Offer</span> Grab our exclusive
                                    offer now and save 20% on your next purchase! Don't miss out, shop today!</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="card bg-light-subtle">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <div
                                            class="avatar bg-light d-flex align-items-center justify-content-center rounded">
                                            <iconify-icon icon="solar:kick-scooter-bold-duotone"
                                                class="fs-35 text-primary"></iconify-icon>
                                        </div>

                                        <div>
                                            <p class="text-dark fw-medium fs-16 mb-1">Free shipping for all orders over $200
                                            </p>
                                            <p class="mb-0">Only in this week</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <div
                                            class="avatar bg-light d-flex align-items-center justify-content-center rounded">
                                            <iconify-icon icon="solar:ticket-bold-duotone"
                                                class="fs-35 text-primary"></iconify-icon>
                                        </div>

                                        <div>
                                            <p class="text-dark fw-medium fs-16 mb-1">Special discounts for customers</p>
                                            <p class="mb-0">Coupons up to $ 100</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <div
                                            class="avatar bg-light d-flex align-items-center justify-content-center rounded">
                                            <iconify-icon icon="solar:gift-bold-duotone"
                                                class="fs-35 text-primary"></iconify-icon>
                                        </div>

                                        <div>
                                            <p class="text-dark fw-medium fs-16 mb-1">Free gift wrapping</p>
                                            <p class="mb-0">With 100 letters custom note</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <div
                                            class="avatar bg-light d-flex align-items-center justify-content-center rounded">
                                            <iconify-icon icon="solar:headphones-round-sound-bold-duotone"
                                                class="fs-35 text-primary"></iconify-icon>
                                        </div>

                                        <div>
                                            <p class="text-dark fw-medium fs-16 mb-1">Expert Customer Service</p>
                                            <p class="mb-0">8:00 - 20:00, 7 days/week</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


        @endsection
