@php
    $member = $node['user'] ?? null;
    $side = $node['side'] ?? null;
    $sideLabel = match ($side) {
        'left' => 'Left',
        'right' => 'Right',
        default => 'You',
    };
    $hasChildren = ($node['left'] ?? []) !== [] || ($node['right'] ?? []) !== [] || ($showEmpty ?? false);
@endphp
<li>
    <div class="pool-seat">
        <div class="pool-mark" aria-hidden="true"><i class="bi bi-person-fill"></i></div>
        <div @class(['pool-node', 'is-filled' => $member instanceof \App\Models\User, 'is-empty' => ! ($member instanceof \App\Models\User)])>
            <span>{{ $sideLabel }}</span>
            <strong>{{ $member instanceof \App\Models\User ? $member->name : 'Available' }}</strong>
            <span>ID</span>
            <strong>{{ $member instanceof \App\Models\User && filled($member->user_name) ? $member->user_name : '—' }}</strong>
        </div>
    </div>
    @if ($member instanceof \App\Models\User && $hasChildren)
        <ul>
            @foreach (['left' => 'Left', 'right' => 'Right'] as $childSide => $childLabel)
                @if (($node[$childSide] ?? []) !== [])
                    @foreach ($node[$childSide] as $child)
                        @include('dashboard.matching-branch', ['node' => $child, 'showEmpty' => false])
                    @endforeach
                @elseif ($showEmpty ?? false)
                    <li>
                        <div class="pool-seat">
                            <div class="pool-mark" aria-hidden="true"><i class="bi bi-person"></i></div>
                            <div class="pool-node is-empty">
                                <span>{{ $childLabel }}</span>
                                <strong>Available</strong>
                                <span>ID</span>
                                <strong>—</strong>
                            </div>
                        </div>
                    </li>
                @endif
            @endforeach
        </ul>
    @endif
</li>
