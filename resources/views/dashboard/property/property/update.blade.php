@extends('dashboard.layouts.app')

@section('title', 'Dashboard - Update Property')

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Update Property</h3>
                <p class="text-subtitle text-muted">You can update the property details here.</p>
            </div>
            <x-breadcrumb pagetitle="Update Property" />
        </div>
    </div>

    <section class="section">
        <div class="col-12">
            <div class="card">

                @if(session('success'))
                <div class="alert alert-success text-center">
                    {{ session('success') }}
                </div>
                @endif

                <a href="{{ route('properties.index') }}" class="btn btn-primary">
                <i class="fa fa-plus"></i> All Properties
                </a>
                <div class="card-header">
                    <h4 class="card-title">Update Property: {{ $property->title }}</h4>
                </div>
                <div class="card-content">
                    <div class="card-body">
                    {{-- Existing Images Section with Delete Buttons --}}
                    @if ($property->images->count())
                        <div class="col-12 mb-4">
                            <h5>Current Images</h5>
                            <div class="row">
                                @foreach ($property->images as $image)
                                    <div class="col-md-3 col-sm-6 mb-3">
                                        <div class="position-relative">
                                            
                                            <img src="{{ file_exists(public_path('storage/'.$image->image_path)) ? asset('storage/'.$image->image_path) : asset($image->image_path) }}" alt="Property Image" class="img-fluid rounded" style="object-fit: cover; height: 150px; width: 100%;">
                                            <form action="{{ route('properties_images.destroy', $image->id) }}" method="POST" class="position-absolute top-0 end-0 mt-2 me-2" style="display:inline-block;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this image?');">
                                                    <i class="bi bi-x"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                        <form class="form form-vertical" enctype="multipart/form-data" action="{{ route('properties.update', $property->id) }}" method="post">
                            @csrf
                            @method('PUT')

                            <div class="form-body">
                                <div class="row">

                                    {{-- Upload New Images --}}
                                    <div class="form-group has-icon-left">
                                        <label for="images" class="form-label">Upload New Images (Optional)</label>
                                        <div class="position-relative">
                                            <input type="file" name="images[]" class="form-control @error('images.*') is-invalid @enderror @error('images') is-invalid @enderror" id="images" multiple accept="image/*">
                                            <div class="form-control-icon">
                                                <i class="bi bi-images"></i>
                                            </div>
                                            @error('images')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            @error('images.*')
                                                @foreach($errors->get('images.*') as $message)
                                                    <div class="invalid-feedback d-block">{{ $message[0] }}</div>
                                                @endforeach
                                            @enderror
                                            <small class="form-text text-muted">You can add new images here. Existing images will remain unless you delete them individually.</small>
                                        </div>
                                    </div>

                                    {{-- Property Category (Dropdown) --}}
                                    <div class="col-12">
                                        <div class="form-group has-icon-left">
                                            <label for="property_category_id" class="form-label">Category</label>
                                            <div class="position-relative">
                                                <select name="property_category_id" id="property_category_id" class="form-control @error('property_category_id') is-invalid @enderror">
                                                    <option value="">Select Category</option>
                                                    @foreach($categories as $category)
                                                        <option value="{{ $category->id }}" {{ old('property_category_id', $property->property_category_id) == $category->id ? 'selected' : '' }}>
                                                            {{ $category->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <div class="form-control-icon">
                                                    <i class="bi bi-tag"></i>
                                                </div>
                                                @error('property_category_id')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Sub-Category --}}
                                    <div class="col-12">
                                        <div class="form-group has-icon-left">
                                            <label for="sub_category" class="form-label">Sub-Category</label>
                                            <div class="position-relative">
                                                <input type="text" name="sub_category" class="form-control @error('sub_category') is-invalid @enderror" placeholder="e.g., Modern Condo, Family Home" id="sub_category" value="{{ old('sub_category', $property->sub_category) }}">
                                                <div class="form-control-icon">
                                                    <i class="bi bi-tag"></i>
                                                </div>
                                                @error('sub_category')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Price --}}
                                    <div class="col-12">
                                        <div class="form-group has-icon-left">
                                            <label for="price" class="form-label">Price</label>
                                            <div class="position-relative">
                                                <input type="number" name="price" class="form-control @error('price') is-invalid @enderror" placeholder="e.g., 1460000.00" id="price" step="0.01" value="{{ old('price', $property->price) }}">
                                                <div class="form-control-icon">
                                                    <i class="bi bi-currency-dollar"></i>
                                                </div>
                                                @error('price')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Title --}}
                                    <div class="col-12">
                                        <div class="form-group has-icon-left">
                                            <label for="title" class="form-label">Title</label>
                                            <div class="position-relative">
                                                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" placeholder="e.g., Luxury Downtown Condo with City Views" id="title" value="{{ old('title', $property->title) }}">
                                                <div class="form-control-icon">
                                                    <i class="bi bi-card-heading"></i>
                                                </div>
                                                @error('title')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Address --}}
                                    <div class="col-12">
                                        <div class="form-group has-icon-left">
                                            <label for="address" class="form-label">Address</label>
                                            <div class="position-relative">
                                                <input type="text" name="address" class="form-control @error('address') is-invalid @enderror" placeholder="e.g., 24 New Street, Miami, FL 33130" id="address" value="{{ old('address', $property->address) }}">
                                                <div class="form-control-icon">
                                                    <i class="bi bi-geo-alt"></i>
                                                </div>
                                                @error('address')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Description --}}
                                    <div class="col-12">
                                        <div class="form-group has-icon-left">
                                            <label for="description" class="form-label">Description</label>
                                            <div class="position-relative">
                                                <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="5" placeholder="Enter detailed description here..." id="description">{{ old('description', $property->description) }}</textarea>
                                                <div class="form-control-icon">
                                                    <i class="bi bi-blockquote-left"></i>
                                                </div>
                                                @error('description')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Area --}}
                                    <div class="col-12">
                                        <div class="form-group has-icon-left">
                                            <label for="area" class="form-label">Area (sq.m)</label>
                                            <div class="position-relative">
                                                <input type="number" name="area" class="form-control @error('area') is-invalid @enderror" placeholder="e.g., 1250.00" id="area" value="{{ old('area', $property->area) }}">
                                                <div class="form-control-icon">
                                                    <i class="bi bi-rulers"></i>
                                                </div>
                                                @error('area')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Payment Status (Dropdown) --}}
                                    <div class="col-12">
                                        <div class="form-group has-icon-left">
                                            <label for="payment" class="form-label">Payment Status</label>
                                            <div class="position-relative">
                                                <select name="payment" id="payment" class="form-control @error('payment') is-invalid @enderror">
                                                    <option value="">Select Payment Status</option>
                                                    <option value="For Sale" {{ old('payment', $property->payment) == 'For Sale' ? 'selected' : '' }}>For Sale</option>
                                                    <option value="For Rent" {{ old('payment', $property->payment) == 'For Rent' ? 'selected' : '' }}>For Rent</option>
                                                </select>
                                                <div class="form-control-icon">
                                                    <i class="bi bi-wallet-fill"></i>
                                                </div>
                                                @error('payment')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Contact Status (Dropdown) --}}
                                    <div class="col-12">
                                        <div class="form-group has-icon-left">
                                            <label for="contact_status" class="form-label">Contact Status</label>
                                            <div class="position-relative">
                                                <select name="contact_status" id="contact_status" class="form-control @error('contact_status') is-invalid @enderror">
                                                    <option value="">Select Contact Status</option>
                                                    <option value="Available" {{ old('contact_status', $property->contact_status) == 'Available' ? 'selected' : '' }}>Available</option>
                                                    <option value="Under Review" {{ old('contact_status', $property->contact_status) == 'Under Review' ? 'selected' : '' }}>Under Review</option>
                                                </select>
                                                <div class="form-control-icon">
                                                    <i class="bi bi-person-lines-fill"></i>
                                                </div>
                                                @error('contact_status')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Safety (Dropdown/Text) --}}
                                    <div class="col-12">
                                        <div class="form-group has-icon-left">
                                            <label for="safety" class="form-label">Safety Features</label>
                                            <div class="position-relative">
                                                <select name="safety" id="safety" class="form-control @error('safety') is-invalid @enderror">
                                                    <option value="">Select Safety Features</option>
                                                    <option value="24/7 security" {{ old('safety', $property->safety) == '24/7 security' ? 'selected' : '' }}>24/7 security</option>
                                                    <option value="Gated community" {{ old('safety', $property->safety) == 'Gated community' ? 'selected' : '' }}>Gated community</option>
                                                    <option value="CCTV" {{ old('safety', $property->safety) == 'CCTV' ? 'selected' : '' }}>CCTV</option>
                                                </select>
                                                <div class="form-control-icon">
                                                    <i class="bi bi-shield-check"></i>
                                                </div>
                                                @error('safety')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Bedrooms --}}
                                    <div class="col-12">
                                        <div class="form-group has-icon-left">
                                            <label for="bedrooms" class="form-label">Bedrooms</label>
                                            <div class="position-relative">
                                                <input type="number" name="bedrooms" class="form-control @error('bedrooms') is-invalid @enderror" placeholder="e.g., 2" id="bedrooms" value="{{ old('bedrooms', $property->bedrooms) }}">
                                                <div class="form-control-icon">
                                                    <i class="bi bi-house"></i>
                                                </div>
                                                @error('bedrooms')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Bathrooms --}}
                                    <div class="col-12">
                                        <div class="form-group has-icon-left">
                                            <label for="bathrooms" class="form-label">Bathrooms</label>
                                            <div class="position-relative">
                                                <input type="number" name="bathrooms" class="form-control @error('bathrooms') is-invalid @enderror" placeholder="e.g., 3" id="bathrooms" value="{{ old('bathrooms', $property->bathrooms) }}">
                                                <div class="form-control-icon">
                                                    <i class="bi bi-toilet"></i>
                                                </div>
                                                @error('bathrooms')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Floor --}}
                                    <div class="col-12">
                                        <div class="form-group has-icon-left">
                                            <label for="floor" class="form-label">Floor</label>
                                            <div class="position-relative">
                                                <input type="number" name="floor" class="form-control @error('floor') is-invalid @enderror" placeholder="e.g., 18" id="floor" value="{{ old('floor', $property->floor) }}">
                                                <div class="form-control-icon">
                                                    <i class="bi bi-building"></i>
                                                </div>
                                                @error('floor')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Parking --}}
                                    <div class="col-12">
                                        <div class="form-group has-icon-left">
                                            <label for="parking" class="form-label">Parking Spaces</label>
                                            <div class="position-relative">
                                                <input type="number" name="parking" class="form-control @error('parking') is-invalid @enderror" placeholder="e.g., 2" id="parking" value="{{ old('parking', $property->parking) }}">
                                                <div class="form-control-icon">
                                                    <i class="bi bi-car-front"></i>
                                                </div>
                                                @error('parking')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Submit Button --}}
                                    <div class="col-12 d-flex justify-content-end">
                                        <button type="submit" class="btn btn-primary me-1 mb-1">Update Property</button>
                                        <a href="{{ route('properties.index') }}" class="btn btn-light-secondary me-1 mb-1">Cancel</a>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection