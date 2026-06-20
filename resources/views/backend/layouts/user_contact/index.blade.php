@extends('backend.master')

@section('title', 'Contact Requests')

@section('content')
<div class="container-fluid">

    <div class="row mb-4">
        <div class="col-12">
            <h3 class="mb-0">Contact Requests</h3>
        </div>
    </div>

    <div class="row">
        @forelse($contacts as $contact)
            <div class="col-xl-6 col-lg-6 col-md-12 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body">

                        <div class="d-flex justify-content-between mb-2">
                            <h5 class="mb-0">{{ $contact->name }}</h5>
                            <span class="badge bg-secondary">
                                {{ $contact->created_at->format('d M Y') }}
                            </span>
                        </div>

                        <p class="mb-1">
                            <strong>Email:</strong>
                            <a href="mailto:{{ $contact->email }}">
                                {{ $contact->email }}
                            </a>
                        </p>

                        <p class="mb-1">
                            <strong>Subject:</strong>
                            {{ $contact->subject }}
                        </p>

                        <hr>

                        <p class="mb-0 text-muted">
                            {{ $contact->message }}
                        </p>

                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">
                    No contact requests found.
                </div>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div class="row">
        <div class="col-12 d-flex justify-content-center mt-3">
            {{ $contacts->links() }}
        </div>
    </div>

</div>
@endsection
