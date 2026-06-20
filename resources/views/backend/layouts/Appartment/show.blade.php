@extends('backend.master')

@section('title', 'PropertyParams | ' . $apartment->name)

@push('styles')
<!-- Animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
<style>
    :root {
        --primary: #4361ee;
        --secondary: #3f37c9;
        --accent: #4cc9f0;
        --light: #f8f9fa;
        --dark: #212529;
        --success: #4ade80;
    }

    .hero-gallery {
        height: 420px;
        position: relative;
        overflow: hidden;
        border-radius: 16px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        background: #f8fafc;
    }

    .hero-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s ease;
    }

    .hero-gallery:hover .hero-image {
        transform: scale(1.04);
    }

    .gallery-thumbnails {
        display: flex;
        gap: 10px;
        margin-top: 16px;
        overflow-x: auto;
        padding: 4px 2px;
    }

    .thumb {
        width: 84px;
        height: 64px;
        border-radius: 10px;
        overflow: hidden;
        flex-shrink: 0;
        cursor: pointer;
        border: 3px solid transparent;
        transition: all 0.3s ease;
        box-shadow: 0 2px 6px rgba(0,0,0,0.05);
    }

    .thumb.active, .thumb:hover {
        border-color: var(--primary);
        transform: scale(1.06) translateY(-2px);
        box-shadow: 0 4px 10px rgba(67, 97, 238, 0.2);
    }

    .thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .feature-card {
        background: white;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.04);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        height: 100%;
        border: 1px solid #ebedf2;
    }

    .feature-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
    }

    .price-tag {
        font-size: 2rem;
        font-weight: 800;
        color: var(--primary);
    }

    .status-badge {
        padding: 6px 18px;
        border-radius: 50px;
        font-size: 0.875rem;
        font-weight: 600;
    }
    .badge-active { background: #dcfce7; color: #166534; }
    .badge-inactive { background: #fee2e2; color: #b91c1c; }
    .badge-maintenance { background: #fef3c7; color: #92400e; }

    .amenity-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #f1f5f9;
        padding: 6px 14px;
        border-radius: 30px;
        font-size: 0.875rem;
        margin: 4px 4px 4px 0;
        transition: all 0.25s ease;
    }

    .amenity-badge:hover {
        background: #e2e8f0;
        transform: translateY(-2px);
    }

    .amenity-category {
        margin-top: 1.5rem;
    }

    .amenity-category-title {
        font-weight: 600;
        color: #374151;
        margin: 1rem 0 0.5rem;
        padding-bottom: 0.25rem;
        border-bottom: 1px solid #e2e8f0;
    }

    .action-bar {
        position: sticky;
        top: 72px;
        z-index: 10;
        background: white;
        padding: 14px 0;
        margin-bottom: 24px;
        border-bottom: 1px solid #ebedf2;
    }

    .map-container {
        height: 260px;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        border: 1px solid #ebedf2;
    }

    @media (max-width: 991px) {
        .hero-gallery { height: 300px; }
        .action-bar { position: static; }
    }
</style>
@endpush

@section('content')
<div class="container-fluid px-4 py-3">
    <!-- Action Bar (Admin Controls) -->
    <div class="action-bar d-flex justify-content-between align-items-center animate__animated animate__fadeInDown p-3">
        <div>
            <h3 class="fw-bold text-dark mb-1">
                <i class="bi bi-house-door-fill me-2 text-primary"></i> {{ $apartment->name }}
            </h3>
            <div class="text-muted small">
                ID: #{{ $apartment->id }} • Created: {{ $apartment->created_at->format('M d, Y') }}
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('appartment.edit', $apartment->id) }}" class="btn btn-primary px-4">
                <i class="bi bi-pencil me-1"></i> Edit
            </a>
           
        </div>
    </div>

    <!-- Hero + Gallery -->
    <div class="row g-4 mb-5 animate__animated animate__fadeIn">
        <div class="col-lg-8">
            <div class="hero-gallery mb-3">
                <img src="{{ $apartment->galleries->first() ? asset($apartment->galleries->first()->image) : 'https://via.placeholder.com/1200x420/f1f5f9/94a3b8?text=No+Image' }}"
                     alt="{{ $apartment->name }}" class="hero-image" id="mainImage">
            </div>
            <div class="gallery-thumbnails">
                @foreach($apartment->galleries as $index => $gallery)
                    <div class="thumb {{ $index == 0 ? 'active' : '' }}" data-index="{{ $index }}">
                        <img src="{{ asset($gallery->image) }}" alt="Gallery {{ $index + 1 }}">
                    </div>
                @endforeach
                @if($apartment->galleries->isEmpty())
                    <div class="thumb active">
                        <img src="https://via.placeholder.com/84x64/e2e8f0/94a3b8?text=NA" alt="No image">
                    </div>
                @endif
            </div>
        </div>

        <!-- Info Card (Sticky on Desktop) -->
        <div class="col-lg-4">
            <div class="position-sticky" style="top: 120px;">
                <div class="feature-card">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h4 class="fw-bold mb-1">{{ $apartment->name }}</h4>
                            <p class="text-muted small mb-0">
                                <i class="bi bi-geo-alt me-1"></i> {{ Str::limit($apartment->full_address, 50) }}
                            </p>
                        </div>
                        @if($apartment->is_featured == 'featured')
                            <span class="badge bg-warning text-dark fw-bold px-3 py-2">⭐ Featured</span>
                        @endif
                    </div>

                    <hr class="my-3">

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="fw-bold text-dark">Status</span>
                        <span class="status-badge 
                            @if($apartment->status === 'active') badge-active
                            @elseif($apartment->status === 'inactive') badge-inactive
                            @else badge-maintenance @endif">
                            {{ ucfirst(str_replace('_', ' ', $apartment->status)) }}
                        </span>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="fw-bold text-dark">Price/Night</span>
                        <span class="price-tag">${{ number_format($apartment->price_per_night, 2) }}</span>
                    </div>

                    <div class="bg-light p-3 rounded mb-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span>🛏️ {{ $apartment->bedrooms }} Bedroom{{ $apartment->bedrooms != 1 ? 's' : '' }}</span>
                            <span>🚿 {{ $apartment->bathrooms }} Bath{{ $apartment->bathrooms != 1 ? 's' : '' }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>👥 {{ $apartment->max_guests }} Guest{{ $apartment->max_guests != 1 ? 's' : '' }}</span>
                            <span>📏 {{ $apartment->square_feet }} sq.ft</span>
                        </div>
                    </div>

                    <div class="small text-muted">
                        <i class="bi bi-calendar me-1"></i> Min. Stay: {{ $apartment->min_stay }} day{{ $apartment->min_stay != 1 ? 's' : '' }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Description & Amenities (Combined) -->
    <div class="row g-4 mb-5 animate__animated animate__fadeInUp">
        <div class="col-lg-8">
            <div class="feature-card">
                <h4 class="fw-bold mb-3">🏡 About This Apartment</h4>
                <p class="text-muted fst-italic mb-3">{{ $apartment->short_description ?: '—' }}</p>
                <div class="small mb-4" style="white-space: pre-line;">
                    <label for=""><h4>Description</h4></label>
                    {{ $apartment->description ?: 'No detailed description provided.' }}
                </div>

                <!-- AMENITIES SECTION MOVED HERE -->
                <div class="mt-4 pt-3 border-top">
                    <h4 class="fw-bold mb-3">
                        <i class="bi bi-check2-square text-primary me-2"></i> Amenities
                    </h4>
                    
                    @php
                        // Group amenities by category safely
                        $groupedAmenities = [];
                        foreach($categories as $category) {
                            $amenitiesInCat = $apartment->apartment_amenities->filter(
                                fn($aa) => $aa->amenity->category_id == $category->id
                            );
                            if($amenitiesInCat->count() > 0) {
                                $groupedAmenities[$category->name] = [
                                    'icon' => $category->icon,
                                    'amenities' => $amenitiesInCat
                                ];
                            }
                        }
                    @endphp

                    @if(!empty($groupedAmenities))
                        @foreach($groupedAmenities as $categoryName => $data)
                            <div class="amenity-category">
                                <h6 class="amenity-category-title">
                                    @if($data['icon'])
                                        <img src="{{ asset($data['icon']) }}" width="20" height="20" class="rounded me-1" alt="">
                                    @endif
                                    {{ $categoryName }}
                                </h6>
                                <div class="d-flex flex-wrap">
                                    @foreach($data['amenities'] as $aa)
                                        <span class="amenity-badge">
                                            @if($aa->amenity->icon)
                                                <img src="{{ asset($aa->amenity->icon) }}" width="16" height="16" class="rounded" alt="">
                                            @endif
                                            {{ $aa->amenity->name }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    @else
                        <p class="text-muted"><em>No amenities assigned.</em></p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Map Only (Right Column) -->
        <div class="col-lg-4">
            <div class="feature-card">
                <h5 class="fw-bold mb-3">📍 Location</h5>
                <div class="map-container mb-3" id="map"></div>
                <p class="small mb-1">
                    <i class="bi bi-geo-alt-fill text-primary me-1"></i>
                    <strong>Address:</strong><br>
                    <span>{{ $apartment->full_address ?: '—' }}</span>
                </p>
                <p class="small text-muted mb-0">
                    <strong>Coordinates:</strong> {{ $apartment->latitude }}, {{ $apartment->longitude }}
                </p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script>
    // Thumbnail → Main Image Swap (GSAP smooth fade)
    document.querySelectorAll('.thumb').forEach(thumb => {
        thumb.addEventListener('click', function() {
            const index = this.getAttribute('data-index');
            const mainImage = document.getElementById('mainImage');
            const imgSrc = this.querySelector('img').src.replace(/84x64/, '1200x420');

            gsap.to(mainImage, {
                duration: 0.35,
                opacity: 0,
                scale: 0.98,
                onComplete: () => {
                    mainImage.src = imgSrc;
                    gsap.to(mainImage, {
                        duration: 0.4,
                        opacity: 1,
                        scale: 1,
                        ease: "power2.out"
                    });
                }
            });

            document.querySelectorAll('.thumb').forEach(t => t.classList.remove('active'));
            this.classList.add('active');
        });
    });
</script>

{{-- GOOGLE MAPS --}}
<script>
    let map;

    function initMap() {
        const location = {
            lat: parseFloat("{{ $apartment->latitude }}") || 23.8103,
            lng: parseFloat("{{ $apartment->longitude }}") || 90.4125
        };

        map = new google.maps.Map(document.getElementById("map"), {
            zoom: 15,
            center: location,
            styles: [
                { "featureType": "all", "elementType": "labels.text.fill", "stylers": [{ "color": "#616161" }] },
                { "featureType": "water", "elementType": "geometry", "stylers": [{ "color": "#e9f4f9" }] },
                { "featureType": "landscape", "stylers": [{ "color": "#f5f7fa" }] }
            ],
            disableDefaultUI: true,
            zoomControl: true,
            scrollwheel: false
        });

        new google.maps.Marker({
            position: location,
            map: map,
            title: "{{ $apartment->name }}",
            animation: google.maps.Animation.DROP
        });
    }

    window.initMap = initMap;
</script>
<script async
    src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBpA-lvejMtaHZJE7zsDNX0MElW9W3CTN0&callback=initMap">
</script>
@endpush