<p class="mb-3">Total <strong>₹{{ number_format((float) $dcbIncomeTotal, 2) }}</strong></p>

@if ($dcbOrders->isEmpty())
    <p class="mb-0 text-secondary">No DCB income history yet.</p>
@else
    <div class="table-responsive">
        <table class="table table-bordered align-middle mb-0 team-table">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Date</th>
                    <th scope="col">Order</th>
                    <th scope="col">Customer</th>
                    <th scope="col">Order DCB</th>
                    <th scope="col">Credit</th>
                    <th scope="col">Debit</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($dcbOrders as $order)
                    <tr>
                        <td>{{ $dcbOrders->firstItem() + $loop->index }}</td>
                        <td>{{ $order->created_at?->format('M j, Y') ?: '—' }}</td>
                        <td>{{ $order->number ?: '—' }}</td>
                        <td>
                            {{ $order->user?->name ?: ($order->name ?: '—') }}
                            @if (filled($order->user?->user_name))
                                <div class="text-secondary">{{ $order->user->user_name }}</div>
                            @endif
                        </td>
                        <td>{{ $order->formattedTotalDcb() }}</td>
                        <td>₹{{ $order->formattedTotalDcb() }}</td>
                        <td>—</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if ($dcbOrders->hasPages())
        <div class="cat-pages">{{ $dcbOrders->links() }}</div>
    @endif
@endif
