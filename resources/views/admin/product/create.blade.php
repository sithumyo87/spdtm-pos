@extends('layouts.backend')
@section('content')
<div class="page-content">

               <!-- Start Container Fluid -->
               <div class="container-xxl">

                    <div class="row">
                         <div class="col-xl-12 col-lg-12 ">
                              <div class="card">
                                   <div class="card-header">
                                        <h4 class="card-title">Add Product Photo</h4>
                                   </div>
                                   {{-- <form action="https://www.google.com"> --}}
                                   <div class="card-body">
                                        <!-- File Upload -->
                                        <form action="{{ route('product.store') }}" method="post" enctype="multipart/form-data">
                                            @csrf
                                             {{-- <div class="fallback">
                                                  <input name="file" type="file" multiple />
                                             </div>
                                             <div class="dz-message needsclick">
                                                  <i class="bx bx-cloud-upload fs-48 text-primary"></i>
                                                  <h3 class="mt-4">Drop your images here, or <span class="text-primary">click to browse</span></h3>
                                                  <span class="text-muted fs-13">
                                                       1600 x 1200 (4:3) recommended. PNG, JPG and GIF files are allowed
                                                  </span>
                                             </div> --}}
                                             <div class="mb-3">
                                <label for="product_images" class="form-label">Product Images (Select Multiple)</label>
                                <input type="file" class="form-control" id="product_images" name="product_images[]" multiple accept="image/*">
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
                                                            <input type="text" id="product-name" class="form-control" placeholder="Items Name" name="name">
                                                       </div>
                                                
                                             </div>
                                             <div class="col-lg-6">
                                                 
                                                       <label for="product-categories" class="form-label">Product Categories</label>
                                                       {{-- <select class="js-example-basic-single " style="width:75%" name="category_id"> --}}
                        
               
                                                       <select class="form-control" id="product-categories" data-choices data-choices-groups data-placeholder="Select Categories" name="cat_id">
                                                            {{-- <option value="">Choose a categories</option> --}}
                                                            @foreach($categories as $c)
                                                            <option value="{{$c->id}}">{{$c->name}}</option>
                                                            @endforeach
                                                       </select>
                                                 
                                             </div>
                                        </div>
                                        <div class="row">
                                             <div class="col-lg-4">
                                                 
                                                       <div class="mb-3">
                                                            <label for="product-categories" class="form-label">Brand</label>
                                                            <select class="form-control" id="product-categories" data-choices data-choices-groups data-placeholder="Select Categories" name="brand_id">
                                                            {{-- <option value="">Choose a categories</option> --}}
                                                            @foreach($brands as $b)
                                                            <option value="{{$b->id}}">{{$b->name}}</option>
                                                            @endforeach
                                                       </select>
                                                       </div>
                                                 
                                             </div>
                                             <div class="col-lg-4">
                                                 
                                                       <div class="mb-3">
                                                            <label for="product-weight" class="form-label">Weight</label>
                                                            <input type="text" id="product-weight" class="form-control" placeholder="In gm & kg" name="weight">
                                                       </div>
                                                  
                                             </div>
                                             <div class="col-lg-4">
                                               
                                                       <label for="gender" class="form-label">Gender</label>
                                                       <select class="form-control" name="gender" id="gender" data-choices data-choices-groups data-placeholder="Select Gender">
                                                            <option value="">Select Gender</option>
                                                            <option value="Men">Men</option>
                                                            <option value="Women">Women</option>
                                                            {{-- <option value="Other">Other</option> --}}
                                                       </select>
                                                 
                                             </div>
                                        </div>
                                        <div class="row">
                                             <div class="col-lg-12">
                                                  <div class="mb-3">
                                                       <label for="description" class="form-label">Description</label>
                                                       <textarea class="form-control bg-light-subtle" name="description" id="description" rows="7" placeholder="Short description about the product"></textarea>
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
                                                            <span class="input-group-text fs-20"><i class='bx bx-dollar'></i></span>
                                                            <input type="number" id="product-price" class="form-control" placeholder="000" name="price">
                                                       </div>
                                                  
                                             </div>
                                             <div class="col-lg-4">
                                                
                                                       <label for="product-discount" class="form-label">Discount</label>
                                                       <div class="input-group mb-3">
                                                            <span class="input-group-text fs-20"><i class='bx bxs-discount'></i></span>
                                                            <input type="number" id="product-discount" class="form-control" placeholder="000"  name="discount">
                                                       </div>
                                             
                                             </div>
                                        </div>
                                   </div>
                              </div>
                              <div class="p-3 bg-light mb-3 rounded">
                                   <div class="row justify-content-end g-2">
                                        <div class="col-lg-2">
                                             <button type="submit" class="btn btn-outline-secondary w-100">Create Product</button>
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
    document.addEventListener('DOMContentLoaded', function () {
        const imageInput = document.getElementById('product_images');
        const imagePreviewsContainer = document.getElementById('image_previews_container');

        imageInput.addEventListener('change', function (event) {
            // Clear previous previews
            imagePreviewsContainer.innerHTML = '';

            const files = event.target.files;

            if (files) {
                for (let i = 0; i < files.length; i++) {
                    const file = files[i];

                    // Ensure it's an image file
                    if (file.type.startsWith('image/')) {
                        const reader = new FileReader();

                        reader.onload = function (e) {
                            const imgContainer = document.createElement('div');
                            imgContainer.classList.add('position-relative', 'border', 'rounded', 'p-1', 'd-inline-block');
                            imgContainer.style.width = '100px'; // Adjust size as needed
                            imgContainer.style.height = '100px'; // Adjust size as needed
                            imgContainer.style.overflow = 'hidden';

                            const img = document.createElement('img');
                            img.src = e.target.result;
                            img.alt = file.name;
                            img.classList.add('img-fluid', 'rounded', 'h-100', 'w-100', 'object-fit-cover'); // Bootstrap classes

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