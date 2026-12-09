<?php

namespace App\Helpers;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class MatchingHelper
{
    /**
     * Stop when the binary tree has two parents for one member.
     *
     * The same member cannot be stored twice on the left, twice on the right,
     * or once on each side.
     */
    public static function validate(): void
    {
        static::assertUniqueSide('left_id', 'Something Went Wrong Left Side');
        static::assertUniqueSide('right_id', 'Something Went Wrong Right Side');

        $points = DB::table('users')
            ->selectRaw('left_id as tree_point')
            ->where('left_id', '!=', 0)
            ->unionAll(
                DB::table('users')
                    ->selectRaw('right_id as tree_point')
                    ->where('right_id', '!=', 0)
            );

        $duplicatePoint = DB::query()
            ->fromSub($points, 'points')
            ->select('tree_point')
            ->groupBy('tree_point')
            ->havingRaw('COUNT(*) > 1')
            ->exists();

        if ($duplicatePoint) {
            throw new RuntimeException('Something Went Wrong 2');
        }
    }

    /**
     * Mark up to 10 placed members as matched.
     *
     * A member is placed when another account stores their id in left_id or right_id.
     * The root account and a sponsor value of 0 stay unmatched.
     */
    public static function updateTreeStatus(): void
    {
        $pendingIds = User::query()
            ->where('a_match', 0)
            ->whereKeyNot(1)
            ->where('sponsor_name', '!=', '0')
            ->orderBy('id')
            ->limit(10)
            ->pluck('id');

        if ($pendingIds->isEmpty()) {
            return;
        }

        $matchedIds = DB::table('users')
            ->whereIn('left_id', $pendingIds)
            ->pluck('left_id')
            ->merge(
                DB::table('users')
                    ->whereIn('right_id', $pendingIds)
                    ->pluck('right_id')
            )
            ->map(fn (mixed $id): int => (int) $id)
            ->unique()
            ->intersect($pendingIds->map(fn (mixed $id): int => (int) $id))
            ->values();

        if ($matchedIds->isEmpty()) {
            return;
        }

        User::query()->whereIn('id', $matchedIds)->update(['a_match' => 1]);
    }

    private static function assertUniqueSide(string $column, string $message): void
    {
        $duplicate = User::query()
            ->select($column)
            ->where($column, '!=', 0)
            ->groupBy($column)
            ->havingRaw('COUNT(*) > 1')
            ->exists();

        if ($duplicate) {
            throw new RuntimeException($message);
        }
    }
}
