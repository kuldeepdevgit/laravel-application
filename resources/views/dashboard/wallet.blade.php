@php
    $formatIncome = fn (float $amount): string => '₹'.number_format($amount, 2);
@endphp

<div class="table-responsive">
    <table class="table table-bordered align-middle mb-0 team-table income-wallet">
        <thead>
            <tr>
                <th scope="col">Income Heading</th>
                <th scope="col">Income</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($incomeWallet['incomes'] as $row)
                <tr @if (! empty($row['subtotal'])) class="income-wallet-subtotal" @endif>
                    <th scope="row">{{ $row['label'] }}</th>
                    <td class="is-credit">{{ $formatIncome((float) $row['amount']) }}</td>
                </tr>
            @endforeach
            @foreach ($incomeWallet['deductions'] as $row)
                <tr>
                    <th scope="row">{{ $row['label'] }}</th>
                    <td class="is-debit">{{ $formatIncome((float) $row['amount']) }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th scope="row">Total Income</th>
                <td>{{ $formatIncome((float) $incomeWallet['totalIncome']) }}</td>
            </tr>
            <tr>
                <th scope="row">Total Available Balance</th>
                <td>{{ $formatIncome((float) $incomeWallet['available']) }}</td>
            </tr>
        </tfoot>
    </table>
</div>
