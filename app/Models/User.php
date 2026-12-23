<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Concerns\BelongsToCompany;
use App\Services\TemplateMailer;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['company_id', 'name', 'sponsor_name', 'position', 'a_match', 'user_name', 'user_role', 'is_franchise', 'is_committee', 'email', 'phone_number', 'address', 'city', 'state', 'zip_code', 'usdt_bep20', 'bank_name', 'account_name', 'account_number', 'ifsc_code', 'google_pay', 'phonepe', 'user_paid', 'activation_date', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use BelongsToCompany, HasFactory, Notifiable;

    public const DOWNLINE_DEPTH = 10;

    public const PAID = 1;

    public const UNPAID = 2;

    public const POSITION_LEFT = 1;

    public const POSITION_RIGHT = 2;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'activation_date' => 'date',
            'is_franchise' => 'boolean',
            'is_committee' => 'boolean',
            'position' => 'integer',
            'user_paid' => 'integer',
            'password' => 'hashed',
        ];
    }

    public function isPaid(): bool
    {
        return (int) $this->user_paid === self::PAID;
    }

    public function positionName(): string
    {
        return match ((int) $this->position) {
            self::POSITION_LEFT => 'Left',
            self::POSITION_RIGHT => 'Right',
            default => '',
        };
    }

    public function isFranchise(): bool
    {
        return (bool) $this->is_franchise;
    }

    public function isCommittee(): bool
    {
        return (bool) $this->is_committee;
    }

    /**
     * Mark the account paid the first time an order is approved.
     * A later approval leaves user_paid and activation_date as they are.
     */
    public function markPaidOnFirstApproval(): void
    {
        if ($this->isPaid()) {
            return;
        }

        $attributes = [
            'user_paid' => self::PAID,
        ];

        if ($this->activation_date === null) {
            $attributes['activation_date'] = now()->toDateString();
        }

        $this->update($attributes);
    }

    public function isSuperAdmin(): bool
    {
        return $this->user_role === 'super_admin';
    }

    /**
     * Accounts that belong to one company.
     *
     * @param  Builder<User>  $query
     * @return Builder<User>
     */
    public function scopeInCompany(Builder $query, ?int $companyId): Builder
    {
        if ($companyId === null) {
            return $query->whereNull('company_id');
        }

        return $query->where($query->qualifyColumn('company_id'), $companyId);
    }

    public function belongsToSameCompany(self $other): bool
    {
        return $this->company_id === $other->company_id;
    }

    public static function isValidSponsor(string $sponsorName): bool
    {
        return static::findSponsor($sponsorName) instanceof self;
    }

    public static function isValidFranchise(string $sponsorName): bool
    {
        return static::findFranchise($sponsorName) instanceof self;
    }

    public static function findFranchise(string $sponsorName): ?self
    {
        $sponsor = static::findSponsor($sponsorName);

        if (! $sponsor instanceof self || ! $sponsor->isFranchise()) {
            return null;
        }

        return $sponsor;
    }

    public static function findSponsor(string $sponsorName): ?self
    {
        $sponsorName = mb_strtolower(trim($sponsorName));

        if ($sponsorName === '') {
            return null;
        }

        $byUsername = static::query()
            ->whereRaw('LOWER(user_name) = ?', [$sponsorName])
            ->first();

        if ($byUsername instanceof self) {
            return $byUsername;
        }

        return static::query()
            ->whereRaw('LOWER(name) = ?', [$sponsorName])
            ->first();
    }

    public static function sponsorFullName(string $sponsorName): ?string
    {
        $sponsorName = mb_strtolower(trim($sponsorName));

        if ($sponsorName === '') {
            return null;
        }

        $byUsername = static::query()
            ->whereRaw('LOWER(user_name) = ?', [$sponsorName])
            ->value('name');

        if (is_string($byUsername) && $byUsername !== '') {
            return $byUsername;
        }

        $byName = static::query()
            ->whereRaw('LOWER(name) = ?', [$sponsorName])
            ->value('name');

        return is_string($byName) && $byName !== '' ? $byName : null;
    }

    /**
     * The account stored as this member's sponsor, matched by user ID or name.
     */
    public function sponsor(): ?self
    {
        $sponsorName = mb_strtolower(trim((string) $this->sponsor_name));

        if ($sponsorName === '') {
            return null;
        }

        $byUsername = static::query()
            ->whereKeyNot($this->getKey())
            ->whereRaw('LOWER(user_name) = ?', [$sponsorName])
            ->first();

        if ($byUsername instanceof self) {
            return $byUsername;
        }

        return static::query()
            ->whereKeyNot($this->getKey())
            ->whereRaw('LOWER(name) = ?', [$sponsorName])
            ->orderBy('id')
            ->first();
    }

    /**
     * Build a username from a company shortcode plus a random 6-digit number.
     * The website company is used when one is passed. Otherwise the first active company is used, then GS.
     */
    public static function generateUserName(?Company $company = null): string
    {
        $shortcode = $company?->shortcode;

        if ($company === null) {
            $shortcode = Company::query()
                ->where('is_active', true)
                ->whereNotNull('shortcode')
                ->where('shortcode', '!=', '')
                ->orderBy('id')
                ->value('shortcode');
        }

        $shortcode = is_string($shortcode) ? trim($shortcode) : '';
        $prefix = $shortcode !== '' ? strtoupper($shortcode) : 'GS';

        do {
            $userName = $prefix.str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        } while (static::query()->where('user_name', $userName)->exists());

        return $userName;
    }

    /**
     * @return HasMany<Order, $this>
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * One row for each package this member qualifies for.
     *
     * @return HasMany<UserPackageQualification, $this>
     */
    public function packageQualifications(): HasMany
    {
        return $this->hasMany(UserPackageQualification::class);
    }

    /**
     * @return HasMany<CommitteeHistory, $this>
     */
    public function committeeHistories(): HasMany
    {
        return $this->hasMany(CommitteeHistory::class);
    }

    /**
     * BV from this member's paid or confirmed orders.
     */
    public function currentBv(): float
    {
        return round((float) $this->orders()->whereIn('status', Order::BV_STATUSES)->sum('total_bv'), 2);
    }

    /**
     * Paid or confirmed product BV from members who joined directly under this account.
     */
    public function directSellingBv(): float
    {
        $keys = $this->sponsorMatchKeys();

        if ($keys === []) {
            return 0.0;
        }

        $placeholders = implode(', ', array_fill(0, count($keys), '?'));

        return round((float) Order::query()
            ->whereIn('status', Order::BV_STATUSES)
            ->whereHas('user', function (Builder $query) use ($keys, $placeholders): void {
                $query->whereKeyNot($this->getKey())
                    ->whereRaw('LOWER(sponsor_name) IN ('.$placeholders.')', $keys);
            })
            ->sum('total_bv'), 2);
    }

    /**
     * Confirmed orders from members who joined directly under this account.
     *
     * @return Builder<Order>
     */
    public function directMemberDcbOrders(): Builder
    {
        $keys = $this->sponsorMatchKeys();
        $query = Order::query()
            ->with('user')
            ->where('status', 'confirmed')
            ->latest('id');

        if ($keys === []) {
            return $query->whereRaw('0 = 1');
        }

        $placeholders = implode(', ', array_fill(0, count($keys), '?'));

        return $query->whereHas('user', function (Builder $query) use ($keys, $placeholders): void {
            $query->whereKeyNot($this->getKey())
                ->whereRaw('LOWER(sponsor_name) IN ('.$placeholders.')', $keys);
        });
    }

    /**
     * Confirmed order DCB from members who joined directly under this account.
     */
    public function directMemberDcb(): float
    {
        return round((float) $this->directMemberDcbOrders()->sum('total_dcb'), 2);
    }

    /**
     * Paid or confirmed order BV for a team-list row.
     */
    public function formattedSelfInvestment(): string
    {
        return number_format((float) $this->getAttribute('self_investment'), 2);
    }

    /**
     * @return HasMany<Income, $this>
     */
    public function incomes(): HasMany
    {
        return $this->hasMany(Income::class);
    }

    /**
     * Level income credited to this member.
     *
     * @return HasMany<LevelIncomeHistory, $this>
     */
    public function levelIncomeHistories(): HasMany
    {
        return $this->hasMany(LevelIncomeHistory::class);
    }

    /**
     * Auto pool seats held by this member.
     *
     * @return HasMany<UserAutoPoolTree, $this>
     */
    public function autoPoolTrees(): HasMany
    {
        return $this->hasMany(UserAutoPoolTree::class);
    }

    /**
     * Auto pool side lists for this member. The same member can have more than one row.
     *
     * @return HasMany<UserAutoPoolMemberList, $this>
     */
    public function autoPoolMemberLists(): HasMany
    {
        return $this->hasMany(UserAutoPoolMemberList::class);
    }

    /**
     * @return HasMany<WalletEntry, $this>
     */
    public function walletEntries(): HasMany
    {
        return $this->hasMany(WalletEntry::class);
    }

    /**
     * Daily matching closings recorded for this member.
     *
     * @return HasMany<UserMatchingDailyClosing, $this>
     */
    public function matchingDailyClosings(): HasMany
    {
        return $this->hasMany(UserMatchingDailyClosing::class);
    }

    /**
     * Withdrawal requests made by this member.
     *
     * @return HasMany<Withdrawal, $this>
     */
    public function withdrawals(): HasMany
    {
        return $this->hasMany(Withdrawal::class);
    }

    /**
     * Members who joined directly under this account.
     *
     * @return Collection<int, static>
     */
    public function directMembers(): Collection
    {
        return $this->membersSponsoredBy($this->sponsorMatchKeys())
            ->reject(fn (self $member): bool => $member->is($this))
            ->values();
    }

    /**
     * Members in this account's downline, from direct referrals through the given depth.
     * Each member has downline_level set, where 1 is a direct member.
     *
     * @return Collection<int, static>
     */
    public function downlineMembers(int $depth = self::DOWNLINE_DEPTH): Collection
    {
        $members = new Collection;
        /** @var array<int, true> $seen */
        $seen = [(int) $this->getKey() => true];
        $keys = $this->sponsorMatchKeys();

        for ($level = 1; $level <= $depth && $keys !== []; $level++) {
            $levelMembers = $this->membersSponsoredBy($keys)
                ->reject(fn (self $member): bool => isset($seen[(int) $member->getKey()]))
                ->values();

            if ($levelMembers->isEmpty()) {
                break;
            }

            $nextKeys = [];

            foreach ($levelMembers as $member) {
                $seen[(int) $member->getKey()] = true;
                $member->setAttribute('downline_level', $level);
                $members->push($member);

                foreach ($member->sponsorMatchKeys() as $key) {
                    $nextKeys[$key] = $key;
                }
            }

            $keys = array_values($nextKeys);
        }

        return $members;
    }

    /**
     * Members on one binary leg. Level 1 is a direct member placed on that side.
     * Everyone they sponsor stays on the same leg.
     *
     * @return Collection<int, static>
     */
    public function legMembers(int $position, int $depth = self::DOWNLINE_DEPTH): Collection
    {
        $members = new Collection;
        /** @var array<int, true> $seen */
        $seen = [(int) $this->getKey() => true];
        $keys = [];

        foreach ($this->directMembers() as $member) {
            if ((int) $member->position !== $position || isset($seen[(int) $member->getKey()])) {
                continue;
            }

            $seen[(int) $member->getKey()] = true;
            $member->setAttribute('downline_level', 1);
            $members->push($member);

            foreach ($member->sponsorMatchKeys() as $key) {
                $keys[$key] = $key;
            }
        }

        for ($level = 2; $level <= $depth && $keys !== []; $level++) {
            $levelMembers = $this->membersSponsoredBy(array_values($keys))
                ->reject(fn (self $member): bool => isset($seen[(int) $member->getKey()]))
                ->values();

            if ($levelMembers->isEmpty()) {
                break;
            }

            $nextKeys = [];

            foreach ($levelMembers as $member) {
                $seen[(int) $member->getKey()] = true;
                $member->setAttribute('downline_level', $level);
                $members->push($member);

                foreach ($member->sponsorMatchKeys() as $key) {
                    $nextKeys[$key] = $key;
                }
            }

            $keys = $nextKeys;
        }

        return $members;
    }

    /**
     * Members stored for one side in user_matching_binaryabtree.
     * Left reads user_leftlist and right reads user_rightlist. Ids are stored as 1,2,3.
     *
     * @return Collection<int, static>
     */
    public function binaryTeamMembers(int $position): Collection
    {
        $column = match ($position) {
            self::POSITION_LEFT => 'user_leftlist',
            self::POSITION_RIGHT => 'user_rightlist',
            default => null,
        };

        if ($column === null) {
            return new Collection;
        }

        $team = UserMatchingBinaryAbTree::query()
            ->where('user_id', $this->getKey())
            ->first();

        if (! $team instanceof UserMatchingBinaryAbTree) {
            return new Collection;
        }

        $ids = $team->memberIds($column);

        if ($ids === []) {
            return new Collection;
        }

        $members = static::query()
            ->withSum(['orders as self_investment' => function (Builder $query): void {
                $query->whereIn('status', Order::BV_STATUSES);
            }], 'total_bv')
            ->whereIn('id', $ids)
            ->get()
            ->keyBy(fn (self $member): int => (int) $member->getKey());

        $ordered = new Collection;

        foreach ($ids as $id) {
            $member = $members->get($id);

            if ($member instanceof self) {
                $ordered->push($member);
            }
        }

        return $ordered;
    }

    /**
     * This member, with the left and right members under them.
     * Depth counts this member as level 1.
     *
     * @return array{user: static, side: string|null, left: list<array>, right: list<array>}
     */
    public function matchingTree(int $depth = 3): array
    {
        return $this->matchingNode($depth, null);
    }

    /**
     * @return array{user: static, side: string|null, left: list<array>, right: list<array>}
     */
    private function matchingNode(int $depth, ?string $side): array
    {
        $node = [
            'user' => $this,
            'side' => $side,
            'left' => [],
            'right' => [],
        ];

        if ($depth <= 1) {
            return $node;
        }

        foreach ($this->directMembers() as $member) {
            $childSide = match ((int) $member->position) {
                self::POSITION_LEFT => 'left',
                self::POSITION_RIGHT => 'right',
                default => null,
            };

            if ($childSide === null) {
                continue;
            }

            $node[$childSide][] = $member->matchingNode($depth - 1, $childSide);
        }

        return $node;
    }

    /**
     * Names and usernames that a new member can store as sponsor_name.
     *
     * @return list<string>
     */
    private function sponsorMatchKeys(): array
    {
        return collect([$this->name, $this->user_name])
            ->filter(fn (mixed $name): bool => filled($name))
            ->map(fn (mixed $name): string => mb_strtolower(trim((string) $name)))
            ->unique()
            ->values()
            ->all();
    }

    /**
     * @param  list<string>  $keys
     * @return Collection<int, static>
     */
    private function membersSponsoredBy(array $keys): Collection
    {
        if ($keys === []) {
            return new Collection;
        }

        $placeholders = implode(', ', array_fill(0, count($keys), '?'));

        return static::query()
            ->withSum(['orders as self_investment' => function (Builder $query): void {
                $query->whereIn('status', Order::BV_STATUSES);
            }], 'total_bv')
            ->whereRaw('LOWER(sponsor_name) IN ('.$placeholders.')', $keys)
            ->orderBy('id')
            ->get();
    }

    public function sendPasswordResetNotification($token): void
    {
        $url = url(route('password.reset', [
            'token' => $token,
            'email' => $this->getEmailForPasswordReset(),
        ], false));

        if (config('mail.default') === 'log') {
            session()->flash('reset_url', $url);
        }

        app(TemplateMailer::class)->send($this, EmailTemplate::FORGOT_PASSWORD, [
            '{reset_url}' => $url,
        ]);
    }
}
