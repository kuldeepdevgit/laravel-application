@extends('admin.layout')

@section('title', $heading.' — Admin')

@section('heading', $heading)

@section('content')
    <div class="cat-page">
        @if (session('status'))
            <p class="cat-note" role="status">{{ session('status') }}</p>
        @endif

        <div class="cat-toolbar">
            <form class="cat-search" method="GET" action="{{ route('admin.withdrawals.index', $status) }}">
                <label class="visually-hidden" for="q">Search withdrawals</label>
                <input class="form-control" id="q" name="q" type="search" value="{{ $search }}" placeholder="Search member, user ID, or email" autocomplete="off">
                <button class="btn dash-btn" type="submit">Search</button>
            </form>
        </div>

        <section class="panel">
            <h2>{{ $heading }}</h2>
            <p class="text-secondary">
                @if ($status === \App\Models\Withdrawal::STATUS_APPROVED)
                    Approved withdrawal requests are listed here.
                @elseif ($status === \App\Models\Withdrawal::STATUS_REJECTED)
                    Rejected withdrawal requests are listed here.
                @else
                    Withdrawal requests waiting for a decision are listed here.
                @endif
            </p>

            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0 team-table">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Member</th>
                            <th scope="col">Total WithDrawal</th>
                            <th scope="col">Fees</th>
                            <th scope="col">Grand WithDrawal</th>
                            <th scope="col">Request Date</th>
                            <th scope="col">Status</th>
                            @if ($status === \App\Models\Withdrawal::STATUS_PENDING)
                                <th scope="col">Action</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($withdrawals as $withdrawal)
                            <tr>
                                <td>{{ $withdrawals->firstItem() + $loop->index }}</td>
                                <td>
                                    <div>{{ $withdrawal->user?->name ?: '—' }}</div>
                                    <div class="text-secondary">{{ $withdrawal->user?->user_name ?: '—' }}</div>
                                </td>
                                <td>{{ $withdrawal->formattedAmount() }}</td>
                                <td>{{ $withdrawal->formattedFee() }}</td>
                                <td>{{ $withdrawal->formattedGrandAmount() }}</td>
                                <td>{{ $withdrawal->formattedDate() }}</td>
                                <td>{{ $withdrawal->statusLabel() }}</td>
                                @if ($status === \App\Models\Withdrawal::STATUS_PENDING)
                                    <td>
                                        <div class="email-actions">
                                            <form method="POST" action="{{ route('admin.withdrawals.status', $withdrawal) }}">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="approved">
                                                <button class="btn cat-action" type="submit">Approve</button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.withdrawals.status', $withdrawal) }}">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="rejected">
                                                <button class="btn cat-action" type="submit">Reject</button>
                                            </form>
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $status === \App\Models\Withdrawal::STATUS_PENDING ? 8 : 7 }}" class="text-center text-secondary py-4">
                                    @if ($search !== '')
                                        Nothing matches “{{ $search }}”.
                                    @else
                                        No Record
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($withdrawals->hasPages())
                <div class="cat-pages">{{ $withdrawals->links() }}</div>
            @endif
        </section>
    </div>
@endsection
