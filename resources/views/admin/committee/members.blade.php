@extends('admin.layout')

@section('title', 'Committee Member — Admin')

@section('heading', 'Committee Member')

@section('content')
    <div class="cat-page">
        @if (session('status'))
            <p class="cat-note" role="status">{{ session('status') }}</p>
        @endif

        <section class="panel mb-3">
            <h2>Add committee member</h2>
            <p class="text-secondary">Enter a customer user name to add that account to the committee.</p>
            <form class="cat-search" method="POST" action="{{ route('admin.committee.members.store') }}">
                @csrf
                <label class="visually-hidden" for="user_name">User name</label>
                <input class="form-control" id="user_name" name="user_name" type="text" value="{{ old('user_name') }}" placeholder="User name" maxlength="255" autocomplete="off" required>
                <button class="btn dash-btn" type="submit">Add member</button>
            </form>
            @error('user_name')
                <p class="text-danger small mb-0 mt-2">{{ $message }}</p>
            @enderror
        </section>

        @if ($total === 0)
            <section class="panel cat-empty">
                <span class="cat-empty-mark" aria-hidden="true"><i class="bi bi-people"></i></span>
                <h2>No committee members yet</h2>
                <p class="mb-0">Add a customer by user name. Each add or remove is saved in Committee History.</p>
            </section>
        @else
            <div class="cat-toolbar">
                <form class="cat-search" method="GET" action="{{ route('admin.committee.members') }}">
                    <label class="visually-hidden" for="q">Search committee members</label>
                    <input class="form-control" id="q" name="q" type="search" value="{{ $search }}" placeholder="Search name, user name, email, or phone" autocomplete="off">
                    <button class="btn dash-btn" type="submit">Search</button>
                </form>
                <a class="btn dash-btn-quiet" href="{{ route('admin.committee.history') }}">Committee History</a>
            </div>

            @if ($members->isEmpty())
                <section class="panel cat-empty">
                    <h2>No matches</h2>
                    <p>Nothing matches “{{ $search }}”.</p>
                    <a class="btn dash-btn-quiet" href="{{ route('admin.committee.members') }}">Clear search</a>
                </section>
            @else
                <section class="panel">
                    <h2>Committee Member</h2>
                    <p class="text-secondary">These accounts are current committee members.</p>

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0 team-table customer-table">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Full Name</th>
                                    <th scope="col">User Name</th>
                                    <th scope="col">Email</th>
                                    <th scope="col">Phone</th>
                                    <th scope="col">Sponsor</th>
                                    <th scope="col">User paid</th>
                                    <th scope="col">Joined</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($members as $member)
                                    <tr>
                                        <td>{{ $members->firstItem() + $loop->index }}</td>
                                        <td>{{ $member->name }}</td>
                                        <td>{{ $member->user_name ?: '—' }}</td>
                                        <td>{{ $member->email }}</td>
                                        <td>{{ $member->phone_number ?: '—' }}</td>
                                        <td>{{ $member->sponsor_name ?: '—' }}</td>
                                        <td>{{ $member->isPaid() ? 'Paid' : 'Unpaid' }}</td>
                                        <td>{{ $member->created_at?->format('M j, Y') ?: '—' }}</td>
                                        <td>
                                            <div class="email-actions">
                                                <a class="btn cat-action" href="{{ route('admin.customers.edit', $member) }}">Edit</a>
                                                <form method="POST" action="{{ route('admin.committee.toggle', $member) }}">
                                                    @csrf
                                                    <button class="btn cat-action" type="submit">Remove committee</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>

                @if ($members->hasPages())
                    <div class="cat-pages">{{ $members->links() }}</div>
                @endif
            @endif
        @endif
    </div>
@endsection
