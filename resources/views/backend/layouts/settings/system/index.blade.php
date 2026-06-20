@extends('backend.master')

@section('title', 'System Settings')

@section('content')
<div class="container-fluid">

    <div class="row justify-content-center">
        <div class="col-xl-10 col-lg-11 col-md-12">

            {{-- ================= BASIC SETTINGS ================= --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h4 class="mb-0">Website Basic Settings</h4>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('system.update') }}" enctype="multipart/form-data">
                        @csrf

                        {{-- Website Title --}}
                        <div class="mb-3 row">
                            <label class="col-md-3 col-form-label">Website Title</label>
                            <div class="col-md-9">
                                <input type="text" name="web_site_title"
                                    value="{{ old('web_site_title', $system->web_site_title ?? '') }}"
                                    class="form-control"
                                    placeholder="Enter website title">
                            </div>
                        </div>

                        {{-- Email --}}
                        <div class="mb-3 row">
                            <label class="col-md-3 col-form-label">Email</label>
                            <div class="col-md-9">
                                <input type="email" name="email"
                                    value="{{ old('email', $system->email ?? '') }}"
                                    class="form-control"
                                    placeholder="example@email.com">
                            </div>
                        </div>

                        {{-- Phone --}}
                        <div class="mb-3 row">
                            <label class="col-md-3 col-form-label">Phone</label>
                            <div class="col-md-9">
                                <input type="text" name="phone"
                                    value="{{ old('phone', $system->phone ?? '') }}"
                                    class="form-control"
                                    placeholder="+8801XXXXXXXXX">
                            </div>
                        </div>

                        {{-- Address --}}
                        <div class="mb-3 row">
                            <label class="col-md-3 col-form-label">Address</label>
                            <div class="col-md-9">
                                <textarea name="address" rows="3"
                                    class="form-control"
                                    placeholder="Enter address">{{ old('address', $system->address ?? '') }}</textarea>
                            </div>
                        </div>

                        {{-- Logo --}}
                        <div class="mb-4 row align-items-center">
                            <label class="col-md-3 col-form-label">Website Logo</label>
                            <div class="col-md-9 d-flex align-items-center gap-3 flex-wrap">
                                <input type="file" name="logo" class="form-control w-50"
                                       onchange="previewImage(this, 'logoPreview')">

                                @if(!empty($system->logo))
                                    <img src="{{ asset($system->logo) }}" height="60" class="border rounded p-1">
                                @endif

                                <img id="logoPreview" height="60" class="border rounded p-1 d-none">
                            </div>
                        </div>

                        {{-- ================= SOCIAL LINKS ================= --}}
                        <hr>
                        <h5 class="mb-3">Social Media Links</h5>

                        {{-- Facebook --}}
                        <div class="mb-3 row">
                            <label class="col-md-3 col-form-label">Facebook</label>
                            <div class="col-md-9">
                                <input type="url" name="facebook"
                                    value="{{ old('facebook', $system->facebook ?? '') }}"
                                    class="form-control"
                                    placeholder="https://facebook.com/yourpage">
                            </div>
                        </div>

                        {{-- Twitter --}}
                        <div class="mb-3 row">
                            <label class="col-md-3 col-form-label">Twitter</label>
                            <div class="col-md-9">
                                <input type="url" name="twitter"
                                    value="{{ old('twitter', $system->twitter ?? '') }}"
                                    class="form-control"
                                    placeholder="https://twitter.com/yourprofile">
                            </div>
                        </div>

                        {{-- Instagram --}}
                        <div class="mb-3 row">
                            <label class="col-md-3 col-form-label">Instagram</label>
                            <div class="col-md-9">
                                <input type="url" name="instagram"
                                    value="{{ old('instagram', $system->instagram ?? '') }}"
                                    class="form-control"
                                    placeholder="https://instagram.com/yourprofile">
                            </div>
                        </div>

                        {{-- LinkedIn --}}
                        <div class="mb-4 row">
                            <label class="col-md-3 col-form-label">LinkedIn</label>
                            <div class="col-md-9">
                                <input type="url" name="linkedin"
                                    value="{{ old('linkedin', $system->linkedin ?? '') }}"
                                    class="form-control"
                                    placeholder="https://linkedin.com/company/yourcompany">
                            </div>
                        </div>

                        <div class="text-end">
                            <button class="btn btn-primary px-4">
                                <i class="bi bi-save me-1"></i> Update Settings
                            </button>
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
    function previewImage(input, previewId) {
        const preview = document.getElementById(previewId);
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = e => {
                preview.src = e.target.result;
                preview.classList.remove('d-none');
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endpush
