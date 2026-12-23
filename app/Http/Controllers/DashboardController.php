<?php

namespace App\Http\Controllers;

use App\Models\LevelIncomeHistory;
use App\Models\Order;
use App\Models\OrderPayment;
use App\Models\Package;
use App\Models\Template;
use App\Models\User;
use App\Models\UserPackageQualification;
use App\Models\Withdrawal;
use App\Services\FranchiseIncomeCache;
use App\Services\FranchiseIncomeRow;
use App\Services\IncomeWalletSummary;
use App\Support\Impersonation;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $this->account($request);

        $template = Schema::hasTable('templates')
            ? Template::query()->where('is_active', true)->first()
            : null;
        $currentBv = $user->currentBv();

        return view('dashboard.index', [
            'template' => $template,
            'user' => $user,
            'sponsor' => $user->sponsor(),
            'currentBv' => $currentBv,
            'package' => Package::forBv($currentBv),
        ]);
    }

    public function section(Request $request, string $section, FranchiseIncomeCache $franchiseIncomeCache, IncomeWalletSummary $incomeWalletSummary): View|RedirectResponse
    {
        $matrixPool = match ($section) {
            'matrix-2x-silver' => 'silver',
            'matrix-2x-gold' => 'gold',
            'matrix-2x-diamond' => 'diamond',
            default => null,
        };

        if (is_string($matrixPool)) {
            return redirect()->route('user.autopool', ['pool' => $matrixPool]);
        }

        $pages = [
            'ref-link' => ['Ref Link', 'Share this link so new members join under your account.'],
            'manage-profile' => ['Manage Profile', 'Your account details are listed below.'],
            'edit-profile' => ['Edit Profile', 'Your account details are listed below.'],
            'change-password' => ['Change Password', 'Choose a new password for your account.'],
            'update-wallet-address' => ['Update Wallet Address', 'Save a USDT wallet, bank account, Google Pay, or PhonePe for your account.'],
            'team-report' => ['Team Report', 'Members who joined through your account will be listed here.'],
            'qualification' => ['Qualification', 'When an admin approves an order, your sponsor is checked. They qualify when they hold a package and the total paid or confirmed BV of members who joined directly under them reaches the direct selling BV saved on that package.'],
            'my-team' => ['My Team', 'Members who joined directly under your account will be listed here.'],
            'my-downline-team' => ['My Downline Team', 'Members in your downline are counted through '.User::DOWNLINE_DEPTH.' levels.'],
            'matching-left-team' => ['Left Team', 'Members placed on your left side, and everyone under them.'],
            'matching-right-team' => ['Right Team', 'Members placed on your right side, and everyone under them.'],
            'matching-tree' => ['Tree', 'Your account is at the top. Each side shows the members placed there, through two more levels.'],
            'matching-closing-history' => ['Closing History', 'Daily matching closings for your account are listed here.'],
            'fund-management' => ['Fund Management', 'Fund activity for your account will be listed here.'],
            'fund-request-usdt' => ['Fund Request (USDT)', 'Request a USDT fund transfer for your account.'],
            'fund-request-list' => ['Fund Request List', 'Your fund requests will be listed here.'],
            'fund-from-admin' => ['Fund From Admin', 'Funds sent by admin will be listed here.'],
            'upgrade-list' => ['Upgrade List', 'Your upgrades will be listed here.'],
            'activation-upgrade' => ['Activation/ Upgrade', 'Activation and upgrade options for your account will be listed here.'],
            'fund-wallet' => ['Fund Wallet', 'Your fund wallet will be shown here.'],
            'income-report' => ['Income Report', 'Income recorded on your account will be listed here.'],
            'dcb-income-history' => ['DCB Income History', 'Confirmed orders from members who joined directly under you add their total DCB to this income.'],
            'franchise-income-history' => ['Franchise Income History', 'When an admin approves an order that lists you as the franchise sponsor, you receive 10% of its total BV.'],
            'matrix-level-income' => ['3x Matrix Level Income', 'This income has two levels. 20% of a confirmed order\'s BV is split in half: level 1 and level 2 each receive 10%.'],
            'wallet' => ['Income Wallet', 'Every income type on your account is listed here, with the available balance after withdrawals.'],
            'self-roi-income' => ['Self ROI Income', 'Your self ROI income will be listed here.'],
            'level-income-history' => ['Level Income History', 'When an admin confirms an order, 20% of its total BV is level income. Level 1 and level 2 each receive half of that.'],
            'level-roi-income-history' => ['Level ROI Income History', 'Your level ROI income history will be listed here.'],
            'booster-income' => ['Booster Income', 'Your booster income will be listed here.'],
            'life-time-reward' => ['Life Time Reward', 'Your lifetime rewards will be listed here.'],
            'salary-income' => ['Salary Income', 'Your salary income will be listed here.'],
            'withdrawal' => ['Withdrawal', 'Withdrawal requests for your account will be listed here.'],
            'withdrawal-list' => ['Withdrawal List', 'Withdrawal requests for your account are listed here.'],
            'withdrawal-now' => ['Withdrawal Form', 'Request a withdrawal from your income wallet.'],
            'support' => ['Support', 'Support requests for your account will be listed here.'],
            'document-list' => ['Document List', 'Documents shared with your account will be listed here.'],
            'order-history' => ['Order History', 'Orders you have placed in the shop are listed here.'],
        ];

        abort_unless(isset($pages[$section]), 404);

        [$heading, $intro] = $pages[$section];
        $user = $this->account($request);
        $referral = $section === 'ref-link' && filled($user->user_name)
            ? route('register', ['ref' => $user->user_name])
            : null;
        $history = $section === 'order-history'
            ? $this->orderHistory($request, $user)
            : ['orders' => null, 'orderSearch' => '', 'orderTotal' => 0];
        $members = match ($section) {
            'my-team' => $user->directMembers(),
            'my-downline-team' => $user->downlineMembers(),
            'matching-left-team' => $user->binaryTeamMembers(User::POSITION_LEFT),
            'matching-right-team' => $user->binaryTeamMembers(User::POSITION_RIGHT),
            default => null,
        };
        $dcbOrders = $section === 'dcb-income-history'
            ? $user->directMemberDcbOrders()->paginate(15)->withQueryString()
            : null;
        $dcbIncomeTotal = $section === 'dcb-income-history'
            ? $user->directMemberDcb()
            : null;
        $franchiseRows = $section === 'franchise-income-history'
            ? $franchiseIncomeCache->forUser((int) $user->getKey())
            : null;
        $franchiseIncomes = $franchiseRows instanceof \Illuminate\Support\Collection
            ? $franchiseIncomeCache->paginate($franchiseRows, $request)
            : null;
        $levelIncomes = in_array($section, ['level-income-history', 'matrix-level-income'], true)
            ? $user->levelIncomeHistories()
                ->with(['payUser', 'order'])
                ->whereIn('level', [LevelIncomeHistory::LEVEL_ONE, LevelIncomeHistory::LEVEL_TWO])
                ->latest('id')
                ->paginate(15)
                ->withQueryString()
            : null;
        $levelIncomeTotal = $levelIncomes instanceof LengthAwarePaginator
            ? round((float) $user->levelIncomeHistories()
                ->whereIn('level', [LevelIncomeHistory::LEVEL_ONE, LevelIncomeHistory::LEVEL_TWO])
                ->sum('income'), 2)
            : null;
        $levelOneTotal = $section === 'matrix-level-income'
            ? round((float) $user->levelIncomeHistories()->where('level', LevelIncomeHistory::LEVEL_ONE)->sum('income'), 2)
            : null;
        $levelTwoTotal = $section === 'matrix-level-income'
            ? round((float) $user->levelIncomeHistories()->where('level', LevelIncomeHistory::LEVEL_TWO)->sum('income'), 2)
            : null;
        $qualification = $section === 'qualification'
            ? $user->packageQualifications()
                ->with('package')
                ->get()
                ->sortByDesc(fn (UserPackageQualification $row): float => (float) ($row->package?->package_bv ?? -1))
                ->first()
            : null;
        $qualificationPackages = $section === 'qualification'
            ? Package::query()
                ->where('package_status', 'active')
                ->orderBy('package_bv')
                ->orderBy('id')
                ->get()
            : null;
        $matchingClosings = $section === 'matching-closing-history'
            ? $user->matchingDailyClosings()
                ->active()
                ->orderByDesc('matching_date')
                ->orderByDesc('id')
                ->paginate(15)
                ->withQueryString()
            : null;
        $matchingIncomeTotal = null;
        $matchingSelfIncomeTotal = null;
        $matchingSponsorIncomeTotal = null;
        $withdrawals = $section === 'withdrawal-list' && Schema::hasTable('withdrawals')
            ? $user->withdrawals()
                ->latest('id')
                ->paginate(15)
                ->withQueryString()
            : null;

        if ($matchingClosings instanceof LengthAwarePaginator) {
            $matchingSums = $user->matchingDailyClosings()
                ->active()
                ->selectRaw('COALESCE(SUM(total_income), 0) as total_income, COALESCE(SUM(self_income), 0) as self_income, COALESCE(SUM(sponsor_income), 0) as sponsor_income')
                ->first();

            $matchingIncomeTotal = round((float) $matchingSums?->getAttribute('total_income'), 2);
            $matchingSelfIncomeTotal = round((float) $matchingSums?->getAttribute('self_income'), 2);
            $matchingSponsorIncomeTotal = round((float) $matchingSums?->getAttribute('sponsor_income'), 2);
        }

        return view('dashboard.section', [
            'heading' => $heading,
            'intro' => $intro,
            'section' => $section,
            'referral' => $referral,
            'user' => $user,
            'members' => $members,
            'downlineCounts' => in_array($section, ['my-downline-team', 'matching-left-team', 'matching-right-team'], true) && $members instanceof Collection
                ? $this->downlineLevelCounts($members)
                : null,
            'orders' => $history['orders'],
            'orderSearch' => $history['orderSearch'],
            'orderTotal' => $history['orderTotal'],
            'dcbOrders' => $dcbOrders,
            'dcbIncomeTotal' => $dcbIncomeTotal,
            'franchiseIncomes' => $franchiseIncomes,
            'franchiseIncomeTotal' => $franchiseRows instanceof \Illuminate\Support\Collection
                ? round((float) $franchiseRows->sum(fn (FranchiseIncomeRow $row): float => $row->amountValue), 2)
                : null,
            'levelIncomes' => $levelIncomes,
            'levelIncomeTotal' => $levelIncomeTotal,
            'levelOneTotal' => $levelOneTotal,
            'levelTwoTotal' => $levelTwoTotal,
            'incomeWallet' => $section === 'wallet' ? $incomeWalletSummary->forUser($user) : null,
            'withdrawalForm' => $section === 'withdrawal-now'
                ? $this->withdrawalForm($user, $incomeWalletSummary)
                : null,
            'qualification' => $qualification,
            'qualificationPackages' => $qualificationPackages,
            'matchingClosings' => $matchingClosings,
            'matchingIncomeTotal' => $matchingIncomeTotal,
            'matchingSelfIncomeTotal' => $matchingSelfIncomeTotal,
            'matchingSponsorIncomeTotal' => $matchingSponsorIncomeTotal,
            'withdrawals' => $withdrawals,
        ]);
    }

    public function order(Request $request, Order $order): View
    {
        $user = $this->account($request);
        abort_unless((int) $order->user_id === (int) $user->id, 404);

        $order->load(['items.product.category', 'payment']);

        return view('dashboard.order', [
            'order' => $order,
            'user' => $user,
        ]);
    }

    public function storePayment(Request $request, Order $order): RedirectResponse
    {
        $user = $this->account($request);
        abort_unless((int) $order->user_id === (int) $user->id, 404);

        $request->merge([
            'franchise_sponsor_id' => trim($request->string('franchise_sponsor_id')->toString()),
            'remark' => trim($request->string('remark')->toString()),
        ]);

        $payment = $order->payment;

        try {
            $data = $request->validate([
                'franchise_sponsor_id' => [
                    'required',
                    'string',
                    'max:64',
                    function (string $attribute, mixed $value, \Closure $fail): void {
                        if (! User::isValidFranchise((string) $value)) {
                            $fail('Enter a valid franchise sponsor ID.');
                        }
                    },
                ],
                'amount' => ['required', 'numeric', 'regex:/^\d{1,8}(\.\d{1,2})?$/', 'min:0.01'],
                'screenshot' => [
                    Rule::requiredIf(! filled($payment?->screenshot)),
                    'nullable',
                    'image',
                    'mimes:jpg,jpeg,png,webp',
                    'max:4096',
                ],
                'pay_mode' => ['required', Rule::in(array_keys(OrderPayment::MODES))],
                'remark' => ['nullable', 'string', 'max:500'],
            ], [
                'franchise_sponsor_id.required' => 'Enter the franchise sponsor ID.',
                'franchise_sponsor_id.max' => 'Enter a valid franchise sponsor ID.',
                'amount.required' => 'Enter the amount.',
                'amount.numeric' => 'Enter an amount.',
                'amount.regex' => 'Enter an amount with up to 2 decimal places.',
                'amount.min' => 'Enter an amount greater than zero.',
                'screenshot.required' => 'Upload a payment screenshot.',
                'screenshot.image' => 'Upload a JPG, PNG, or WebP image.',
                'screenshot.mimes' => 'Upload a JPG, PNG, or WebP image.',
                'screenshot.max' => 'The screenshot must be 4 MB or smaller.',
                'pay_mode.required' => 'Choose a pay mode.',
                'pay_mode.in' => 'Choose cash, Google Pay, PhonePe, or bank.',
                'remark.max' => 'The remark must be 500 characters or fewer.',
            ]);
        } catch (ValidationException $exception) {
            return back()
                ->withErrors($exception->errors())
                ->withInput()
                ->with('payment_order', $order->id);
        }

        $screenshot = $payment?->screenshot;

        if ($request->hasFile('screenshot')) {
            $screenshot = OrderPayment::storeImage($request->file('screenshot'));
        }

        $sponsor = User::findFranchise($data['franchise_sponsor_id']);

        $order->payment()->updateOrCreate(
            ['order_id' => $order->id],
            [
                'user_id' => $user->id,
                'franchise_sponsor_id' => filled($sponsor?->user_name)
                    ? $sponsor->user_name
                    : $data['franchise_sponsor_id'],
                'amount' => $data['amount'],
                'screenshot' => $screenshot,
                'pay_mode' => $data['pay_mode'],
                'remark' => $data['remark'] !== '' ? $data['remark'] : null,
            ],
        );

        return redirect()
            ->route('dashboard.section', 'order-history')
            ->with('status', 'Payment uploaded for '.$order->number.'.');
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $this->account($request);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone_number' => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s()]{7,20}$/'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:80'],
            'state' => ['nullable', 'string', 'max:80'],
            'zip_code' => ['nullable', 'string', 'max:20'],
        ]);

        $user->update($data);

        return redirect()
            ->route('dashboard.section', 'edit-profile')
            ->with('status', 'Profile saved.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $this->account($request)->update([
            'password' => $data['password'],
        ]);

        return redirect()
            ->route('dashboard.section', 'change-password')
            ->with('status', 'Password saved.');
    }

    public function storeWithdrawal(Request $request, IncomeWalletSummary $incomeWalletSummary): RedirectResponse
    {
        $user = $this->account($request);
        abort_unless(Schema::hasTable('withdrawals'), 503);

        $data = $request->validate([
            'amount' => ['required', 'numeric', 'regex:/^\d{1,8}(\.\d{1,2})?$/', 'min:'.Withdrawal::MIN_AMOUNT],
        ], [
            'amount.required' => 'Enter the withdrawal amount.',
            'amount.numeric' => 'Enter an amount.',
            'amount.regex' => 'Enter an amount with up to 2 decimal places.',
            'amount.min' => 'Minimum withdrawal is ₹500.00.',
        ]);

        $amount = round((float) $data['amount'], 2);

        DB::transaction(function () use ($user, $amount, $incomeWalletSummary): void {
            User::query()->whereKey($user->getKey())->lockForUpdate()->first();

            $available = Withdrawal::availableAmount((float) $incomeWalletSummary->forUser($user)['available']);

            if ($amount > $available) {
                throw ValidationException::withMessages([
                    'amount' => 'Enter an amount up to the withdrawal amount available.',
                ]);
            }

            $quote = Withdrawal::quote($amount);

            $user->withdrawals()->create([
                'amount' => $quote['amount'],
                'admin_charge' => $quote['admin_charge'],
                'tds' => $quote['tds'],
                'grand_amount' => $quote['grand_amount'],
                'status' => Withdrawal::STATUS_PENDING,
            ]);
        });

        return redirect()
            ->route('dashboard.section', 'withdrawal-list')
            ->with('status', 'Withdrawal request submitted.');
    }

    public function updateWallet(Request $request): RedirectResponse
    {
        $request->merge([
            'usdt_bep20' => $this->nullableText($request, 'usdt_bep20'),
            'bank_name' => $this->nullableText($request, 'bank_name'),
            'account_name' => $this->nullableText($request, 'account_name'),
            'account_number' => $this->nullableText($request, 'account_number'),
            'ifsc_code' => $this->nullableIfsc($request),
            'google_pay' => $this->nullableUpiOrMobile($request, 'google_pay'),
            'phonepe' => $this->nullableUpiOrMobile($request, 'phonepe'),
        ]);

        $data = $request->validate([
            'usdt_bep20' => ['nullable', 'string', 'regex:/^0x[a-fA-F0-9]{40}$/'],
            'bank_name' => ['nullable', 'string', 'max:120', 'required_with:account_name,account_number,ifsc_code'],
            'account_name' => ['nullable', 'string', 'max:120', 'required_with:bank_name,account_number,ifsc_code'],
            'account_number' => ['nullable', 'string', 'regex:/^[0-9]{6,20}$/', 'required_with:bank_name,account_name,ifsc_code'],
            'ifsc_code' => ['nullable', 'string', 'regex:/^[A-Z]{4}0[A-Z0-9]{6}$/', 'required_with:bank_name,account_name,account_number'],
            'google_pay' => ['nullable', 'string', 'max:255', 'regex:/^(?:[6-9]\d{9}|[A-Za-z0-9.\-_]{2,256}@[A-Za-z][A-Za-z0-9]{1,63})$/'],
            'phonepe' => ['nullable', 'string', 'max:255', 'regex:/^(?:[6-9]\d{9}|[A-Za-z0-9.\-_]{2,256}@[A-Za-z][A-Za-z0-9]{1,63})$/'],
        ], [
            'usdt_bep20.regex' => 'Enter a USDT BEP 20 address.',
            'bank_name.required_with' => 'Enter a bank name.',
            'account_name.required_with' => 'Enter an account name.',
            'account_number.required_with' => 'Enter an account number.',
            'account_number.regex' => 'Enter 6 to 20 digits.',
            'ifsc_code.required_with' => 'Enter an IFSC code.',
            'ifsc_code.regex' => 'Enter a valid IFSC code.',
            'google_pay.regex' => 'Enter a Google Pay UPI ID or a 10-digit mobile number.',
            'phonepe.regex' => 'Enter a PhonePe UPI ID or a 10-digit mobile number.',
        ]);

        $this->account($request)->update([
            'usdt_bep20' => $data['usdt_bep20'] ?? null,
            'bank_name' => $data['bank_name'] ?? null,
            'account_name' => $data['account_name'] ?? null,
            'account_number' => $data['account_number'] ?? null,
            'ifsc_code' => $data['ifsc_code'] ?? null,
            'google_pay' => $data['google_pay'] ?? null,
            'phonepe' => $data['phonepe'] ?? null,
        ]);

        return redirect()
            ->route('dashboard.section', 'update-wallet-address')
            ->with('status', 'Wallet and bank details saved.');
    }

    private function nullableText(Request $request, string $key): ?string
    {
        $value = trim($request->string($key)->toString());

        return $value === '' ? null : $value;
    }

    private function nullableIfsc(Request $request): ?string
    {
        $value = strtoupper(trim($request->string('ifsc_code')->toString()));

        return $value === '' ? null : $value;
    }

    private function nullableUpiOrMobile(Request $request, string $key): ?string
    {
        $value = trim($request->string($key)->toString());

        if ($value === '') {
            return null;
        }

        $compact = preg_replace('/[\s\-]/', '', $value) ?? $value;

        if (preg_match('/^(?:\+91|91)?([6-9]\d{9})$/', $compact, $matches) === 1) {
            return $matches[1];
        }

        return $value;
    }

    /**
     * @param  Collection<int, User>  $members
     * @return array<int, int>
     */
    private function downlineLevelCounts(Collection $members): array
    {
        $counts = array_fill(1, User::DOWNLINE_DEPTH, 0);

        foreach ($members as $member) {
            $level = (int) $member->getAttribute('downline_level');

            if (array_key_exists($level, $counts)) {
                $counts[$level]++;
            }
        }

        return $counts;
    }

    /**
     * @return array{currentBalance: float, availableAmount: float, minimumAmount: float, amount: float, fee: float, grandPayout: float}
     */
    private function withdrawalForm(User $user, IncomeWalletSummary $incomeWalletSummary): array
    {
        $currentBalance = round((float) $incomeWalletSummary->forUser($user)['available'], 2);
        $availableAmount = Withdrawal::availableAmount($currentBalance);
        $amount = old('amount');
        $quotedAmount = is_numeric($amount) ? (float) $amount : $availableAmount;
        $quote = Withdrawal::quote(max($quotedAmount, 0));

        return [
            'currentBalance' => $currentBalance,
            'availableAmount' => $availableAmount,
            'minimumAmount' => Withdrawal::MIN_AMOUNT,
            'amount' => $quote['amount'],
            'fee' => $quote['fee'],
            'grandPayout' => $quote['grand_amount'],
        ];
    }

    private function account(Request $request): User
    {
        $user = Impersonation::account($request);
        abort_unless($user instanceof User, 403);

        return $user;
    }

    /**
     * @return array{orders: LengthAwarePaginator<int, Order>, orderSearch: string, orderTotal: int}
     */
    private function orderHistory(Request $request, User $user): array
    {
        $search = trim($request->string('q')->toString());
        $orders = $user->orders()
            ->with(['items.product.category', 'payment'])
            ->when($search !== '', function ($query) use ($search): void {
                $like = '%'.addcslashes($search, '%_\\').'%';
                $query->where(function ($inner) use ($like): void {
                    $inner->where('number', 'like', $like)
                        ->orWhereHas('items', function ($items) use ($like): void {
                            $items->where('name', 'like', $like)
                                ->orWhere('sku', 'like', $like);
                        });
                });
            })
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return [
            'orders' => $orders,
            'orderSearch' => $search,
            'orderTotal' => $user->orders()->count(),
        ];
    }
}
