<p class="mb-3">Total <strong>₹{{ number_format((float) $matchingIncomeTotal, 2) }}</strong></p>

@if ($matchingClosings->isEmpty())
    <p class="mb-0 text-secondary">No matching closings yet.</p>
@else
    <div class="table-responsive">
        <table class="table table-bordered align-middle mb-0 team-table">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Date</th>
                    <th scope="col">Left Paid BV</th>
                    <th scope="col">Right Paid BV</th>
                    <th scope="col">Total Income</th>
                    <th scope="col">Self Income</th>
                    <th scope="col">Sponsor Income</th>
                    <th scope="col">Carry Forward BV</th>
                    <th scope="col">Carry Side</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($matchingClosings as $closing)
                    <tr>
                        <td>{{ $matchingClosings->firstItem() + $loop->index }}</td>
                        <td>{{ $closing->formattedDate() }}</td>
                        <td>{{ $closing->formattedLeftPaid() }}</td>
                        <td>{{ $closing->formattedRightPaid() }}</td>
                        <td>{{ $closing->formattedIncome() }}</td>
                        <td>{{ $closing->formattedSelfIncome() }}</td>
                        <td>{{ $closing->formattedSponsorIncome() }}</td>
                        <td>{{ $closing->formattedCarryForward() }}</td>
                        <td>{{ $closing->carrySide() }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if ($matchingClosings->hasPages())
        <div class="cat-pages">{{ $matchingClosings->links() }}</div>
    @endif
@endif
