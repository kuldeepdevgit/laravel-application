@extends('admin.layout')

@section('title', 'List of Template — Admin')

@section('heading', 'List of Template')

@section('content')
    <div class="cat-page">
        @if (session('status'))
            <p class="cat-note" role="status">{{ session('status') }}</p>
        @endif

        <section class="panel tpl-panel">
            <div class="tpl-head">
                <div class="tpl-title">
                    <h2>Templates</h2>
                    <span class="tpl-count">{{ $templates->count() }} {{ \Illuminate\Support\Str::plural('template', $templates->count()) }}</span>
                </div>
                <p>The active template is the public home page when a company does not choose its own.</p>
            </div>

            <div class="tpl-scroll">
                <table class="tpl-table">
                    <thead>
                        <tr>
                            <th class="tpl-num" scope="col">#</th>
                            <th scope="col">Template</th>
                            <th class="tpl-key-cell" scope="col">Key</th>
                            <th scope="col">Status</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($templates as $template)
                            @php
                                $icon = match ($template->key) {
                                    'ecommerce' => 'bi-bag',
                                    'ai' => 'bi-stars',
                                    'bootstrap' => 'bi-bootstrap',
                                    'investment' => 'bi-graph-up-arrow',
                                    default => 'bi-layout-text-window-reverse',
                                };
                            @endphp
                            <tr @class(['is-live' => $template->is_active])>
                                <td class="tpl-num">{{ $loop->iteration }}</td>
                                <td>
                                    <div class="tpl-name">
                                        <span class="tpl-mark" aria-hidden="true"><i class="bi {{ $icon }}"></i></span>
                                        <span class="tpl-identity">
                                            <strong>{{ $template->name }}</strong>
                                            <code class="tpl-key tpl-key-sub">{{ $template->key }}</code>
                                        </span>
                                    </div>
                                </td>
                                <td class="tpl-key-cell"><code class="tpl-key">{{ $template->key }}</code></td>
                                <td>
                                    @if ($template->is_active)
                                        <span class="tpl-status is-live">Active</span>
                                    @else
                                        <span class="tpl-status">Inactive</span>
                                    @endif
                                </td>
                                <td class="tpl-action">
                                    @if ($template->is_active)
                                        <span class="tpl-current">Public home</span>
                                    @else
                                        <form method="POST" action="{{ route('admin.templates.update', $template) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button class="btn dash-btn btn-sm" type="submit">Make active</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="tpl-empty" colspan="5">No templates yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
