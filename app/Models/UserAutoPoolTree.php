<?php

namespace App\Models;

use Database\Factories\UserAutoPoolTreeFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class UserAutoPoolTree extends Model
{
    /** @use HasFactory<UserAutoPoolTreeFactory> */
    use HasFactory;

    public const TREE_NONE = 0;

    public const POSITION_ONE = 1;

    public const POSITION_TWO = 2;

    public const POOL_SILVER = 1;

    public const POOL_GOLD = 2;

    public const POOL_DIAMOND = 3;

    /**
     * @var list<int>
     */
    public const POOLS = [
        self::POOL_SILVER,
        self::POOL_GOLD,
        self::POOL_DIAMOND,
    ];

    protected $table = 'user_auto_pool_tree';

    protected $fillable = [
        'user_id',
        'tree_id',
        'position',
        'pool_type',
    ];

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'tree_id' => self::TREE_NONE,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tree_id' => 'integer',
            'position' => 'integer',
            'pool_type' => 'integer',
        ];
    }

    /**
     * 1 is silver, 2 is gold, and 3 is diamond. A slug such as silver is accepted.
     */
    public static function normalizePool(string|int|null $pool): ?int
    {
        if ($pool === null || $pool === '') {
            return null;
        }

        if (is_int($pool) || (is_string($pool) && ctype_digit($pool))) {
            $id = (int) $pool;

            return in_array($id, self::POOLS, true) ? $id : null;
        }

        return match (strtolower(trim((string) $pool))) {
            'silver' => self::POOL_SILVER,
            'gold' => self::POOL_GOLD,
            'diamond', 'daimond' => self::POOL_DIAMOND,
            default => null,
        };
    }

    /**
     * Member who holds this seat.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Member sitting in this seat. tree_id 0 means the seat is available.
     *
     * @return BelongsTo<User, $this>
     */
    public function tree(): BelongsTo
    {
        return $this->belongsTo(User::class, 'tree_id');
    }

    public function poolLabel(): string
    {
        return match ((int) $this->pool_type) {
            self::POOL_SILVER => 'Silver',
            self::POOL_GOLD => 'Gold',
            self::POOL_DIAMOND => 'Diamond',
            default => (string) $this->pool_type,
        };
    }

    /**
     * Place every qualified member whose qualification status is 0.
     * Earlier qualified_at dates are seated first. Left is position 1 and right is position 2, matching the member's place under their sponsor. A filled side spills down that same side.
     */
    public static function placeQualified(): int
    {
        return DB::transaction(function (): int {
            $pending = UserPackageQualification::query()
                ->with(['user', 'package'])
                ->where('is_qualified', 1)
                ->where('status', '0')
                ->orderBy('qualified_at', 'asc')
                ->get();
            $entered = 0;

            foreach ($pending as $qualification) {
                if (static::enterQualification($qualification)) {
                    $entered++;
                }
            }

            return $entered;
        });
    }

    /**
     * Seat one row: is_qualified = 1 and status = '0', earliest qualified_at, limit 1.
     */
    public static function placeNextQualified(): int
    {
        return DB::transaction(function (): int {
            $qualification = UserPackageQualification::query()
                ->with(['user', 'package'])
                ->where('is_qualified', 1)
                ->where('status', '0')
                ->orderBy('qualified_at', 'asc')
                ->limit(1)
                ->lockForUpdate()
                ->first();

            if (! $qualification instanceof UserPackageQualification) {
                return 0;
            }

            return static::enterQualification($qualification) ? 1 : 0;
        });
    }

    /**
     * Seat this qualification and record that seat on the qualification row.
     */
    private static function enterQualification(UserPackageQualification $qualification): bool
    {
        $user = $qualification->user;
        $package = $qualification->package;

        if (! $user instanceof User || ! $package instanceof Package) {
            return false;
        }

        $pool = $package->poolType();

        if ($pool === null) {
            return false;
        }

        $seat = static::query()
            ->where('user_id', $user->getKey())
            ->where('pool_type', $pool)
            ->orderBy('position')
            ->orderBy('id')
            ->first();

        if (! $seat instanceof self) {
            static::occupySponsorSeat($user, $pool);
            $seat = static::openSeats($user, $pool);
            static::attachWaitingDownline($user, $pool);
        }

        $qualification->update([
            'auto_pool_tree_id' => $seat->getKey(),
            'status' => UserPackageQualification::STATUS_ENTERED,
        ]);

        return true;
    }

    /**
     * Left and right seats for this member. tree_id 0 means the seat is available.
     */
    private static function openSeats(User $user, int $pool): self
    {
        $left = static::query()->create([
            'user_id' => $user->getKey(),
            'tree_id' => self::TREE_NONE,
            'position' => self::POSITION_ONE,
            'pool_type' => $pool,
        ]);
        static::query()->create([
            'user_id' => $user->getKey(),
            'tree_id' => self::TREE_NONE,
            'position' => self::POSITION_TWO,
            'pool_type' => $pool,
        ]);

        return $left;
    }

    /**
     * Put this member in the sponsor's open seat on their side. A filled seat spills down that side.
     */
    private static function occupySponsorSeat(User $user, int $pool): void
    {
        $sponsor = $user->sponsor();

        if (! $sponsor instanceof User || $sponsor->is($user)) {
            return;
        }

        $side = strtolower((string) $user->position) === 'right'
            ? self::POSITION_TWO
            : self::POSITION_ONE;
        $holderId = (int) $sponsor->getKey();
        $seen = [];

        while (! isset($seen[$holderId])) {
            $seen[$holderId] = true;
            $slot = static::query()
                ->where('user_id', $holderId)
                ->where('pool_type', $pool)
                ->where('position', $side)
                ->orderBy('id')
                ->first();

            if (! $slot instanceof self) {
                return;
            }

            if ((int) $slot->tree_id === self::TREE_NONE) {
                $slot->update(['tree_id' => $user->getKey()]);

                return;
            }

            $holderId = (int) $slot->tree_id;
        }
    }

    /**
     * Members already in this pool who joined under this sponsor, but found no seat because the sponsor was not seated yet.
     */
    private static function attachWaitingDownline(User $user, int $pool): void
    {
        $names = array_values(array_unique(array_filter([
            mb_strtolower(trim((string) $user->user_name)),
            mb_strtolower(trim((string) $user->name)),
        ], fn (string $name): bool => $name !== '')));

        if ($names === []) {
            return;
        }

        $children = User::query()
            ->whereKeyNot($user->getKey())
            ->where(function ($query) use ($names): void {
                foreach ($names as $name) {
                    $query->orWhereRaw('LOWER(sponsor_name) = ?', [$name]);
                }
            })
            ->get();

        if ($children->isEmpty()) {
            return;
        }

        $alreadySeated = static::query()
            ->where('pool_type', $pool)
            ->where('tree_id', '!=', self::TREE_NONE)
            ->pluck('tree_id')
            ->map(fn (mixed $id): int => (int) $id)
            ->all();
        $waitingIds = $children
            ->filter(function (User $child) use ($pool, $alreadySeated): bool {
                if (in_array((int) $child->getKey(), $alreadySeated, true)) {
                    return false;
                }

                return static::query()
                    ->where('user_id', $child->getKey())
                    ->where('pool_type', $pool)
                    ->exists();
            })
            ->map(fn (User $child): int => (int) $child->getKey())
            ->all();

        if ($waitingIds === []) {
            return;
        }

        $seen = [];
        $qualifications = UserPackageQualification::query()
            ->with(['user', 'package'])
            ->whereIn('user_id', $waitingIds)
            ->where('is_qualified', 1)
            ->orderBy('qualified_at')
            ->orderBy('id')
            ->get();

        foreach ($qualifications as $qualification) {
            $child = $qualification->user;

            if (! $child instanceof User || isset($seen[$child->getKey()])) {
                continue;
            }

            if ($qualification->package?->poolType() !== $pool) {
                continue;
            }

            $seen[$child->getKey()] = true;
            static::occupySponsorSeat($child, $pool);
        }
    }

    /**
     * Three levels of this member's 2x matrix.
     * The member is the top seat when they hold one. Each seat has a left place and a right place.
     *
     * @return array{user: User|null, children: list<array{user: User|null, children: list<array{user: User|null, children: array<int, mixed>}>}>}
     */
    public static function matrixUnder(User $member, string|int $pool): array
    {
        $poolId = self::normalizePool($pool);

        if ($poolId === null) {
            return [
                'user' => null,
                'children' => [
                    static::emptyMatrix(1),
                    static::emptyMatrix(1),
                ],
            ];
        }

        $hasSeat = static::query()
            ->where('user_id', $member->getKey())
            ->where('pool_type', $poolId)
            ->exists();
        $direct = static::seatsUnder((int) $member->getKey(), $poolId);
        $childIds = collect($direct)
            ->map(fn (?self $seat): int => $seat instanceof self ? (int) $seat->tree_id : self::TREE_NONE)
            ->filter(fn (int $id): bool => $id !== self::TREE_NONE && $id !== (int) $member->getKey())
            ->unique()
            ->values();
        $grandchildren = $childIds->isEmpty()
            ? collect()
            : static::query()
                ->with('tree')
                ->where('pool_type', $poolId)
                ->whereIn('user_id', $childIds->all())
                ->orderBy('id')
                ->get()
                ->groupBy(fn (self $seat): int => (int) $seat->user_id);

        return [
            'user' => $hasSeat ? $member : null,
            'children' => [
                static::matrixBranch($direct[self::POSITION_ONE] ?? null, $member, $grandchildren),
                static::matrixBranch($direct[self::POSITION_TWO] ?? null, $member, $grandchildren),
            ],
        ];
    }

    /**
     * @param  Collection<int, Collection<int, self>>  $grandchildren
     * @return array{user: User|null, children: list<array{user: User|null, children: array<int, mixed>}>}
     */
    private static function matrixBranch(?self $seat, User $member, Collection $grandchildren): array
    {
        $child = static::occupant($seat);

        if (! $child instanceof User || $child->is($member)) {
            return static::emptyMatrix(1);
        }

        $kids = $grandchildren
            ->get((int) $child->getKey(), collect())
            ->unique('position')
            ->keyBy('position');

        return [
            'user' => $child,
            'children' => [
                static::matrixLeaf($kids->get(self::POSITION_ONE)),
                static::matrixLeaf($kids->get(self::POSITION_TWO)),
            ],
        ];
    }

    /**
     * @return array{user: User|null, children: array<int, mixed>}
     */
    private static function matrixLeaf(?self $seat): array
    {
        return [
            'user' => static::occupant($seat),
            'children' => [],
        ];
    }

    private static function occupant(?self $seat): ?User
    {
        if (! $seat instanceof self || (int) $seat->tree_id === self::TREE_NONE) {
            return null;
        }

        $user = $seat->tree;

        return $user instanceof User ? $user : null;
    }

    /**
     * @return array{user: null, children: list<array<string, mixed>>|array<int, mixed>}
     */
    private static function emptyMatrix(int $depth): array
    {
        $children = [];

        if ($depth > 0) {
            $children = [
                static::emptyMatrix($depth - 1),
                static::emptyMatrix($depth - 1),
            ];
        }

        return [
            'user' => null,
            'children' => $children,
        ];
    }

    /**
     * First seat in each of the two places under a parent.
     *
     * @return array<int, self|null>
     */
    private static function seatsUnder(int $parentId, int $pool): array
    {
        if ($parentId === self::TREE_NONE) {
            return [
                self::POSITION_ONE => null,
                self::POSITION_TWO => null,
            ];
        }

        $rows = static::query()
            ->with('tree')
            ->where('pool_type', $pool)
            ->where('user_id', $parentId)
            ->orderBy('id')
            ->get()
            ->unique('position')
            ->keyBy('position');

        return [
            self::POSITION_ONE => $rows->get(self::POSITION_ONE),
            self::POSITION_TWO => $rows->get(self::POSITION_TWO),
        ];
    }
}
