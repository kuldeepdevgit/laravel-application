@extends('admin.layout')

@section('title', 'Tree Structure — Admin')

@section('heading', 'Tree Structure')

@section('content')
    <div class="cat-page">
        <div class="cat-toolbar">
            <div class="d-flex flex-wrap gap-2">
                @foreach (['silver' => 'Silver', 'gold' => 'Gold', 'diamond' => 'Diamond'] as $slug => $name)
                    <a class="btn {{ $pool === $slug ? 'dash-btn' : 'dash-btn-quiet' }}" href="{{ route('admin.auto-pool.tree', ['pool' => $slug]) }}">{{ $name }}</a>
                @endforeach
            </div>
        </div>

        @if ($matrices === [])
            <section class="panel cat-empty">
                <span class="cat-empty-mark" aria-hidden="true"><i class="bi bi-diagram-3"></i></span>
                <h2>No seats in this pool yet</h2>
                <p class="mb-0">This {{ strtolower($label) }} tree fills as members are placed in the auto pool.</p>
            </section>
        @else
            <section class="panel">
                <h2>Tree Structure — {{ $label }}</h2>
                <p class="text-secondary">Open seats show as available. A filled seat continues to that member's left and right seats.</p>

                @foreach ($matrices as $matrix)
                    <div class="pool-board">
                        <ul class="pool-tree">
                            @include('dashboard.pool-branch', ['node' => $matrix])
                        </ul>
                    </div>
                @endforeach
            </section>
        @endif
    </div>
@endsection
