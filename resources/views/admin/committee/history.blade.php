@extends('admin.layout')

@section('title', 'Committee History — Admin')

@section('heading', 'Committee History')

@section('content')
    <div class="cat-page">
        @if ($total === 0)
            <section class="panel cat-empty">
                <span class="cat-empty-mark" aria-hidden="true"><i class="bi bi-clock-history"></i></span>
                <h2>No committee history yet</h2>
                <p class="mb-0">Committee member adds and removals will be listed here.</p>
            </section>
        @else
            <div class="cat-toolbar">
                <form class="cat-search" method="GET" action="{{ route('admin.committee.history') }}">
                    <label class="visually-hidden" for="q">Search committee history</label>
                    <input class="form-control" id="q" name="q" type="search" value="{{ $search }}" placeholder="Search member, user name, or action" autocomplete="off">
                    <button class="btn dash-btn" type="submit">Search</button>
                </form>
                <a class="btn dash-btn-quiet" href="{{ route('admin.committee.members') }}">Committee Member</a>
            </div>

            @if ($histories->isEmpty())
                <section class="panel cat-empty">
                    <h2>No matches</h2>
                    <p>Nothing matches “{{ $search }}”.</p>
                    <a class="btn dash-btn-quiet" href="{{ route('admin.committee.history') }}">Clear search</a>
                </section>
            @else
                <section class="panel">
                    <h2>Committee History</h2>
                    <p class="text-secondary">Every committee add and remove is listed here.</p>

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0 team-table">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Date</th>
                                    <th scope="col">Member</th>
                                    <th scope="col">Action</th>
                                    <th scope="col">Changed by</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($histories as $history)
                                    <tr>
                                        <td>{{ $histories->firstItem() + $loop->index }}</td>
                                        <td>{{ $history->formattedDate() }}</td>
                                        <td>
                                            {{ $history->user?->name ?: '—' }}
                                            @if (filled($history->user?->user_name))
                                                <div class="text-secondary">{{ $history->user->user_name }}</div>
                                            @endif
                                        </td>
                                        <td>{{ $history->actionLabel() }}</td>
                                        <td>
                                            {{ $history->admin?->name ?: '—' }}
                                            @if (filled($history->admin?->user_name))
                                                <div class="text-secondary">{{ $history->admin->user_name }}</div>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>

                @if ($histories->hasPages())
                    <div class="cat-pages">{{ $histories->links() }}</div>
                @endif
            @endif
        @endif
    </div>
@endsection
