@extends('admin.layout')

@section('title', 'Tree Structure — Admin')

@section('heading', 'Tree Structure')

@section('content')
    <div class="cat-page">
        <div class="cat-toolbar">
            <div class="d-flex flex-wrap gap-2">
                @foreach (['silver' => 'Silver', 'gold' => 'Gold', 'diamond' => 'Diamond'] as $slug => $name)
                    <a class="btn {{ $pool === $slug ? 'dash-btn' : 'dash-btn-quiet' }}" href="{{ route('admin.auto-pool.tree', array_filter(['pool' => $slug, 'user_id' => $focus?->id])) }}">{{ $name }}</a>
                @endforeach
                @if ($focus instanceof \App\Models\User)
                    <a class="btn dash-btn-quiet" href="{{ route('admin.auto-pool.tree', ['pool' => $pool]) }}">All trees</a>
                @endif
            </div>
        </div>

        @if ($matrices === [])
            <section class="panel cat-empty">
                <span class="cat-empty-mark" aria-hidden="true"><i class="bi bi-diagram-3"></i></span>
                <h2>{{ $focus instanceof \App\Models\User ? $focus->name.' has no seat in this pool yet' : 'No seats in this pool yet' }}</h2>
                <p class="mb-0">This {{ strtolower($label) }} tree fills as members are placed in the auto pool.</p>
            </section>
        @else
            <section class="panel">
                <h2>Tree Structure — {{ $label }}{{ $focus instanceof \App\Models\User ? ' — '.$focus->name : '' }}</h2>
                <p class="text-secondary">
                    @if ($focus instanceof \App\Models\User)
                        Every member under this seat. Choose a name or icon to open that member.
                    @else
                        Each tree shows the top member, the two seats under them, and the seats under those members. Choose a name or icon to open that member.
                    @endif
                </p>

                @foreach ($matrices as $matrix)
                    <div class="pool-board is-wide">
                        <ul class="pool-tree">
                            @include('dashboard.pool-branch', ['node' => $matrix, 'linkSeats' => true, 'pool' => $pool])
                        </ul>
                    </div>
                @endforeach
            </section>
        @endif
    </div>
@endsection
