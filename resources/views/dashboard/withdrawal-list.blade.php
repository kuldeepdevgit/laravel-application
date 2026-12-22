<div class="table-responsive">
    <table class="table table-bordered align-middle mb-0 team-table withdrawal-list">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Total WithDrawal</th>
                <th scope="col">Fees</th>
                <th scope="col">Grand WithDrawal</th>
                <th scope="col">Request Date</th>
                <th scope="col">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($withdrawals ?? [] as $withdrawal)
                <tr>
                    <td>{{ $withdrawals->firstItem() + $loop->index }}</td>
                    <td>{{ $withdrawal->formattedAmount() }}</td>
                    <td>{{ $withdrawal->formattedFee() }}</td>
                    <td>{{ $withdrawal->formattedGrandAmount() }}</td>
                    <td>{{ $withdrawal->formattedDate() }}</td>
                    <td>{{ $withdrawal->statusLabel() }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No Record</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@if ($withdrawals?->hasPages())
    <div class="cat-pages">{{ $withdrawals->links() }}</div>
@endif
