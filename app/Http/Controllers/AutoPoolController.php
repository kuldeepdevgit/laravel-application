<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserAutoPoolMemberList;
use App\Models\UserAutoPoolTree;
use App\Support\Impersonation;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AutoPoolController extends Controller
{
    public function show(Request $request): View
    {
        $slug = $request->string('pool')->toString();

        if ($slug === '') {
            $slug = 'silver';
        }

        $pool = UserAutoPoolTree::normalizePool($slug);
        abort_unless($pool !== null, 404);

        $user = Impersonation::account($request);
        abort_unless($user instanceof User, 403);

        $heading = match ($pool) {
            UserAutoPoolTree::POOL_GOLD => '2x Matrix Income — Gold',
            UserAutoPoolTree::POOL_DIAMOND => '2x Matrix Income — Diamond',
            default => '2x Matrix Income — Silver',
        };

        return view('dashboard.autopool', [
            'heading' => $heading,
            'user' => $user,
            'pool' => $slug,
            'autoPoolSeat' => UserAutoPoolTree::query()
                ->with('user')
                ->where('tree_id', $user->getKey())
                ->where('pool_type', $pool)
                ->orderBy('id')
                ->first(),
            'autoPoolChildren' => UserAutoPoolTree::query()
                ->with('tree')
                ->where('user_id', $user->getKey())
                ->where('pool_type', $pool)
                ->where('tree_id', '!=', UserAutoPoolTree::TREE_NONE)
                ->orderBy('position')
                ->orderBy('id')
                ->get(),
            'matrix' => UserAutoPoolTree::matrixUnder($user, $pool),
        ]);
    }

    public function wallet(Request $request): View
    {
        $user = Impersonation::account($request);
        abort_unless($user instanceof User, 403);

        $volumes = UserAutoPoolMemberList::sideBusinessVolumes($user);
        $members = UserAutoPoolMemberList::sideMemberCounts($user);
        $rows = [];

        foreach ([
            UserAutoPoolTree::POOL_SILVER => 'Silver',
            UserAutoPoolTree::POOL_GOLD => 'Gold',
            UserAutoPoolTree::POOL_DIAMOND => 'Diamond',
        ] as $pool => $name) {
            $leftBv = $volumes[$pool]['left'];
            $rightBv = $volumes[$pool]['right'];
            $income = UserAutoPoolMemberList::matchingIncome($leftBv, $rightBv);
            $rows[] = [
                'name' => $name,
                'left_members' => $members[$pool]['left'],
                'right_members' => $members[$pool]['right'],
                'left_bv' => $leftBv,
                'right_bv' => $rightBv,
                'income' => $income['total'],
                'self_income' => $income['self'],
                'sponsor_income' => $income['sponsor'],
            ];
        }

        return view('dashboard.autopool-wallet', [
            'heading' => '2x Matrix Wallet',
            'user' => $user,
            'rows' => $rows,
            'leftMemberTotal' => array_sum(array_column($rows, 'left_members')),
            'rightMemberTotal' => array_sum(array_column($rows, 'right_members')),
            'leftTotal' => round(array_sum(array_column($rows, 'left_bv')), 2),
            'rightTotal' => round(array_sum(array_column($rows, 'right_bv')), 2),
            'total' => round(array_sum(array_column($rows, 'income')), 2),
            'selfTotal' => round(array_sum(array_column($rows, 'self_income')), 2),
            'sponsorTotal' => round(array_sum(array_column($rows, 'sponsor_income')), 2),
        ]);
    }

    public function index(Request $request): View
    {
        $search = trim($request->string('q')->toString());
        $pool = $request->string('pool')->toString();
        $poolId = UserAutoPoolTree::normalizePool($pool);

        if ($poolId === null) {
            $pool = '';
        }

        $placements = UserAutoPoolTree::query()
            ->with(['user', 'tree'])
            ->when($poolId !== null, function ($query) use ($poolId): void {
                $query->where('pool_type', $poolId);
            })
            ->when($search !== '', function ($query) use ($search): void {
                $like = '%'.addcslashes($search, '%_\\').'%';
                $searchPool = UserAutoPoolTree::normalizePool($search);
                $query->where(function ($inner) use ($like, $searchPool): void {
                    $inner->whereHas('user', function ($users) use ($like): void {
                        $users->where('name', 'like', $like)
                            ->orWhere('user_name', 'like', $like)
                            ->orWhere('email', 'like', $like);
                    })
                        ->orWhereHas('tree', function ($parents) use ($like): void {
                            $parents->where('name', 'like', $like)
                                ->orWhere('user_name', 'like', $like);
                        });

                    if ($searchPool !== null) {
                        $inner->orWhere('pool_type', $searchPool);
                    }
                });
            })
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.auto-pool.index', [
            'placements' => $placements,
            'search' => $search,
            'pool' => $pool,
            'total' => UserAutoPoolTree::query()->count(),
        ]);
    }

    public function tree(Request $request): View
    {
        $slug = $request->string('pool')->toString();

        if ($slug === '') {
            $slug = 'silver';
        }

        $pool = UserAutoPoolTree::normalizePool($slug);
        abort_unless($pool !== null, 404);

        $label = match ($pool) {
            UserAutoPoolTree::POOL_GOLD => 'Gold',
            UserAutoPoolTree::POOL_DIAMOND => 'Diamond',
            default => 'Silver',
        };
        $focus = null;

        if ($request->filled('user_id')) {
            $focus = User::query()->find($request->integer('user_id'));
            abort_unless($focus instanceof User, 404);
            $matrix = UserAutoPoolTree::matrixUnder($focus, $pool);
            $matrices = $matrix['user'] instanceof User ? [$matrix] : [];
        } else {
            $matrices = UserAutoPoolTree::matricesForPool($pool, 3);
        }

        return view('admin.auto-pool.tree', [
            'pool' => $slug,
            'label' => $label,
            'focus' => $focus,
            'matrices' => $matrices,
        ]);
    }
}
