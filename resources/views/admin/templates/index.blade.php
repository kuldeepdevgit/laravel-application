@extends('admin.layout')

@section('title', 'List of Template — Admin')

@section('heading', 'List of Template')

@section('content')
    <div class="cat-page">
        @if (session('status'))
            <p class="cat-note" role="status">{{ session('status') }}</p>
        @endif

        <section class="panel">
            <h2>Templates</h2>
            <p class="text-secondary">The active template is the public home page when a company does not choose its own.</p>
            <div class="list-group">
                @foreach ($templates as $template)
                    <div class="list-group-item d-flex justify-content-between align-items-center gap-3">
                        <div>
                            <strong>{{ $template->name }}</strong>
                            <div class="small text-secondary">{{ $template->key }}</div>
                        </div>
                        @if ($template->is_active)
                            <span class="cat-pill is-live">Active</span>
                        @else
                            <form method="POST" action="{{ route('admin.templates.update', $template) }}">
                                @csrf
                                @method('PATCH')
                                <button class="btn dash-btn btn-sm" type="submit">Make active</button>
                            </form>
                        @endif
                    </div>
                @endforeach
            </div>
        </section>
    </div>
@endsection
