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
     * Refresh this member's left and right ids for every pool they have seats in.
     * A new row stores every member on that side as 1,2,3.
     * An existing row keeps a side that already has ids. A blank side is filled from that seat's tree_id.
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

        $lists = static::query()
            ->where('user_id', $ownerId)
            ->where('pool_type', $pool)
            ->get();

        if ($lists->isEmpty()) {
            $seen = [];
            static::query()->create([
                'user_id' => $ownerId,
                'pool_type' => $pool,
                'left_side_member' => static::formatIds(static::sideMemberIds($ownerId, UserAutoPoolTree::POSITION_ONE, $seats, $seen)),
                'right_side_member' => static::formatIds(static::sideMemberIds($ownerId, UserAutoPoolTree::POSITION_TWO, $seats, $seen)),
            ]);

            return;
        }

        foreach ($lists as $list) {
            $values = [];

            if (blank($list->left_side_member)) {
                $treeId = static::directTreeId($ownerId, UserAutoPoolTree::POSITION_ONE, $seats);

                if ($treeId !== null) {
                    $values['left_side_member'] = (string) $treeId;
                }
            }

            if (blank($list->right_side_member)) {
                $treeId = static::directTreeId($ownerId, UserAutoPoolTree::POSITION_TWO, $seats);

                if ($treeId !== null) {
                    $values['right_side_member'] = (string) $treeId;
                }
            }

            if ($values !== []) {
                $list->update($values);
            }
        }
    }

    /**
     * @param  Collection<int, Collection<int, UserAutoPoolTree>>  $seats
     */
    private static function directTreeId(int $ownerId, int $position, Collection $seats): ?int
    {
        $seat = $seats->get($ownerId, collect())->unique('position')->keyBy('position')->get($position);

        if (! $seat instanceof UserAutoPoolTree || (int) $seat->tree_id === UserAutoPoolTree::TREE_NONE) {
            return null;
        }

        return (int) $seat->tree_id;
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
