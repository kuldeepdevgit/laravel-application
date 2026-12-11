@extends('investment.layout')

@section('title', $setting->brand_name)

@section('content')
    <div class="hero-wrap">
        <section class="hero wrap">
            <div class="hero-copy">
                <p class="eyebrow">{{ $setting->hero_eyebrow }}</p>
                <div class="hero-bottom">
                    <h1>{{ $setting->hero_title }}</h1>
                    <p class="lede">{{ $setting->hero_lede }}</p>
                    <div class="actions">
                        <a class="btn btn-teal" href="{{ route('investment.plans') }}">{{ $setting->plans_button }}</a>
                        <a class="btn btn-ghost" href="{{ route('register') }}">{{ $setting->start_button }}</a>
                    </div>
                </div>
            </div>
            <aside class="terminal" aria-hidden="true">
                <div class="terminal-screen">
                    <div class="terminal-top">
                        <span>{{ $setting->terminal_label }}</span>
                        <span class="live">Layout</span>
                    </div>
                    <div class="chart">
                        <div class="candles">
                            <span class="up" style="height: 78px"></span>
                            <span class="down" style="height: 108px"></span>
                            <span class="up" style="height: 64px"></span>
                            <span class="up" style="height: 132px"></span>
                            <span class="down" style="height: 90px"></span>
                            <span class="up" style="height: 156px"></span>
                            <span class="down" style="height: 72px"></span>
                            <span class="up" style="height: 124px"></span>
                            <span class="up" style="height: 168px"></span>
                            <span class="down" style="height: 96px"></span>
                            <span class="up" style="height: 140px"></span>
                            <span class="up" style="height: 86px"></span>
                        </div>
                        <svg class="trend" viewBox="0 0 320 140" preserveAspectRatio="none">
                            <polyline points="0,110 40,96 70,102 110,70 150,84 190,46 230,58 270,28 320,36" fill="none" stroke="#2ee6c8" stroke-width="2"></polyline>
                        </svg>
                        @if ($quotes->isNotEmpty())
                            <span class="price-tag">{{ $quotes->first()->value }}</span>
                        @endif
                    </div>
                    @if ($quotes->isNotEmpty())
                        <div class="ladder">
                            @foreach ($quotes->take(4) as $quote)
                                <div>
                                    <b>{{ $quote->value }}</b>
                                    <span class="{{ $quote->tone === 'down' ? 'down' : 'up' }}">{{ $quote->note }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </aside>
        </section>
    </div>

    @if ($stats->isNotEmpty())
        <section class="wrap stats" aria-label="Program highlights">
            @foreach ($stats as $stat)
                <article class="stat"><strong>{{ $stat->title }}</strong><span>{{ $stat->body }}</span></article>
            @endforeach
        </section>
    @endif

    <section class="section" id="process">
        <div class="wrap">
            <p class="kicker">{{ $setting->process_kicker }}</p>
            <h2>{{ $setting->process_title }}</h2>
            <p class="intro">{{ $setting->process_intro }}</p>
            <div class="steps">
                @foreach ($steps as $step)
                    <article class="step">
                        <em>{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</em>
                        <h3>{{ $step->title }}</h3>
                        <p>{{ $step->body }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section" id="membership">
        <div class="wrap">
            <p class="kicker">{{ $setting->membership_kicker }}</p>
            <h2>{{ $setting->membership_title }}</h2>
            <p class="intro">{{ $setting->membership_intro }}</p>
            @if ($plans->isNotEmpty())
                <div class="table-card">
                    <table>
                        <thead>
                            <tr>
                                <th scope="col">Rule</th>
                                @foreach ($plans as $plan)
                                    <th scope="col">{{ $plan->title }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <th scope="row">Who it fits</th>
                                @foreach ($plans as $plan)
                                    <td>{{ $plan->note }}</td>
                                @endforeach
                            </tr>
                            <tr>
                                <th scope="row">Funded balance</th>
                                @foreach ($plans as $plan)
                                    <td>{{ $plan->value }}</td>
                                @endforeach
                            </tr>
                            <tr>
                                <th scope="row">Profit share</th>
                                @foreach ($plans as $plan)
                                    <td>{{ $setting->profit_share }}</td>
                                @endforeach
                            </tr>
                            <tr>
                                <th scope="row">Cycle</th>
                                @foreach ($plans as $plan)
                                    <td>{{ $setting->cycle_label }}</td>
                                @endforeach
                            </tr>
                            <tr>
                                <th scope="row">Losses</th>
                                @foreach ($plans as $plan)
                                    <td>{{ $setting->loss_rule }}</td>
                                @endforeach
                            </tr>
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </section>

    <section class="section" id="features">
        <div class="wrap">
            <p class="kicker">{{ $setting->features_kicker }}</p>
            <h2>{{ $setting->features_title }}</h2>
            <p class="intro">{{ $setting->features_intro }}</p>
            <ul class="feature-list">
                @foreach ($features as $feature)
                    <li>{{ $feature->title }}</li>
                @endforeach
            </ul>
        </div>
    </section>

    <section class="section" id="plans">
        <div class="wrap">
            <p class="kicker">{{ $setting->choose_kicker }}</p>
            <h2>{{ $setting->choose_title }}</h2>
            <p class="intro">{{ $setting->choose_intro }}</p>
            <div class="plans">
                @foreach ($plans as $plan)
                    <article class="plan @if ($plan->is_featured) is-featured @endif">
                        <h3>{{ $plan->title }}</h3>
                        <p>{{ $plan->body }}</p>
                        <a class="btn {{ $plan->is_featured ? 'btn-teal' : 'btn-ghost' }}" href="{{ route('register') }}">{{ $setting->start_button }}</a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section">
        <div class="wrap">
            <div class="cta">
                <h2>{{ $setting->cta_title }}</h2>
                <p>{{ $setting->cta_body }}</p>
                <a class="btn btn-teal" href="{{ route('register') }}">{{ $setting->cta_button }}</a>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="wrap">
            <p class="kicker">{{ $setting->reasons_kicker }}</p>
            <h2>{{ $setting->reasons_title }}</h2>
            <p class="intro">{{ $setting->reasons_intro }}</p>
            <div class="reasons">
                @foreach ($reasons as $reason)
                    <article class="reason">
                        <h3>{{ $reason->title }}</h3>
                        <p>{{ $reason->body }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
