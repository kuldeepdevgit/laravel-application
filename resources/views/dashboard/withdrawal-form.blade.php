@if (session('status'))
    <p class="text-success" role="status">{{ session('status') }}</p>
@endif

<form method="POST" action="{{ route('dashboard.withdrawal.store') }}" class="withdrawal-form">
    @csrf

    <div class="mb-3">
        <label class="form-label" for="current_balance">Current Balance <span class="text-danger">(*)</span></label>
        <input class="form-control" id="current_balance" type="text" value="₹{{ number_format((float) $withdrawalForm['currentBalance'], 2) }}" readonly>
    </div>

    <div class="mb-3">
        <label class="form-label" for="amount">Withdrawal Amount Available <span class="text-danger">(*)</span></label>
        <input class="form-control" id="amount" name="amount" type="number" min="{{ number_format((float) $withdrawalForm['minimumAmount'], 2, '.', '') }}" max="{{ number_format((float) $withdrawalForm['availableAmount'], 2, '.', '') }}" step="0.01" value="{{ old('amount', number_format((float) $withdrawalForm['amount'], 2, '.', '')) }}" inputmode="decimal" required>
        <p class="form-text mb-0">Minimum withdrawal ₹{{ number_format((float) $withdrawalForm['minimumAmount'], 2) }}.</p>
        @error('amount')
            <p class="text-danger small mb-0">{{ $message }}</p>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label" for="fee">Franchise Sponsor Customer Working Withdrawal 15% <span class="text-danger">(*)</span></label>
        <input class="form-control" id="fee" type="text" value="{{ number_format((float) $withdrawalForm['fee'], 2, '.', '') }}" readonly>
    </div>

    <div class="mb-3 col-md-6 px-0">
        <label class="form-label" for="grand_payout">Grand Payout <span class="text-danger">(*)</span></label>
        <input class="form-control" id="grand_payout" type="text" value="{{ number_format((float) $withdrawalForm['grandPayout'], 2, '.', '') }}" readonly>
    </div>

    <button class="btn dash-btn" type="submit" @disabled((float) $withdrawalForm['availableAmount'] < (float) $withdrawalForm['minimumAmount'])>Submit</button>
</form>

@push('scripts')
    <script>
        (function () {
            var amountField = document.getElementById('amount');
            var feeField = document.getElementById('fee');
            var grandField = document.getElementById('grand_payout');

            if (! amountField || ! feeField || ! grandField) {
                return;
            }

            var money = function (value) {
                return (Math.round(value * 100) / 100).toFixed(2);
            };

            var refresh = function () {
                var amount = parseFloat(amountField.value);

                if (! isFinite(amount) || amount < 0) {
                    amount = 0;
                }

                var fee = Math.round(amount * 0.15 * 100) / 100;

                feeField.value = money(fee);
                grandField.value = money(amount - fee);
            };

            amountField.addEventListener('input', refresh);
        })();
    </script>
@endpush
