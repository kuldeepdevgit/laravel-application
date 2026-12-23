@extends('dashboard.layout')

@if ($section === 'matching-tree')
    @push('styles')
        <link href="https://gsihomeshop.com/css/stylestree.css" rel="stylesheet">
    @endpush
@endif

@section('title', $heading.' — '.$user->name)

@section('heading', $heading)

@section('content')
    @if ($section === 'edit-profile')
        <section class="panel">
            <h2>{{ $heading }}</h2>
            <p class="text-secondary">{{ $intro }}</p>
            @include('dashboard.edit-profile')
        </section>
    @elseif ($section === 'change-password')
        <section class="panel">
            <h2>{{ $heading }}</h2>
            <p class="text-secondary">{{ $intro }}</p>
            @include('dashboard.change-password')
        </section>
    @elseif ($section === 'update-wallet-address')
        <section class="panel">
            <h2>{{ $heading }}</h2>
            <p class="text-secondary">{{ $intro }}</p>
            @include('dashboard.update-wallet-address')
        </section>
    @elseif ($section === 'my-team')
        <section class="panel">
            <h2>{{ $heading }}</h2>
            <p class="text-secondary">{{ $intro }}</p>
            @include('dashboard.my-team')
        </section>
    @elseif (in_array($section, ['my-downline-team', 'matching-left-team', 'matching-right-team'], true))
        @php
            $emptyMessage = match ($section) {
                'matching-left-team' => 'No members on your left team.',
                'matching-right-team' => 'No members on your right team.',
                default => 'No members in your downline.',
            };
        @endphp
        <section class="panel">
            <h2>{{ $heading }}</h2>
            <p class="text-secondary">{{ $intro }}</p>
            @include('dashboard.my-downline-team', [
                'emptyMessage' => $emptyMessage,
                'showLevels' => $section === 'my-downline-team',
                'showPhone' => $section === 'my-downline-team',
            ])
        </section>
    @elseif ($section === 'matching-tree')
        <section class="panel">
            <h2>{{ $heading }}</h2>
            <p class="text-secondary">{{ $intro }}</p>
            @include('dashboard.matching-tree')
        </section>
    @elseif ($section === 'matching-closing-history')
        <section class="panel">
            <h2>{{ $heading }}</h2>
            <p class="text-secondary">{{ $intro }}</p>
            @include('dashboard.matching-closing-history')
        </section>
    @elseif ($section === 'qualification')
        <section class="panel">
            <h2>{{ $heading }}</h2>
            <p class="text-secondary">{{ $intro }}</p>
            @include('dashboard.qualification')
        </section>
    @elseif ($section === 'dcb-income-history')
        <section class="panel">
            <h2>{{ $heading }}</h2>
            <p class="text-secondary">{{ $intro }}</p>
            @include('dashboard.dcb-income')
        </section>
    @elseif ($section === 'franchise-income-history')
        <section class="panel">
            <h2>{{ $heading }}</h2>
            <p class="text-secondary">{{ $intro }}</p>
            @include('dashboard.franchise-income')
        </section>
    @elseif ($section === 'level-income-history')
        <section class="panel">
            <h2>{{ $heading }}</h2>
            <p class="text-secondary">{{ $intro }}</p>
            @include('dashboard.level-income')
        </section>
    @elseif ($section === 'matrix-level-income')
        <section class="panel">
            <h2>{{ $heading }}</h2>
            <p class="text-secondary">{{ $intro }}</p>
            @include('dashboard.matrix-income')
        </section>
    @elseif ($section === 'wallet')
        <section class="panel">
            <h2>{{ $heading }}</h2>
            <p class="text-secondary">{{ $intro }}</p>
            @include('dashboard.wallet')
        </section>
    @elseif ($section === 'withdrawal-list')
        <section class="panel">
            <h2>{{ $heading }}</h2>
            @if (session('status'))
                <p class="text-success" role="status">{{ session('status') }}</p>
            @endif
            @include('dashboard.withdrawal-list')
        </section>
    @elseif ($section === 'withdrawal-now')
        <section class="panel">
            <h2>{{ $heading }}</h2>
            @include('dashboard.withdrawal-form')
        </section>
    @elseif ($section === 'order-history')
        @include('dashboard.order-history')
    @else
        <section class="panel">
            <h2>{{ $heading }}</h2>
            <p class="text-secondary @if (! in_array($section, ['ref-link', 'manage-profile'], true)) mb-0 @endif">{{ $intro }}</p>

            @if ($section === 'ref-link' && $referral)
                <p class="mb-2"><strong>{{ $user->user_name }}</strong></p>
                <div class="ref-link">
                    <a href="{{ $referral }}">{{ $referral }}</a>
                    <button class="btn dash-btn btn-sm" type="button" data-copy="{{ $referral }}">Copy</button>
                </div>
            @endif

            @if ($section === 'manage-profile')
                <dl class="row mb-0">
                    <dt class="col-sm-3">Name</dt>
                    <dd class="col-sm-9">{{ $user->name }}</dd>
                    <dt class="col-sm-3">Username</dt>
                    <dd class="col-sm-9">{{ $user->user_name ?: '—' }}</dd>
                    <dt class="col-sm-3">Email</dt>
                    <dd class="col-sm-9">{{ $user->email }}</dd>
                    <dt class="col-sm-3">Sponsor</dt>
                    <dd class="col-sm-9 mb-0">{{ $user->sponsor_name ?: '—' }}</dd>
                </dl>
            @endif
        </section>
    @endif
@endsection

@if ($section === 'ref-link' && $referral)
    @push('scripts')
        <script>
            document.querySelectorAll('[data-copy]').forEach(function (button) {
                button.addEventListener('click', function () {
                    var value = button.getAttribute('data-copy') || '';
                    var label = button.textContent;

                    var done = function () {
                        button.textContent = 'Copied';
                        window.setTimeout(function () {
                            button.textContent = label;
                        }, 2000);
                    };

                    var fallback = function () {
                        var field = document.createElement('textarea');
                        field.value = value;
                        field.setAttribute('readonly', '');
                        field.style.position = 'fixed';
                        field.style.left = '-9999px';
                        document.body.appendChild(field);
                        field.select();
                        var copied = document.execCommand('copy');
                        document.body.removeChild(field);
                        if (copied) {
                            done();
                        }
                    };

                    if (navigator.clipboard && window.isSecureContext) {
                        navigator.clipboard.writeText(value).then(done).catch(fallback);
                        return;
                    }

                    fallback();
                });
            });
        </script>
    @endpush
@endif
