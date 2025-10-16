@extends('layouts.backend')
@section('content')
    <div class="page-content">

        <!-- Start Container Fluid -->
        <div class="container-xxl">

            <div class="row">
                <div class="col-xl-12 col-lg-12 ">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Edit Product Photo</h4>
                        </div>

                        <div class="card-body">
                            <!-- File Upload -->
                            <form action="{{ route('product.update', $product->id) }}" method="post"
                                enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                {{-- Existing Images Display --}}
                                @if ($product->image)
                                    <div class="mb-3">
                                        <label class="form-label">Current Product Images:</label>
                                        <div id="existing_images_display" class="d-flex flex-wrap gap-2 mb-3">
                                            @php
                                                $existingImagePaths = explode('|', $product->image);
                                            @endphp
                                            @foreach ($existingImagePaths as $imagePath)
                                                @if ($imagePath)
                                                    {{-- Ensure path is not empty --}}
                                                    <div class="position-relative border rounded p-1 d-inline-block">
                                                        <img src="{{ Storage::url($imagePath) }}" alt="Product Image"
                                                            class="img-fluid rounded object-fit-cover"
                                                            style="width: 100px; height: 100px;">
                                                        {{-- You could add a delete button here for existing images if needed --}}
                                                    </div>
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                                <div class="mb-3">
                                    <label for="product_images" class="form-label">Product Images (Select Multiple)</label>
                                    <input type="file" class="form-control" id="product_images" name="product_images[]"
                                        multiple accept="image/*">
                                </div>

                                {{-- Container for image previews --}}
                                <div id="image_previews_container" class="mt-3 d-flex flex-wrap gap-2">
                                    {{-- Image previews will be injected here by JavaScript --}}
                                </div>
                                <hr>
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title">Product Information</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">

                                            <div class="col-lg-6">

                                                <div class="mb-3">
                                                    <label for="product-name" class="form-label">Product Name</label>
                                                    <input type="text" id="product-name" class="form-control"
                                                        placeholder="Items Name" name="name"
                                                        value="{{ $product->name }}">
                                                </div>

                                            </div>
                                            <div class="col-lg-6">

                                                <label for="product-categories" class="form-label">Product
                                                    Categories</label>
                                                {{-- <select class="js-example-basic-single " style="width:75%" name="category_id"> --}}


                                                <select class="form-control" id="product-categories" data-choices
                                                    data-choices-groups data-placeholder="Select Categories" name="cat_id">
                                                    {{-- <option value="">Choose a categories</option> --}}
                                                    @foreach ($categories as $c)
                                                        <option value="{{ $c->id }}" <?php if ($c->id == $product->category_id) {
                                                            echo 'selected';
                                                        } ?>>
                                                            {{ $c->name }}</option>
                                                    @endforeach

                                                </select>

                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-4">

                                                <div class="mb-3">
                                                    <label for="product-categories" class="form-label">Brand</label>
                                                    <select class="form-control" id="product-categories" data-choices
                                                        data-choices-groups data-placeholder="Select Categories"
                                                        name="brand_id">
                                                        {{-- <option value="">Choose a categories</option> --}}
                                                        @foreach ($brands as $b)
                                                            <option value="{{ $b->id }}" <?php if ($b->id == $product->brand_id) {
                                                                echo 'selected';
                                                            } ?>>
                                                                {{ $b->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                            </div>
                                            <div class="col-lg-4">

                                                <div class="mb-3">
                                                    <label for="product-weight" class="form-label">Weight</label>
                                                    <input type="text" id="product-weight" class="form-control"
                                                        placeholder="In gm & kg" name="weight"
                                                        value="{{ $product->weight }}">
                                                </div>

                                            </div>
                                            <div class="col-lg-4">

                                                <label for="gender" class="form-label">Gender</label>
                                                <select class="form-control" name="gender" id="gender" data-choices
                                                    data-choices-groups data-placeholder="Select Gender">
                                                    <option value="">Select Gender</option>
                                                    <option value="Men" <?php if ('Men' == $product->gender) {
                                                        echo 'selected';
                                                    } ?>>Men</option>
                                                    <option value="Women" <?php if ('Women' == $product->gender) {
                                                        echo 'selected';
                                                    } ?>>Women</option>
                                                    <option value="Both" <?php if ('Both' == $product->gender) {
                                                        echo 'selected';
                                                    } ?>>Both</option>

                                                </select>

                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="mb-3">
                                                    <label for="description" class="form-label">Description</label>
                                                    <textarea class="form-control bg-light-subtle" name="description" id="description" rows="7"
                                                        placeholder="Short description about the product">{{ $product->description }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                         <div class="row">
                                              <div class="col-lg-4">
                                                 
                                                       <div class="mb-3">
                                                            <label for="product-weight" class="form-label">Status</label>
                                                            <input type="text" id="product-weight" class="form-control" placeholder="New or Org" name="status">
                                                       </div>
                                                  
                                             </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title">Pricing Details</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-lg-4">

                                                <label for="product-price" class="form-label">Price</label>
                                                <div class="input-group mb-3">
                                                    <span class="input-group-text fs-20"><i
                                                            class='bx bx-dollar'></i></span>
                                                    <input type="number" id="product-price" class="form-control"
                                                        placeholder="000" name="price" value="{{ $product->price }}">
                                                </div>

                                            </div>
                                            <div class="col-lg-4">

                                                <label for="product-discount" class="form-label">Discount</label>
                                                <div class="input-group mb-3">
                                                    <span class="input-group-text fs-20"><i
                                                            class='bx bxs-discount'></i></span>
                                                    <input type="number" id="product-discount" class="form-control"
                                                        placeholder="000" name="discount"
                                                        value="{{ $product->discount }}">
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="p-3 bg-light mb-3 rounded">
                                    <div class="row justify-content-end g-2">
                                        <div class="col-lg-2">
                                            <button type="submit" class="btn btn-outline-secondary w-100">Update
                                                Product</button>
                                        </div>
                                        <div class="col-lg-2">
                                            <a href="{{ url()->previous() }}" class="btn btn-primary w-100">Cancel</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>


                </div>
            </div>
        </div>
    @endsection

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const imageInput = document.getElementById('product_images');
                const imagePreviewsContainer = document.getElementById('image_previews_container');

                imageInput.addEventListener('change', function(event) {
                    // Clear previous previews
                    imagePreviewsContainer.innerHTML = '';

                    const files = event.target.files;

                    if (files) {
                        for (let i = 0; i < files.length; i++) {
                            const file = files[i];

                            // Ensure it's an image file
                            if (file.type.startsWith('image/')) {
                                const reader = new FileReader();

                                reader.onload = function(e) {
                                    const imgContainer = document.createElement('div');
                                    imgContainer.classList.add('position-relative', 'border', 'rounded',
                                        'p-1', 'd-inline-block');
                                    imgContainer.style.width = '100px'; // Adjust size as needed
                                    imgContainer.style.height = '100px'; // Adjust size as needed
                                    imgContainer.style.overflow = 'hidden';

                                    const img = document.createElement('img');
                                    img.src = e.target.result;
                                    img.alt = file.name;
                                    img.classList.add('img-fluid', 'rounded', 'h-100', 'w-100',
                                        'object-fit-cover'); // Bootstrap classes

                                    imgContainer.appendChild(img);
                                    imagePreviewsContainer.appendChild(imgContainer);
                                };

                                reader.readAsDataURL(file); // Read the file as a Data URL
                            }
                        }
                    }
                });
            });
        </script>
    @endpush
