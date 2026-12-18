@extends('admin.layout')

@section('title', 'Plan — Admin')

@section('heading', 'Plan')

@section('content')
    <div class="cat-page">
        <div class="cat-toolbar">
            <a class="btn dash-btn-quiet" href="{{ route('admin.companies.index') }}">Companies</a>
        </div>

        <section class="panel">
            <h2>{{ $company->name }}</h2>
            <p class="text-secondary mb-0">Plans for this company will be listed here.</p>
        </section>
    </div>
@endsection
