<?php

namespace App\Http\Controllers;

use App\Models\CommitteeHistory;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CommitteeController extends Controller
{
    public function members(Request $request): View
    {
        $search = trim($request->string('q')->toString());
        $members = $this->companyUsers($request)
            ->where('is_committee', true)
            ->when($search !== '', function ($query) use ($search): void {
                $like = '%'.addcslashes($search, '%_\\').'%';
                $query->where(function ($inner) use ($like): void {
                    $inner->where('name', 'like', $like)
                        ->orWhere('user_name', 'like', $like)
                        ->orWhere('email', 'like', $like)
                        ->orWhere('phone_number', 'like', $like)
                        ->orWhere('sponsor_name', 'like', $like);
                });
            })
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.committee.members', [
            'members' => $members,
            'search' => $search,
            'total' => $this->companyUsers($request)->where('is_committee', true)->count(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'user_name' => ['required', 'string', 'max:255'],
        ], [
            'user_name.required' => 'Enter a user name.',
        ]);

        $member = $this->companyUsers($request)
            ->whereRaw('LOWER(user_name) = ?', [mb_strtolower(trim($data['user_name']))])
            ->first();

        if (! $member instanceof User) {
            throw ValidationException::withMessages([
                'user_name' => 'Enter a valid user name.',
            ]);
        }

        abort_if($member->isSuperAdmin(), 403);

        if ($member->isCommittee()) {
            throw ValidationException::withMessages([
                'user_name' => $member->name.' is already a committee member.',
            ]);
        }

        $this->recordChange($request, $member, true);

        return redirect()
            ->route('admin.committee.members')
            ->with('status', $member->name.' is now a committee member.');
    }

    public function toggle(Request $request, User $user): RedirectResponse
    {
        $this->ensureSameCompany($request, $user);
        abort_if($user->isSuperAdmin(), 403);

        $adding = ! $user->isCommittee();
        $this->recordChange($request, $user, $adding);

        return back()->with(
            'status',
            $user->isCommittee()
                ? $user->name.' is now a committee member.'
                : $user->name.' is no longer a committee member.',
        );
    }

    public function history(Request $request): View
    {
        $search = trim($request->string('q')->toString());
        $admin = $request->user();
        abort_unless($admin instanceof User, 403);

        $histories = CommitteeHistory::query()
            ->with(['user', 'admin'])
            ->whereHas('user', function ($query) use ($admin): void {
                $query->inCompany($admin->company_id);
            })
            ->when($search !== '', function ($query) use ($search): void {
                $like = '%'.addcslashes($search, '%_\\').'%';
                $query->where(function ($inner) use ($like): void {
                    $inner->where('action', 'like', $like)
                        ->orWhereHas('user', function ($users) use ($like): void {
                            $users->where('name', 'like', $like)
                                ->orWhere('user_name', 'like', $like)
                                ->orWhere('email', 'like', $like);
                        })
                        ->orWhereHas('admin', function ($admins) use ($like): void {
                            $admins->where('name', 'like', $like)
                                ->orWhere('user_name', 'like', $like);
                        });
                });
            })
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.committee.history', [
            'histories' => $histories,
            'search' => $search,
            'total' => CommitteeHistory::query()
                ->whereHas('user', function ($query) use ($admin): void {
                    $query->inCompany($admin->company_id);
                })
                ->count(),
        ]);
    }

    private function recordChange(Request $request, User $member, bool $adding): void
    {
        $admin = $request->user();
        abort_unless($admin instanceof User && $admin->isSuperAdmin(), 403);

        DB::transaction(function () use ($member, $admin, $adding): void {
            $member->update([
                'is_committee' => $adding,
            ]);

            CommitteeHistory::query()->create([
                'company_id' => $member->company_id,
                'user_id' => $member->getKey(),
                'admin_id' => $admin->getKey(),
                'action' => $adding ? CommitteeHistory::ACTION_ADDED : CommitteeHistory::ACTION_REMOVED,
            ]);
        });

        $member->refresh();
    }

    /**
     * @return Builder<User>
     */
    private function companyUsers(Request $request): Builder
    {
        $admin = $request->user();
        abort_unless($admin instanceof User, 403);

        return User::query()->inCompany($admin->company_id);
    }

    private function ensureSameCompany(Request $request, User $user): void
    {
        $admin = $request->user();

        abort_unless($admin instanceof User && $admin->belongsToSameCompany($user), 404);
    }
}
