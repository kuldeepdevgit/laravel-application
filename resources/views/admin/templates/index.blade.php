@extends('admin.layout')

@section('title', 'List of Template — Admin')

@section('heading', 'List of Template')

@section('content')
    <div class="cat-page">
        @if (session('status'))
            <p class="cat-note" role="status">{{ session('status') }}</p>
        @endif

        @if ($templates->isEmpty())
            <section class="panel cat-empty">
                <span class="cat-empty-mark" aria-hidden="true"><i class="bi bi-layout-text-window-reverse"></i></span>
                <h2>No templates yet</h2>
                <p>Templates appear here after they are added.</p>
            </section>
        @else
            <section class="panel">
                <h2>Templates</h2>
                <p class="text-secondary">The active template is the public home page when a company does not choose its own.</p>

                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0 team-table customer-table">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Name</th>
                                <th scope="col">Key</th>
                                <th scope="col">Status</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($templates as $template)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $template->name }}</td>
                                    <td>{{ $template->key }}</td>
                                    <td>{{ $template->is_active ? 'Active' : 'Inactive' }}</td>
                                    <td>
                                        @if ($template->is_active)
                                            —
                                        @else
                                            <div class="email-actions">
                                                <form method="POST" action="{{ route('admin.templates.update', $template) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button class="btn cat-action" type="submit">Make active</button>
                                                </form>
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        @endif
    </div>
@endsection
