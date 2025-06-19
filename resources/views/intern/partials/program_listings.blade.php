@foreach ($grouped as $category => $jobs)
@foreach ($jobs as $job)
<div class="card mb-3">
    <div class="card-body row position-relative" style="background-color:white; margin:0; padding:0; border:0; border-radius: 8px; height:auto;">
        <div class="col-md-7 d-flex flex-column justify-content-start" style="background-color:#F3F5FC; padding:20px; border-radius: 8px 0 0 8px;">
            <h5 class="card-title" style="font-size:32px;">{{ $job->title }}</h5>
            <p class="card-text" style="font-size:20px;">{{ $job->description }}</p>
            <div class="d-flex gap-2">
                <button class="card-text" style="border:none; background-color:#D1D1F0; border-radius:4px; width:auto;height:30px;">
                    <small class="text-muted" style="font-size:16px;">{{ $category }}</small>
                </button>
                <button class="card-text" style="border:none; background-color:#B1BBE7; border-radius:4px;width:auto;height:30px;">
                    <small class="text-muted" style="font-size:16px;">{{ $job->total_positions }} positions</small>
                </button>
            </div>
        </div>
        <div class="col-md-5 position-relative" style="padding:0; border-radius:0 8px 8px 0; overflow: hidden;">
            <img class="card-image" src="{{ asset('assets/img/hrphoto.png') }}" alt="Job Image"
                style="width: 100%; height: 300px; object-fit: cover; border-radius: 0 8px 8px 0;">
            <a href="{{ route('intern.apply', ['programId' => $job->id]) }}"
                class="btn btn-dark"
                style="position: absolute; bottom: 10px; right: 10px; background-color:#474bc2;">
                Apply
            </a>
        </div>
    </div>
</div>
@endforeach
@endforeach