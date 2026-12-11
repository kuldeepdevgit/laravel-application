@extends('admin.layout')

@section('title', 'Investment site — Admin')

@section('heading', 'Investment site')

@section('content')
    <div class="cat-page">
        @if (session('status'))
            <p class="cat-note" role="status">{{ session('status') }}</p>
        @endif

        <p class="mb-3">These fields are the public investment homepage, plans, watchlist, and P&amp;L. <a href="{{ route('investment.home') }}">View the page</a>.</p>

        <form method="POST" action="{{ route('admin.investment.update') }}">
            @csrf
            @method('PUT')

            <section class="panel mb-3">
                <h2>Brand and hero</h2>
                @include('admin.investment.field', ['name' => 'brand_mark', 'label' => 'Mark', 'max' => 8])
                @include('admin.investment.field', ['name' => 'brand_lead', 'label' => 'Name start', 'max' => 40])
                @include('admin.investment.field', ['name' => 'brand_accent', 'label' => 'Name accent', 'max' => 40])
                @include('admin.investment.field', ['name' => 'brand_name', 'label' => 'Full name', 'max' => 80])
                @include('admin.investment.field', ['name' => 'hero_eyebrow', 'label' => 'Eyebrow', 'max' => 80])
                @include('admin.investment.field', ['name' => 'hero_title', 'label' => 'Headline', 'max' => 180])
                @include('admin.investment.field', ['name' => 'hero_lede', 'label' => 'Intro', 'max' => 2000, 'type' => 'textarea'])
                @include('admin.investment.field', ['name' => 'plans_button', 'label' => 'Plans button', 'max' => 40])
                @include('admin.investment.field', ['name' => 'start_button', 'label' => 'Start button', 'max' => 40])
                @include('admin.investment.field', ['name' => 'terminal_label', 'label' => 'Chart label', 'max' => 80])
            </section>

            <section class="panel mb-3">
                <h2>Highlights</h2>
                @include('admin.investment.rows', [
                    'heading' => 'Stats',
                    'name' => 'stats',
                    'entries' => $stats,
                    'columns' => [
                        ['key' => 'title', 'label' => 'Value'],
                        ['key' => 'body', 'label' => 'Label'],
                    ],
                ])
            </section>

            <section class="panel mb-3">
                <h2>How it works</h2>
                @include('admin.investment.field', ['name' => 'process_kicker', 'label' => 'Kicker', 'max' => 40])
                @include('admin.investment.field', ['name' => 'process_title', 'label' => 'Heading', 'max' => 120])
                @include('admin.investment.field', ['name' => 'process_intro', 'label' => 'Intro', 'max' => 2000, 'type' => 'textarea', 'rows' => 2])
                @include('admin.investment.rows', [
                    'heading' => 'Steps',
                    'name' => 'steps',
                    'entries' => $steps,
                    'columns' => [
                        ['key' => 'title', 'label' => 'Title'],
                        ['key' => 'body', 'label' => 'Text'],
                    ],
                ])
            </section>

            <section class="panel mb-3">
                <h2>Plans</h2>
                @include('admin.investment.field', ['name' => 'membership_kicker', 'label' => 'Compare kicker', 'max' => 40])
                @include('admin.investment.field', ['name' => 'membership_title', 'label' => 'Compare heading', 'max' => 120])
                @include('admin.investment.field', ['name' => 'membership_intro', 'label' => 'Compare intro', 'max' => 2000, 'type' => 'textarea', 'rows' => 2])
                @include('admin.investment.field', ['name' => 'choose_kicker', 'label' => 'Choose kicker', 'max' => 40])
                @include('admin.investment.field', ['name' => 'choose_title', 'label' => 'Choose heading', 'max' => 120])
                @include('admin.investment.field', ['name' => 'choose_intro', 'label' => 'Choose intro', 'max' => 2000, 'type' => 'textarea', 'rows' => 2])
                @include('admin.investment.field', ['name' => 'profit_share', 'label' => 'Profit share', 'max' => 40])
                @include('admin.investment.field', ['name' => 'cycle_label', 'label' => 'Cycle', 'max' => 40])
                @include('admin.investment.field', ['name' => 'loss_rule', 'label' => 'Loss rule', 'max' => 80])
                @include('admin.investment.rows', [
                    'heading' => 'Plan rows',
                    'name' => 'plans',
                    'entries' => $plans,
                    'columns' => [
                        ['key' => 'title', 'label' => 'Price'],
                        ['key' => 'body', 'label' => 'Summary'],
                        ['key' => 'detail', 'label' => 'Detail'],
                        ['key' => 'note', 'label' => 'Who it fits'],
                        ['key' => 'value', 'label' => 'Balance'],
                        ['key' => 'is_featured', 'label' => 'Featured', 'type' => 'select', 'options' => ['0' => 'No', '1' => 'Yes']],
                    ],
                ])
            </section>

            <section class="panel mb-3">
                <h2>Features</h2>
                @include('admin.investment.field', ['name' => 'features_kicker', 'label' => 'Kicker', 'max' => 40])
                @include('admin.investment.field', ['name' => 'features_title', 'label' => 'Heading', 'max' => 120])
                @include('admin.investment.field', ['name' => 'features_intro', 'label' => 'Intro', 'max' => 2000, 'type' => 'textarea', 'rows' => 2])
                @include('admin.investment.rows', [
                    'heading' => 'Feature lines',
                    'name' => 'features',
                    'entries' => $features,
                    'columns' => [
                        ['key' => 'title', 'label' => 'Feature'],
                    ],
                ])
            </section>

            <section class="panel mb-3">
                <h2>Join section</h2>
                @include('admin.investment.field', ['name' => 'cta_title', 'label' => 'Call to action', 'max' => 180])
                @include('admin.investment.field', ['name' => 'cta_body', 'label' => 'Call to action text', 'max' => 2000, 'type' => 'textarea', 'rows' => 2])
                @include('admin.investment.field', ['name' => 'cta_button', 'label' => 'Call to action button', 'max' => 40])
                @include('admin.investment.field', ['name' => 'reasons_kicker', 'label' => 'Reasons kicker', 'max' => 40])
                @include('admin.investment.field', ['name' => 'reasons_title', 'label' => 'Reasons heading', 'max' => 120])
                @include('admin.investment.field', ['name' => 'reasons_intro', 'label' => 'Reasons intro', 'max' => 2000, 'type' => 'textarea', 'rows' => 2])
                @include('admin.investment.rows', [
                    'heading' => 'Reasons',
                    'name' => 'reasons',
                    'entries' => $reasons,
                    'columns' => [
                        ['key' => 'title', 'label' => 'Title'],
                        ['key' => 'body', 'label' => 'Text'],
                    ],
                ])
            </section>

            <section class="panel mb-3">
                <h2>WatchList</h2>
                @include('admin.investment.field', ['name' => 'watchlist_kicker', 'label' => 'Kicker', 'max' => 40])
                @include('admin.investment.field', ['name' => 'watchlist_title', 'label' => 'Heading', 'max' => 120])
                @include('admin.investment.field', ['name' => 'watchlist_intro', 'label' => 'Intro', 'max' => 2000, 'type' => 'textarea', 'rows' => 2])
                @include('admin.investment.field', ['name' => 'watchlist_note', 'label' => 'Note', 'max' => 180])
                @include('admin.investment.rows', [
                    'heading' => 'Pairs',
                    'name' => 'quotes',
                    'entries' => $quotes,
                    'columns' => [
                        ['key' => 'title', 'label' => 'Pair'],
                        ['key' => 'value', 'label' => 'Bid'],
                        ['key' => 'extra', 'label' => 'Ask'],
                        ['key' => 'note', 'label' => 'Change'],
                        ['key' => 'tone', 'label' => 'Direction', 'type' => 'select', 'options' => ['up' => 'Up', 'down' => 'Down']],
                    ],
                ])
            </section>

            <section class="panel mb-3">
                <h2>P&amp;L</h2>
                @include('admin.investment.field', ['name' => 'pnl_kicker', 'label' => 'Kicker', 'max' => 40])
                @include('admin.investment.field', ['name' => 'pnl_title', 'label' => 'Heading', 'max' => 120])
                @include('admin.investment.field', ['name' => 'pnl_intro', 'label' => 'Intro', 'max' => 2000, 'type' => 'textarea', 'rows' => 2])
                @include('admin.investment.field', ['name' => 'pnl_note', 'label' => 'Note', 'max' => 180])
                @include('admin.investment.rows', [
                    'heading' => 'Summary',
                    'name' => 'pnl_stats',
                    'entries' => $pnlStats,
                    'columns' => [
                        ['key' => 'title', 'label' => 'Value'],
                        ['key' => 'body', 'label' => 'Label'],
                    ],
                ])
                @include('admin.investment.rows', [
                    'heading' => 'Rows',
                    'name' => 'trades',
                    'entries' => $trades,
                    'columns' => [
                        ['key' => 'title', 'label' => 'Cycle'],
                        ['key' => 'note', 'label' => 'Pair'],
                        ['key' => 'detail', 'label' => 'Side'],
                        ['key' => 'value', 'label' => 'Result'],
                        ['key' => 'tone', 'label' => 'Direction', 'type' => 'select', 'options' => ['up' => 'Up', 'down' => 'Down']],
                    ],
                ])
            </section>

            <section class="panel mb-3">
                <h2>Footer and legal</h2>
                @include('admin.investment.field', ['name' => 'footer_text', 'label' => 'Footer text', 'max' => 2000, 'type' => 'textarea', 'rows' => 2])
                @include('admin.investment.field', ['name' => 'copyright', 'label' => 'Copyright', 'max' => 180])
                @include('admin.investment.field', ['name' => 'terms_title', 'label' => 'Terms heading', 'max' => 120])
                @include('admin.investment.field', ['name' => 'terms_body', 'label' => 'Terms', 'max' => 10000, 'type' => 'textarea', 'rows' => 8])
                @include('admin.investment.field', ['name' => 'privacy_title', 'label' => 'Privacy heading', 'max' => 120])
                @include('admin.investment.field', ['name' => 'privacy_body', 'label' => 'Privacy', 'max' => 10000, 'type' => 'textarea', 'rows' => 8])
            </section>

            <button class="btn dash-btn" type="submit">Save investment site</button>
        </form>
    </div>
@endsection
