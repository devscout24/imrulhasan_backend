@extends('backend.master')

@section('title', 'Edit Apartment')

@section('content')

<form action="{{ route('appartment.update', $apartment->id) }}" method="POST" enctype="multipart/form-data">
    @csrf


    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0 text-white">Edit Apartment</h5>
        </div>

        <div class="card-body">

            <div class="row">

                <!-- LEFT SIDE -->
                <div class="col-lg-8">

                    <h5 class="fw-bold mt-3">Apartment Details</h5>
                    <hr>

                    <div class="mb-3">
                        <label class="form-label">Apartment Name</label>
                        <input type="text" name="name" class="form-control" 
                               value="{{ old('name', $apartment->name) }}" 
                               placeholder="e.g., The Tribeca Grand Penthouse">
                        @error('name') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Short Description</label>
                        <textarea name="short_description" class="form-control" rows="2">{{ old('short_description', $apartment->short_description) }}</textarea>
                        @error('short_description') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Long Description</label>
                        <textarea name="description" class="form-control" rows="4">{{ old('description', $apartment->description) }}</textarea>
                        @error('description') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Price per Night</label>
                            <input type="number" step="0.01" name="price_per_night" class="form-control" 
                                   value="{{ old('price_per_night', $apartment->price_per_night) }}">
                            @error('price_per_night') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Max Guests</label>
                            <input type="number" name="max_guests" class="form-control" min="1" 
                                   value="{{ old('max_guests', $apartment->max_guests) }}">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Bedrooms</label>
                            <input type="number" name="bedrooms" class="form-control" min="1" 
                                   value="{{ old('bedrooms', $apartment->bedrooms) }}">
                            @error('bedrooms') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Bathrooms</label>
                            <input type="number" step="0.1" name="bathrooms" class="form-control" min="1" 
                                   value="{{ old('bathrooms', $apartment->bathrooms) }}">
                            @error('bathrooms') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Square Footage</label>
                            <input type="number" name="square_feet" class="form-control" min="1" 
                                   value="{{ old('square_feet', $apartment->square_feet) }}">
                            @error('square_feet') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="form-label">Minimum Stay (days)</label>
                            <input type="number" name="min_stay" class="form-control" min="1" 
                                   value="{{ old('min_stay', $apartment->min_stay) }}">
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-control">
                                <option value="active" {{ $apartment->status == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ $apartment->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                <option value="under_maintenance" {{ $apartment->status == 'under_maintenance' ? 'selected' : '' }}>Under Maintenance</option>
                            </select>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="form-label">Featured?</label>
                            <select name="is_featured" class="form-control">
                                <option value="no_featured" {{ $apartment->is_featured == 'no_featured' ? 'selected' : '' }}>No</option>
                                <option value="featured" {{ $apartment->is_featured == 'featured' ? 'selected' : '' }}>Yes</option>
                            </select>
                        </div>
                    </div>

                    <h5 class="fw-bold mt-4">Address & Location</h5>
                    <hr>

                    <div class="mb-3">
                        <div id="map" style="height: 300px; width: 100%;"></div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Latitude</label>
                            <input type="text" name="latitude" id="latitude" class="form-control" readonly 
                                   value="{{ old('latitude', $apartment->latitude) }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Longitude</label>
                            <input type="text" name="longitude" id="longitude" class="form-control" readonly 
                                   value="{{ old('longitude', $apartment->longitude) }}">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Full Address</label>
                        <input type="text" name="full_address" id="full_address" class="form-control" readonly 
                               value="{{ old('full_address', $apartment->full_address) }}">
                        @error('full_address') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>

                </div>

                <!-- RIGHT SIDE -->
                <div class="col-lg-4">

                    <h5 class="fw-bold mt-3">Apartment Images</h5>
                    <hr>

                    <input type="file" name="images[]" id="imageInput" class="form-control" multiple>

                    <h6 class="mt-3">Existing Images</h6>
                    <div id="existingPreviewContainer" class="mt-2 d-flex flex-wrap gap-2">
                        @foreach($apartment->galleries as $gallery)
                            <div class="image-preview-box" data-id="{{ $gallery->id }}">
                                <img src="{{ asset($gallery->image) }}" alt="Image">
                                <button type="button" class="remove-preview-btn" onclick="removeExistingImage({{ $gallery->id }})">&times;</button>
                            </div>
                        @endforeach
                    </div>

                    <h6 class="mt-3">New Images</h6>
                    <div id="newPreviewContainer" class="mt-2 d-flex flex-wrap gap-2"></div>

                    <input type="hidden" name="remove_images" id="removeImages">
                    @error('images') <div class="text-danger">{{ $message }}</div> @enderror

                    <h5 class="fw-bold mt-4">Select Amenities</h5>
                    <hr>

                    @foreach($categories as $category)
                        <div class="mb-3">
                            <label class="form-label fw-bold">{{ $category->name }}</label>

                            <div class="row">
                                @foreach($category->features as $feature)
                                    <div class="col-6 mb-2">
                                        <label class="d-flex align-items-center gap-2 border p-2 rounded">
                                            <input type="checkbox" name="amenities[]" value="{{ $feature->id }}" 
                                                {{ in_array($feature->id, $apartment->apartment_amenities->pluck('amenity_id')->toArray()) ? 'checked' : '' }}>
                                            @if($feature->icon)
                                                <img src="{{ asset($feature->icon) }}" width="24" height="24">
                                            @endif
                                            <span>{{ $feature->name }}</span>
                                        </label>
                                    </div>
                                @endforeach
                            </div>

                        </div>
                    @endforeach

                </div>

            </div>

        </div>
    </div>

    <div class="d-flex justify-content-end mt-3">
        <button type="submit" class="btn btn-success btn-lg">
            <i class="bi bi-check-circle"></i> Update Apartment
        </button>
    </div>

</form>

@endsection

@push('styles')
<style>
label.border {
    cursor: pointer;
    transition: 0.2s;
    background: #f9f9f9;
}
label.border:hover {
    background: #f0f0f0;
    border-color: #198754;
}

.image-preview-box {
    position: relative;
    width: 110px;
    height: 110px;
    border: 1px solid #ddd;
    border-radius: 8px;
    overflow: hidden;
    margin-bottom: 5px;
}

.image-preview-box img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.remove-preview-btn {
    position: absolute;
    top: 3px;
    right: 3px;
    background: red;
    color: white;
    border: none;
    border-radius: 50%;
    width: 22px;
    height: 22px;
    font-size: 14px;
    cursor: pointer;
}
</style>
@endpush

@push('scripts')


<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet"/>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script>
let selectedFiles = [];
let removedExistingImages = [];

document.getElementById('imageInput').addEventListener('change', function(e) {
    const files = Array.from(e.target.files);

    files.forEach((file) => {
        selectedFiles.push(file);
        previewNewImage(file, selectedFiles.length - 1);
    });

    updateNewFileInput();
});

// Preview new images
function previewNewImage(file, index) {
    let reader = new FileReader();
    reader.onload = function(e) {
        const box = document.createElement("div");
        box.classList.add("image-preview-box");

        box.innerHTML = `
            <img src="${e.target.result}">
            <button class="remove-preview-btn" onclick="removeNewImage(${index})">&times;</button>
        `;

        document.getElementById("newPreviewContainer").appendChild(box);
    };
    reader.readAsDataURL(file);
}

function removeNewImage(index) {
    selectedFiles.splice(index, 1);
    refreshNewPreview();
    updateNewFileInput();
}

function refreshNewPreview() {
    const container = document.getElementById("newPreviewContainer");
    container.innerHTML = "";
    selectedFiles.forEach((file, idx) => previewNewImage(file, idx));
}

function updateNewFileInput() {
    const dt = new DataTransfer();
    selectedFiles.forEach(file => dt.items.add(file));
    document.getElementById('imageInput').files = dt.files;
}

// Remove existing images
function removeExistingImage(id) {
    removedExistingImages.push(id);
    document.getElementById('removeImages').value = removedExistingImages.join(',');
    const box = document.querySelector(`#existingPreviewContainer .image-preview-box[data-id='${id}']`);
    if (box) box.remove();


}



$(document).on('click', '.remove-preview-btn', function() {
    var box = $(this).closest('.image-preview-box');
    var id = box.data('id');

    if (!id) return; 

    

        
        $('#removeImages').val(function(i, val) {
            return val ? val + ',' + id : id;
        });

        
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.ajax({
            type: 'POST',
            url: '{{ url("admin/apartment/image/delete") }}/' + id,
            data: { id: id },
            success: function(response) {
                      
                        toastr.success(response.message || 'Apartment deleted successfully.');
                    },
            error: function() {
                toastr.error('Something went wrong. Please try again.');
            }
        });
    
});



</script>









{{-- GOOGLE MAP SCRIPT --}}
<script>
let map;
let marker;
let geocoder;

function initMap() {
    const defaultLocation = { 
        lat: parseFloat("{{ old('latitude', $apartment->latitude) }}") || 23.8103, 
        lng: parseFloat("{{ old('longitude', $apartment->longitude) }}") || 90.4125 
    };
    map = new google.maps.Map(document.getElementById("map"), {
        center: defaultLocation,
        zoom: 13,
    });

    marker = new google.maps.Marker({
        position: defaultLocation,
        map: map,
        draggable: true
    });

    geocoder = new google.maps.Geocoder();

    google.maps.event.addListener(marker, 'dragend', function() {
        let position = marker.getPosition();
        fillLocationFields(position);
    });

    google.maps.event.addListener(map, 'click', function(event) {
        let clickedLocation = event.latLng;
        marker.setPosition(clickedLocation);
        fillLocationFields(clickedLocation);
    });
}

function fillLocationFields(pos) {
    document.getElementById('latitude').value = pos.lat();
    document.getElementById('longitude').value = pos.lng();

    geocoder.geocode({ latLng: pos }, function(responses) {
        if (responses && responses.length > 0) {
            document.getElementById('full_address').value = responses[0].formatted_address;
        }
    });
}

window.initMap = initMap;
</script>

<script async defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBpA-lvejMtaHZJE7zsDNX0MElW9W3CTN0&libraries=places&callback=initMap"></script>
@endpush
