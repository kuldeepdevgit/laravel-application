<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCompany;
use Database\Factories\UserAutoPoolMemberListFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class UserAutoPoolMemberList extends Model
{
    /** @use HasFactory<UserAutoPoolMemberListFactory> */
    use BelongsToCompany, HasFactory;

    protected $table = 'user_auto_pool_member_list';

    protected $fillable = [
        'company_id',
        'user_id',
        'left_side_member',
        'right_side_member',
        'pool_type',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'pool_type' => 'integer',
        ];
    }

    /**
     * Member who owns this side list.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function poolLabel(): string
    {
        return match ((int) $this->pool_type) {
            UserAutoPoolTree::POOL_SILVER => 'Silver',
            UserAutoPoolTree::POOL_GOLD => 'Gold',
            UserAutoPoolTree::POOL_DIAMOND => 'Diamond',
            default => (string) $this->pool_type,
        };
    }

    /**
     * Member totals stored on this account's auto pool lists.
     * Each side is a comma-separated id list such as 1,2,3. The same id is counted once per side.
     *
     * @return array<int, array{left: int, right: int}>
     */
    public static function sideMemberCounts(User $user): array
    {
        $ids = [];

        foreach (UserAutoPoolTree::POOLS as $pool) {
            $ids[$pool] = [
                'left' => [],
                'right' => [],
            ];
        }

        $lists = static::query()
            ->where('user_id', $user->getKey())
            ->get(['pool_type', 'left_side_member', 'right_side_member']);

        foreach ($lists as $list) {
            $pool = (int) $list->pool_type;

            if (! isset($ids[$pool])) {
                continue;
            }

            foreach (static::memberIds($list->left_side_member) as $memberId) {
                $ids[$pool]['left'][$memberId] = true;
            }

            foreach (static::memberIds($list->right_side_member) as $memberId) {
                $ids[$pool]['right'][$memberId] = true;
            }
        }

        $counts = [];

        foreach (UserAutoPoolTree::POOLS as $pool) {
            $counts[$pool] = [
                'left' => count($ids[$pool]['left']),
                'right' => count($ids[$pool]['right']),
            ];
        }

        return $counts;
    }

    /**
     * @return list<int>
     */
    private static function memberIds(?string $value): array
    {
        if (blank($value)) {
            return [];
        }

        $ids = [];

        foreach (explode(',', $value) as $part) {
            $memberId = (int) trim($part);

            if ($memberId > 0) {
                $ids[] = $memberId;
            }
        }

        return $ids;
    }

    /**
     * Paid and confirmed order BV on the left and right of each pool.
     * Sides are walked from the live 2x matrix, the same way a new member-list row is filled.
     *
     * @return array<int, array{left: float, right: float}>
     */
    public static function sideBusinessVolumes(User $user): array
    {
        $ownerId = (int) $user->getKey();
        $byPool = UserAutoPoolTree::query()
            ->orderBy('position')
            ->orderBy('id')
            ->get()
            ->groupBy(fn (UserAutoPoolTree $seat): int => (int) $seat->pool_type)
            ->map(fn (Collection $seats): Collection => $seats->groupBy(
                fn (UserAutoPoolTree $seat): int => (int) $seat->user_id,
            ));
        $sides = [];
        $memberIds = [];

        foreach (UserAutoPoolTree::POOLS as $pool) {
            $seats = $byPool->get($pool, collect());
            $seen = [];
            $left = $seats->has($ownerId)
                ? static::sideMemberIds($ownerId, UserAutoPoolTree::POSITION_ONE, $seats, $seen)
                : [];
            $right = $seats->has($ownerId)
                ? static::sideMemberIds($ownerId, UserAutoPoolTree::POSITION_TWO, $seats, $seen)
                : [];
            $sides[$pool] = [
                'left' => $left,
                'right' => $right,
            ];
            array_push($memberIds, ...$left, ...$right);
        }

        $sums = static::businessVolumeByMember($memberIds);
        $volumes = [];

        foreach (UserAutoPoolTree::POOLS as $pool) {
            $volumes[$pool] = [
                'left' => static::sumVolume($sides[$pool]['left'], $sums),
                'right' => static::sumVolume($sides[$pool]['right'], $sums),
            ];
        }

        return $volumes;
    }

    /**
     * @param  list<int>  $memberIds
     * @return array<int|string, float|string>
     */
    private static function businessVolumeByMember(array $memberIds): array
    {
        $memberIds = array_values(array_unique($memberIds));

        if ($memberIds === []) {
            return [];
        }

        return Order::query()
            ->whereIn('status', Order::BV_STATUSES)
            ->whereIn('user_id', $memberIds)
            ->groupBy('user_id')
            ->selectRaw('user_id, SUM(total_bv) as volume')
            ->pluck('volume', 'user_id')
            ->all();
    }

    /**
     * @param  list<int>  $memberIds
     * @param  array<int|string, float|string>  $sums
     */
    private static function sumVolume(array $memberIds, array $sums): float
    {
        $total = 0.0;

        foreach ($memberIds as $memberId) {
            $total += (float) ($sums[$memberId] ?? $sums[(string) $memberId] ?? 0);
        }

        return round($total, 2);
    }

    /**
     * Matching income is 4% of the smaller side.
     * Self income is four fifths of that total. Sponsor income is the remaining fifth.
     *
     * @return array{total: float, self: float, sponsor: float}
     */
    public static function matchingIncome(float $leftBv, float $rightBv): array
    {
        $total = round(min($leftBv, $rightBv) * 0.04, 2);
        $self = round($total * 4 / 5, 2);

        return [
            'total' => $total,
            'self' => $self,
            'sponsor' => round($total - $self, 2),
        ];
    }

    /**
     * Refresh this member's left and right ids for every pool they have seats in.
     * A new row stores every member on that side as 1,2,3.
     * An existing row is updated to the same current lists.
     */
    public static function syncFor(User $user): void
    {
        DB::transaction(function () use ($user): void {
            foreach (UserAutoPoolTree::POOLS as $pool) {
                static::syncPool($user, $pool);
            }
        });
    }

    private static function syncPool(User $user, int $pool): void
    {
        $ownerId = (int) $user->getKey();
        $seats = UserAutoPoolTree::query()
            ->where('pool_type', $pool)
            ->orderBy('position')
            ->orderBy('id')
            ->get()
            ->groupBy(fn (UserAutoPoolTree $seat): int => (int) $seat->user_id);

        if (! $seats->has($ownerId)) {
            return;
        }

        $seen = [];
        $values = [
            'left_side_member' => static::formatIds(static::sideMemberIds($ownerId, UserAutoPoolTree::POSITION_ONE, $seats, $seen)),
            'right_side_member' => static::formatIds(static::sideMemberIds($ownerId, UserAutoPoolTree::POSITION_TWO, $seats, $seen)),
        ];
        $lists = static::query()
            ->where('user_id', $ownerId)
            ->where('pool_type', $pool)
            ->get();

        if ($lists->isEmpty()) {
            static::query()->create([
                'user_id' => $ownerId,
                'pool_type' => $pool,
                ...$values,
            ]);

            return;
        }

        foreach ($lists as $list) {
            $list->update($values);
        }
    }

    /**
     * @param  Collection<int, Collection<int, UserAutoPoolTree>>  $seats
     * @param  array<int, true>  $seen
     * @return list<int>
     */
    private static function sideMemberIds(int $ownerId, int $position, Collection $seats, array &$seen): array
    {
        $seat = $seats->get($ownerId, collect())->unique('position')->keyBy('position')->get($position);

        if (! $seat instanceof UserAutoPoolTree || (int) $seat->tree_id === UserAutoPoolTree::TREE_NONE) {
            return [];
        }

        $memberId = (int) $seat->tree_id;

        if (isset($seen[$memberId])) {
            return [];
        }

        $seen[$memberId] = true;
        $ids = [$memberId];

        foreach ([UserAutoPoolTree::POSITION_ONE, UserAutoPoolTree::POSITION_TWO] as $childPosition) {
            foreach (static::sideMemberIds($memberId, $childPosition, $seats, $seen) as $childId) {
                $ids[] = $childId;
            }
        }

        return $ids;
    }

    /**
     * @param  list<int>  $ids
     */
    private static function formatIds(array $ids): ?string
    {
        if ($ids === []) {
            return null;
        }

        return implode(',', $ids);
    }
}
