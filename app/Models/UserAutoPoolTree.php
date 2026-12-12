<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCompany;
use Database\Factories\UserAutoPoolTreeFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class UserAutoPoolTree extends Model
{
    /** @use HasFactory<UserAutoPoolTreeFactory> */
    use BelongsToCompany, HasFactory;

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
        'company_id',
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
     * Fill the first open seat under the sponsor: left, then right, then the same order one level down.
     */
    private static function occupySponsorSeat(User $user, int $pool): bool
    {
        $sponsor = $user->sponsor();

        if (! $sponsor instanceof User || $sponsor->is($user)) {
            return false;
        }

        $sponsorId = (int) $sponsor->getKey();
        /** @var list<int> $queue */
        $queue = [$sponsorId];
        $seen = [];

        while ($queue !== []) {
            $holderId = array_shift($queue);

            if (isset($seen[$holderId])) {
                continue;
            }

            $seen[$holderId] = true;
            $slots = static::query()
                ->where('user_id', $holderId)
                ->where('pool_type', $pool)
                ->orderBy('position')
                ->orderBy('id')
                ->get()
                ->unique('position')
                ->keyBy('position');

            if ($slots->isEmpty()) {
                if ($holderId === $sponsorId) {
                    return false;
                }

                continue;
            }

            $deeper = [];

            foreach ([self::POSITION_ONE, self::POSITION_TWO] as $position) {
                $slot = $slots->get($position);

                if (! $slot instanceof self) {
                    continue;
                }

                if ((int) $slot->tree_id === self::TREE_NONE) {
                    $updated = static::query()
                        ->whereKey($slot->getKey())
                        ->where('tree_id', self::TREE_NONE)
                        ->update(['tree_id' => $user->getKey()]);

                    if ($updated === 1) {
                        return true;
                    }

                    $slot = static::query()->find($slot->getKey());
                }

                if (! $slot instanceof self) {
                    continue;
                }

                $occupantId = (int) $slot->tree_id;

                if ($occupantId !== self::TREE_NONE && ! isset($seen[$occupantId])) {
                    $deeper[] = $occupantId;
                }
            }

            foreach ($deeper as $occupantId) {
                $queue[] = $occupantId;
            }
        }

        return false;
    }

    /**
     * This member's pool tree from user_auto_pool_tree.
     * Each stored seat is a branch. tree_id 0 is an open seat. A filled seat continues to that member's seats.
     *
     * @return array{user: User|null, available: bool, children: list<array<string, mixed>>}
     */
    public static function matrixUnder(User $member, string|int $pool): array
    {
        $poolId = self::normalizePool($pool);

        if ($poolId === null) {
            return [
                'user' => null,
                'available' => false,
                'children' => [],
            ];
        }

        $rows = static::seatsByOwner($poolId);

        if (! $rows->has((int) $member->getKey())) {
            return [
                'user' => null,
                'available' => false,
                'children' => [],
            ];
        }

        return static::matrixNode($member, $rows, []);
    }

    /**
     * Every root tree in one pool. A root owns seats and is not sitting in another member's seat.
     * $levels is the number of rows shown, including the top member.
     *
     * @return list<array{user: User|null, available: bool, children: list<array<string, mixed>>}>
     */
    public static function matricesForPool(string|int $pool, int $levels = 3): array
    {
        $poolId = self::normalizePool($pool);

        if ($poolId === null) {
            return [];
        }

        $rows = static::seatsByOwner($poolId);

        if ($rows->isEmpty()) {
            return [];
        }

        $occupied = $rows->flatten(1)
            ->map(fn (self $seat): int => (int) $seat->tree_id)
            ->filter(fn (int $id): bool => $id !== self::TREE_NONE)
            ->flip();
        $roots = $rows
            ->map(fn (Collection $seats, int|string $userId): array => [
                'user_id' => (int) $userId,
                'first_id' => (int) $seats->min('id'),
            ])
            ->reject(fn (array $root): bool => $occupied->has($root['user_id']))
            ->sortBy('first_id')
            ->pluck('user_id');
        $users = User::query()->whereIn('id', $roots->all())->get()->keyBy('id');
        $trees = [];

        foreach ($roots as $rootId) {
            $user = $users->get($rootId);

            if ($user instanceof User) {
                $trees[] = static::matrixNode($user, $rows, [], $levels);
            }
        }

        return $trees;
    }

    /**
     * @return Collection<int, Collection<int, self>>
     */
    private static function seatsByOwner(int $poolId): Collection
    {
        return static::query()
            ->with('tree')
            ->where('pool_type', $poolId)
            ->orderBy('position')
            ->orderBy('id')
            ->get()
            ->groupBy(fn (self $seat): int => (int) $seat->user_id);
    }

    /**
     * @param  Collection<int, Collection<int, self>>  $rows
     * @param  array<int, true>  $seen
     * @return array{user: User|null, available: bool, children: list<array<string, mixed>>}
     */
    private static function matrixNode(User $member, Collection $rows, array $seen, ?int $levels = null): array
    {
        $ownerId = (int) $member->getKey();

        if (isset($seen[$ownerId]) || ! $rows->has($ownerId) || ($levels !== null && $levels <= 1)) {
            return [
                'user' => $member,
                'available' => false,
                'children' => [],
            ];
        }

        $seen[$ownerId] = true;
        $seats = $rows->get($ownerId, collect())->unique('position')->keyBy('position');
        $children = [];
        $childLevels = $levels === null ? null : $levels - 1;

        foreach ([self::POSITION_ONE, self::POSITION_TWO] as $position) {
            $seat = $seats->get($position);
            $occupant = $seat instanceof self ? static::occupant($seat) : null;
            $children[] = $occupant instanceof User
                ? static::matrixNode($occupant, $rows, $seen, $childLevels)
                : [
                    'user' => null,
                    'available' => true,
                    'children' => [],
                ];
        }

        return [
            'user' => $member,
            'available' => false,
            'children' => $children,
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
}
