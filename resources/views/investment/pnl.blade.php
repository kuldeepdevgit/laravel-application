@extends('investment.layout')

@section('title', $setting->pnl_title.' — '.$setting->brand_name)

@section('content')
    <header class="page-head wrap">
        <p class="kicker">{{ $setting->pnl_kicker }}</p>
        <h1>{{ $setting->pnl_title }}</h1>
        <p class="intro">{{ $setting->pnl_intro }}</p>
    </header>
    <section class="section">
        <div class="wrap">
            @if ($pnlStats->isNotEmpty())
                <div class="pnl-grid">
                    @foreach ($pnlStats as $stat)
                        <article class="stat"><strong>{{ $stat->title }}</strong><span>{{ $stat->body }}</span></article>
                    @endforeach
                </div>
            @endif
            <div class="table-card page-card">
                <table>
                    <thead>
                        <tr>
                            <th scope="col">Cycle</th>
                            <th scope="col">Pair</th>
                            <th scope="col">Side</th>
                            <th scope="col">Result</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($trades as $trade)
                            <tr>
                                <th scope="row">{{ $trade->title }}</th>
                                <td>{{ $trade->note }}</td>
                                <td>{{ $trade->detail }}</td>
                                <td class="{{ $trade->tone === 'down' ? 'down-text' : 'up-text' }}">{{ $trade->value }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">No P&amp;L rows have been added yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <p class="note wrap">{{ $setting->pnl_note }}</p>
            </div>
        </div>
    </section>
@endsection
