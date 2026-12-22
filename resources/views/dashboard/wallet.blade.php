@php
    $formatIncome = fn (float $amount): string => '₹'.number_format($amount, 2);
@endphp

<div class="table-responsive mb-4">
    <table class="table income-wallet mb-0">
        <thead>
            <tr>
                <th scope="col">Income Heading</th>
                <th scope="col">Income</th>
            </tr>
        </thead>
        <tbody>
            <tr class="income-wallet-total">
                <th scope="row">Total Income</th>
                <td>{{ $formatIncome((float) $incomeWallet['totalIncome']) }}</td>
            </tr>
            @foreach ($incomeWallet['incomes'] as $row)
                <tr @if (! empty($row['subtotal'])) class="income-wallet-subtotal" @endif>
                    <th scope="row">{{ $row['label'] }}</th>
                    <td>{{ $formatIncome((float) $row['amount']) }}</td>
                </tr>
            @endforeach
            @foreach ($incomeWallet['deductions'] as $row)
                <tr class="income-wallet-deduction">
                    <th scope="row">{{ $row['label'] }}</th>
                    <td>{{ $formatIncome((float) $row['amount']) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <p class="income-wallet-balance">
        <span>Total Available Balance</span>
        <strong>{{ $formatIncome((float) $incomeWallet['available']) }}</strong>
    </p>
</div>

<h3 class="h5 mb-3">Wallet History</h3>

@if ($walletEntries->isEmpty())
    <p class="mb-0 text-secondary">No wallet entries yet.</p>
@else
    <div class="table-responsive">
        <table class="table table-bordered align-middle mb-0 team-table">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Date</th>
                    <th scope="col">Details</th>
                    <th scope="col">Credit</th>
                    <th scope="col">Debit</th>
                    <th scope="col">Balance</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($walletEntries as $entry)
                    <tr>
                        <td>{{ $walletEntries->firstItem() + $loop->index }}</td>
                        <td>{{ $entry->created_at?->format('M j, Y g:i A') ?: '—' }}</td>
                        <td>{{ $entry->description }}</td>
                        <td>{{ $entry->creditAmount() }}</td>
                        <td>{{ $entry->debitAmount() }}</td>
                        <td>{{ $entry->formattedBalance() }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if ($walletEntries->hasPages())
        <div class="cat-pages">{{ $walletEntries->links() }}</div>
    @endif
@endif
