@extends('investment.layout')

@section('title', $setting->{$pageTitle}.' — '.$setting->brand_name)

@section('content')
    <section class="section">
        <div class="wrap page-card" style="padding: 28px;">
            <p class="kicker">Legal</p>
            <h1>{{ $setting->{$pageTitle} }}</h1>
            @foreach ($setting->paragraphs($pageBody) as $paragraph)
                <p>{{ $paragraph }}</p>
            @endforeach
        </div>
    </section>
@endsection
