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
     * A sponsor seat is updated first. The member's own seats are inserted after that update.
     */
    public static function placeQualified(): int
    {
        return DB::transaction(function (): int {
            $entered = 0;

            do {
                $pending = UserPackageQualification::query()
                    ->with(['user', 'package'])
                    ->where('is_qualified', 1)
                    ->where('status', '0')
                    ->orderBy('qualified_at', 'asc')
                    ->get();
                $placed = 0;

                foreach ($pending as $qualification) {
                    if (static::enterQualification($qualification)) {
                        $placed++;
                    }
                }

                $entered += $placed;
            } while ($placed > 0);

            return $entered;
        });
    }

    /**
     * Seat one member: is_qualified = 1 and status = '0', earliest qualified_at who can take an open seat.
     * tree_id is updated before that member's rows are inserted.
     */
    public static function placeNextQualified(): int
    {
        return DB::transaction(function (): int {
            $pending = UserPackageQualification::query()
                ->with(['user', 'package'])
                ->where('is_qualified', 1)
                ->where('status', '0')
                ->orderBy('qualified_at', 'asc')
                ->lockForUpdate()
                ->get();

            foreach ($pending as $qualification) {
                if (static::enterQualification($qualification)) {
                    return 1;
                }
            }

            return 0;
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
            $sponsor = $user->sponsor();

            if ($sponsor instanceof User && ! $sponsor->is($user) && ! static::occupySponsorSeat($user, $pool)) {
                return false;
            }

            $seat = static::openSeats($user, $pool);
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
     * Update the sponsor's open seat on this member's side. A filled seat spills down that side.
     */
    private static function occupySponsorSeat(User $user, int $pool): bool
    {
        $sponsor = $user->sponsor();

        if (! $sponsor instanceof User || $sponsor->is($user)) {
            return false;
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
                return false;
            }

            if ((int) $slot->tree_id === self::TREE_NONE) {
                $updated = static::query()
                    ->whereKey($slot->getKey())
                    ->where('tree_id', self::TREE_NONE)
                    ->update(['tree_id' => $user->getKey()]);

                if ($updated === 1) {
                    return true;
                }

                continue;
            }

            $holderId = (int) $slot->tree_id;
        }

        return false;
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
