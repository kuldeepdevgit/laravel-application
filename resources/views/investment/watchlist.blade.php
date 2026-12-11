@extends('investment.layout')

@section('title', $setting->watchlist_title.' — '.$setting->brand_name)

@section('content')
    <header class="page-head wrap">
        <p class="kicker">{{ $setting->watchlist_kicker }}</p>
        <h1>{{ $setting->watchlist_title }}</h1>
        <p class="intro">{{ $setting->watchlist_intro }}</p>
    </header>
    <section class="section">
        <div class="wrap table-card page-card">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Pair</th>
                        <th scope="col">Bid</th>
                        <th scope="col">Ask</th>
                        <th scope="col">Change</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($quotes as $quote)
                        <tr>
                            <th scope="row">{{ $quote->title }}</th>
                            <td>{{ $quote->value }}</td>
                            <td>{{ $quote->extra }}</td>
                            <td class="{{ $quote->tone === 'down' ? 'down-text' : 'up-text' }}">{{ $quote->note }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">No pairs have been added yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <p class="note wrap">{{ $setting->watchlist_note }}</p>
        </div>
    </section>
@endsection
