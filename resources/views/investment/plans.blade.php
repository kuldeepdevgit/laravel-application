@extends('investment.layout')

@section('title', $setting->membership_title.' — '.$setting->brand_name)

@section('content')
    <header class="page-head wrap">
        <p class="kicker">{{ $setting->choose_kicker }}</p>
        <h1>{{ $setting->membership_title }}</h1>
        <p class="intro">{{ $setting->membership_intro }}</p>
    </header>
    <section class="section">
        <div class="wrap plans">
            @foreach ($plans as $plan)
                <article class="plan @if ($plan->is_featured) is-featured @endif">
                    <h3>{{ $plan->title }}</h3>
                    <p>{{ $plan->body }}</p>
                    @if ($plan->detail)
                        <p>{{ $plan->detail }}</p>
                    @endif
                    <a class="btn {{ $plan->is_featured ? 'btn-teal' : 'btn-ghost' }}" href="{{ route('register') }}">{{ $setting->start_button }}</a>
                </article>
            @endforeach
        </div>
    </section>
@endsection
