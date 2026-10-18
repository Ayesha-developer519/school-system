@php
    $annIcons = [
        'public' => 'bi-megaphone',
        'students' => 'bi-backpack2',
        'teachers' => 'bi-person-workspace',
        'parents' => 'bi-house-heart',
    ];
    $annLabels = [
        'public' => 'Everyone',
        'students' => 'For Students',
        'teachers' => 'For Teachers',
        'parents' => 'For Parents',
    ];
@endphp

@once
    <style>
        .ann-card { border: 0; border-radius: 18px; overflow: hidden; background: #fff; box-shadow: 0 4px 18px rgba(13,92,63,.10); }

        /* Header: green banner */
        .ann-head { position: relative; overflow: hidden; display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 24px 28px; background: linear-gradient(135deg, #1a9c6d, #0d5c3f); color: #fff; }
        .ann-head::after { content: ''; position: absolute; width: 190px; height: 190px; border-radius: 50%; background: rgba(255,255,255,.08); right: -50px; top: -80px; }
        .ann-head-left, .ann-count { position: relative; z-index: 1; }
        .ann-head-left { display: flex; align-items: center; gap: 16px; }
        .ann-head-icon { width: 50px; height: 50px; border-radius: 14px; background: rgba(255,255,255,.18); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 24px; }
        .ann-head h5 { margin: 0; font-weight: 800; font-size: 1.3rem; letter-spacing: -.3px; color: #fff; }
        .ann-head small { color: rgba(255,255,255,.82); font-size: 13px; }
        .ann-count { background: rgba(255,255,255,.2); border: 1px solid rgba(255,255,255,.3); color: #fff; font-size: 12.5px; font-weight: 600; padding: 6px 15px; border-radius: 50px; white-space: nowrap; }

        /* Items: chhota aur halka, taake header se alag lage */
        .ann-item { display: flex; gap: 14px; padding: 18px 28px; border-bottom: 1px solid #f0f4f2; transition: background .2s; }
        .ann-item:last-child { border-bottom: 0; }
        .ann-item:hover { background: #f8fcfa; }
        .ann-icon { flex: 0 0 38px; height: 38px; border-radius: 50%; display: flex; align-items: center; justify-content: center; background: #eafaf3; color: #1a9c6d; font-size: 16px; }
        .ann-icon.targeted { background: #eef1f8; color: #3f4d73; }

        .ann-title { font-weight: 600; font-size: 15px; color: #1d3128; }
        .ann-new { background: #1a9c6d; color: #fff; font-size: 10px; font-weight: 700; letter-spacing: .4px; padding: 2px 8px; border-radius: 50px; margin-left: 8px; vertical-align: middle; }
        .ann-meta { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; font-size: 12px; color: #86948d; margin: 3px 0 7px; }
        .ann-tag { font-weight: 600; padding: 2px 10px; border-radius: 50px; background: #eafaf3; color: #0d5c3f; }
        .ann-tag.targeted { background: #eef1f8; color: #3f4d73; }
        .ann-body { color: #66756e; font-size: 13.5px; line-height: 1.6; }
        .ann-body.clamp { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .ann-more { border: 0; background: none; padding: 0; margin-top: 4px; color: #1a9c6d; font-size: 12.5px; font-weight: 600; }
        .ann-more:hover { color: #0d5c3f; }

        .ann-empty { text-align: center; padding: 46px 20px; color: #7a8a83; }
        .ann-empty i { font-size: 40px; color: #bfe0d0; }
    </style>
    <script>
        // "Read more" / "Show less"
        document.addEventListener('click', function (e) {
            const btn = e.target.closest('.ann-more');
            if (!btn) return;
            const body = btn.previousElementSibling;
            const collapsed = body.classList.toggle('clamp');
            btn.textContent = collapsed ? 'Read more' : 'Show less';
        });
    </script>
@endonce

<div class="ann-card">
    <div class="ann-head">
        <div class="ann-head-left">
            <div class="ann-head-icon"><i class="bi bi-megaphone"></i></div>
            <div>
                <h5>Announcements</h5>
                <small>Latest updates from the school</small>
            </div>
        </div>
        @if ($announcements->isNotEmpty())
            <span class="ann-count">{{ $announcements->count() }} {{ $announcements->count() === 1 ? 'update' : 'updates' }}</span>
        @endif
    </div>

    @forelse ($announcements as $notice)
        @php
            $targeted = $notice->audience !== 'public';
            $isNew = $notice->created_at->gt(now()->subDays(3));
            $isLong = mb_strlen($notice->body) > 120 || substr_count($notice->body, "\n") >= 2;
        @endphp

        <div class="ann-item">
            <div class="ann-icon {{ $targeted ? 'targeted' : '' }}">
                <i class="bi {{ $annIcons[$notice->audience] ?? 'bi-megaphone' }}"></i>
            </div>
            <div class="grow">
                <div>
                    <span class="ann-title">{{ $notice->title }}</span>
                    @if ($isNew)
                        <span class="ann-new">NEW</span>
                    @endif
                </div>
                <div class="ann-meta">
                    <span class="ann-tag {{ $targeted ? 'targeted' : '' }}">{{ $annLabels[$notice->audience] ?? 'Everyone' }}</span>
                    <span title="{{ $notice->created_at->format('d M, Y h:i A') }}">
                        <i class="bi bi-clock me-1"></i>{{ $notice->created_at->diffForHumans() }}
                    </span>
                </div>
                <div class="ann-body {{ $isLong ? 'clamp' : '' }}">{!! nl2br(e($notice->body)) !!}</div>
                @if ($isLong)
                    <button type="button" class="ann-more">Read more</button>
                @endif
            </div>
        </div>
    @empty
        <div class="ann-empty">
            <i class="bi bi-megaphone"></i>
            <p class="mt-2 mb-1 fw-semibold">No announcements yet</p>
            <p class="small mb-0">New updates from the school will appear here.</p>
        </div>
    @endforelse
</div>