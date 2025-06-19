@extends('layouts.intern.internLayout')

@section('styles')
<style>
    body {
        font-family: 'Noto Sans Myanmar', sans-serif;
    }

    .card-body {
        display: flex;
        justify-content: space-between;
        align-items: stretch;
        position: relative;
        padding: 0;
        margin: 0;
        width: 100%;
    }

    .card-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    /* .custom-pagination-button {
        background-color: #474BC2;
        border: none;
        border-radius: 4px;
        width: 50px;
        height: 50px;
        color: white;
    } */
    .custom-pagination-button {
        background-color: #474BC2;
        border: none;
        border-radius: 4px;
        width: 50px;
        height: 50px;
        color: white;
    }

    .pagination-custom {
        background-color: #474bc2;
        color: white;
        padding: 6px 16px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: bold;
        display: inline-block;
        margin: 0 4px;
        transition: background-color 0.2s;
    }

    .pagination-custom:hover {
        background-color: #5a5ed1;
        color: white;
    }

    .pagination-custom.active {
        background-color: #B1BBE7;
        cursor: default;
    }

    .btn-category {
        background-color: #7986cb;
        color: white;
        border: 1px solid #7986cb;
        border-radius: 6px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        padding: 8px 16px;
    }
</style>
@endsection

@section('content')
@include('layouts.intern.navbar')

<section class="program-page bg-white py-5">
    <div class="container">
        <h2 class="text-center fw-bold mb-4" style="font-size:48px;">INTERNSHIP PROGRAM</h2>
        <p class="text-center" style="font-size:24px;">
            Shape the Future with a Paid Internship at Vanness Plus Consulting Co. Ltd in Thailand!
        </p>

        <div class="stats d-flex justify-content-center my-4">
            <div class="me-5 text-center">
                <strong>{{ $totalPrograms }}</strong><br />
                <p style="font-size: 18px;">internship program</p>
            </div>
            <div class="me-5 text-center">
                <strong>{{ $totalPositions }}</strong><br />
                <p style="font-size: 18px;">position available</p>
            </div>
            <div class="text-center">
                <strong>{{ $totalCategories }}</strong><br />
                <p style="font-size: 18px;">job category</p>
            </div>
        </div>

        <div class="search-box text-center mb-5">
            <div class="input-group" id="input-search" style="width: 60%; margin: auto;">
                <input
                    type="text"
                    id="searchInput"
                    class="form-control"
                    style="border:none; box-shadow:0px 2px 2px rgba(0,0,0,0.1); background-color:#f3f5fc;"
                    placeholder="Enter the program you are interested in..."
                    value="{{ request('search') }}"
                    data-translate="Enter the program you are interested in...">
                <button class="btn btn-dark" style="background-color:#474bc2;box-shadow:0px 4px 4px rgba(0,0,0,0.1);">
                    <i class="bi bi-search"></i>
                </button>
            </div>
        </div>


        <div class="category-tabs text-center mb-4">
            @foreach ($categoryTabs as $cat)
            <a href="{{ route('intern.program.index', ['category' => $cat]) }}"
                class="btn {{ $currentCategory == $cat ? 'btn-category' : 'btn-outline-secondary' }} category-btn mx-1">
                {{ $cat }}
            </a>
            @endforeach
        </div>

        <div id="listings" class="listings">
            @forelse ($programs as $job)
            <div class="card mb-3">
                <div class="card-body row position-relative" style="background-color:white;margin:0;padding:0; border:0; border-radius: 8px; height:auto;">

                    <!-- Left Column -->
                    <div class="col-md-7 d-flex flex-column justify-content-start" style="background-color:#F3F5FC; margin:0;padding:20px; border-radius: 8px 0 0 8px;">
                        <h5 class="card-title" style="font-size:32px;">{{ $job->title }}</h5>
                        <p class="card-text" style="font-size:20px;">{{ $job->description }}</p>
                        <div class="row">
                            <div class="d-flex gap-2">
                                <button class="card-text" style="border:none; background-color:#D1D1F0; border-radius:4px; width:auto;height:30px;">
                                    <small class="text-muted" style="font-size:16px;">{{ $job->category }}</small>
                                </button>
                                <button class="card-text" style="border:none; background-color:#B1BBE7; border-radius:4px;width:auto;height:30px;">
                                    <small class="text-muted" style="font-size:16px;">{{ $job->total_positions }} positions</small>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="col-md-5 position-relative" style="padding:0; border-radius:0 8px 8px 0; overflow: hidden;">
                        <img class="card-image" src="{{ asset('assets/img/hrphoto.png') }}" alt="Job Image"
                            style="width: 100%; height: 300px; object-fit: cover; display: block; border-radius: 0 8px 8px 0;">
                        <a href="{{ route('intern.apply', ['programId' => $job->id]) }}" class="btn btn-dark"
                            style="position: absolute; bottom: 10px; right: 10px; background-color:#474bc2;">
                            Apply
                        </a>
                    </div>

                </div>
            </div>
            @empty
            <p class="text-center">No internship programs available.</p>
            @endforelse
        </div>

        <div class="mt-4 d-flex justify-content-center">
            {{ $programs->links('vendor.pagination.numbers-only') }}
        </div>
</section>

@include('layouts.intern.internFooter')
@endsection

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const input = document.getElementById('searchInput');
        if (input) {
            input.focus();
            const length = input.value.length;
            input.setSelectionRange(length, length); // ✅ เคอร์เซอร์ไปอยู่ท้ายข้อความ
        }

        let timeout = null;

        input?.addEventListener('input', function() {
            clearTimeout(timeout);
            timeout = setTimeout(() => {
                const searchQuery = input.value.trim();
                const url = new URL(window.location.href);
                if (searchQuery) {
                    url.searchParams.set('search', searchQuery);
                } else {
                    url.searchParams.delete('search');
                }
                window.location.href = url.toString();
            }, 500);
        });
    });
</script>