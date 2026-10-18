@php
    $palette = [
        1 => ['bg' => '#fff4cc', 'fg' => '#b58100'],
        2 => ['bg' => '#eef1f4', 'fg' => '#5b6675'],
        3 => ['bg' => '#fbe5d3', 'fg' => '#9a5320'],
    ];

    $colors = $position
        ? ($palette[$position['rank']] ?? ['bg' => '#eafaf3', 'fg' => '#1a9c6d'])
        : ['bg' => '#f1f4f2', 'fg' => '#86948d'];
@endphp

<div class="card border-0 shadow-sm" style="border-radius:16px;">
    <div class="card-body d-flex align-items-center gap-3">
        <div class="rounded-circle d-flex align-items-center justify-content-center shrink-0"
             style="width:54px;height:54px;background:{{ $colors['bg'] }};color:{{ $colors['fg'] }};font-size:26px;">
            <i class="bi bi-trophy"></i>
        </div>
        <div>
            <p class="text-muted small mb-0">Class Position</p>

            @if ($position)
                <h4 class="fw-bold mb-0">
                    {{ $position['label'] }}
                    <span class="text-muted fw-normal fs-6">
                        out of {{ $position['out_of'] }} {{ \Illuminate\Support\Str::plural('student', $position['out_of']) }}
                    </span>
                </h4>
                @unless ($position['complete'])
                    <small class="text-muted">Position may change until marks of all students are entered.</small>
                @endunless
            @else
                <p class="mb-0 fw-semibold">Not available yet</p>
                <small class="text-muted">It appears once marks of all subjects are entered.</small>
            @endif
        </div>
    </div>
</div>