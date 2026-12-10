@if ($showLevels ?? true)
    <div class="row g-2 mb-3">
        @foreach ($downlineCounts as $level => $count)
            <div class="col-6 col-md-4 col-lg-2">
                <article class="stat-card">
                    <span>Level {{ $level }}</span>
                    <strong>{{ $count }}</strong>
                </article>
            </div>
        @endforeach
    </div>

    <p class="mb-3"><strong>{{ $members->count() }}</strong> {{ $members->count() === 1 ? 'member' : 'members' }} across {{ count($downlineCounts) }} levels.</p>
@endif

<div class="table-responsive">
    <table class="table table-bordered align-middle mb-0 team-table">
        <thead>
            <tr>
                <th scope="col">#</th>
                @if ($showLevels ?? true)
                    <th scope="col">Level</th>
                @endif
                <th scope="col">Full Name</th>
                <th scope="col">User Name</th>
                @if ($showPhone ?? true)
                    <th scope="col">Phone Number</th>
                @endif
                <th scope="col">Self Investment</th>
                <th scope="col">Status</th>
                <th scope="col">Join Date</th>
                <th scope="col">Activation Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($members as $member)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    @if ($showLevels ?? true)
                        <td>{{ $member->downline_level }}</td>
                    @endif
                    <td>{{ $member->name }}</td>
                    <td>{{ $member->user_name ?: '—' }}</td>
                    @if ($showPhone ?? true)
                        <td>{{ $member->phone_number ?: '—' }}</td>
                    @endif
                    <td>{{ $member->formattedSelfInvestment() }}</td>
                    <td>
                        <span class="member-pill {{ $member->isPaid() ? 'is-active' : 'is-inactive' }}">{{ $member->isPaid() ? 'Paid' : 'Unpaid' }}</span>
                    </td>
                    <td>{{ $member->created_at?->format('M j, Y') ?: '—' }}</td>
                    <td>{{ $member->activation_date?->format('M j, Y') ?: '—' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ 7 + (($showLevels ?? true) ? 1 : 0) + (($showPhone ?? true) ? 1 : 0) }}">{{ $emptyMessage ?? 'No members in your downline.' }}</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
