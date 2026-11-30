<li>
    @php
        $seatUser = $node['user'] instanceof \App\Models\User ? $node['user'] : null;
        $seatOpen = (bool) ($node['available'] ?? false);
    @endphp
    <div class="pool-seat">
        <div class="pool-mark" aria-hidden="true"><i class="bi bi-person-fill"></i></div>
        <div @class(['pool-node', 'is-filled' => $seatUser instanceof \App\Models\User, 'is-empty' => ! ($seatUser instanceof \App\Models\User)])>
            <span>Name</span>
            <strong>{{ $seatUser instanceof \App\Models\User ? $seatUser->name : ($seatOpen ? 'Available' : '—') }}</strong>
            <span>ID</span>
            <strong>{{ $seatUser instanceof \App\Models\User && filled($seatUser->user_name) ? $seatUser->user_name : '—' }}</strong>
        </div>
    </div>
    @if ($node['children'] !== [])
        <ul>
            @foreach ($node['children'] as $child)
                @include('dashboard.pool-branch', ['node' => $child])
            @endforeach
        </ul>
    @endif
</li>
