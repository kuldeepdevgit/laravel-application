<li>
    @php
        $seatUser = $node['user'] instanceof \App\Models\User ? $node['user'] : null;
        $seatOpen = (bool) ($node['available'] ?? false);
        $seatHref = ($linkSeats ?? false) && $seatUser instanceof \App\Models\User
            ? route('admin.auto-pool.tree', ['pool' => $pool, 'user_id' => $seatUser->id])
            : null;
    @endphp
    <div class="pool-seat">
        @if ($seatHref)
            <a class="pool-seat-link" href="{{ $seatHref }}" aria-label="{{ $seatUser->name }}">
                <span class="pool-mark"><i class="bi bi-person-fill" aria-hidden="true"></i></span>
            </a>
        @else
            <div class="pool-mark" aria-hidden="true"><i class="bi bi-person-fill"></i></div>
        @endif
        <div @class(['pool-node', 'is-filled' => $seatUser instanceof \App\Models\User, 'is-empty' => ! ($seatUser instanceof \App\Models\User)])>
            <span>Name</span>
            <strong>
                @if ($seatHref)
                    <a class="pool-seat-link pool-seat-name" href="{{ $seatHref }}">{{ $seatUser->name }}</a>
                @else
                    {{ $seatUser instanceof \App\Models\User ? $seatUser->name : ($seatOpen ? 'Available' : '—') }}
                @endif
            </strong>
            <span>ID</span>
            <strong>{{ $seatUser instanceof \App\Models\User && filled($seatUser->user_name) ? $seatUser->user_name : '—' }}</strong>
        </div>
    </div>
    @if ($node['children'] !== [])
        <ul>
            @foreach ($node['children'] as $child)
                @include('dashboard.pool-branch', ['node' => $child, 'linkSeats' => $linkSeats ?? false, 'pool' => $pool ?? null])
            @endforeach
        </ul>
    @endif
</li>
