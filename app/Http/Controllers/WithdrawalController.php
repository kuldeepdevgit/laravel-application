<?php

namespace App\Http\Controllers;

use App\Models\Withdrawal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class WithdrawalController extends Controller
{
    public function index(Request $request, string $status): View
    {
        abort_unless(in_array($status, [
            Withdrawal::STATUS_PENDING,
            Withdrawal::STATUS_APPROVED,
            Withdrawal::STATUS_REJECTED,
        ], true), 404);

        $search = trim($request->string('q')->toString());
        $withdrawals = Withdrawal::query()
            ->with('user')
            ->where('status', $status)
            ->when($search !== '', function ($query) use ($search): void {
                $like = '%'.addcslashes($search, '%_\\').'%';
                $query->whereHas('user', function ($users) use ($like): void {
                    $users->where('name', 'like', $like)
                        ->orWhere('user_name', 'like', $like)
                        ->orWhere('email', 'like', $like);
                });
            })
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.withdrawals.index', [
            'withdrawals' => $withdrawals,
            'status' => $status,
            'search' => $search,
            'heading' => match ($status) {
                Withdrawal::STATUS_APPROVED => 'Approve List',
                Withdrawal::STATUS_REJECTED => 'Rejected List',
                default => 'Pending List',
            },
        ]);
    }

    public function updateStatus(Request $request, Withdrawal $withdrawal): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in([
                Withdrawal::STATUS_PENDING,
                Withdrawal::STATUS_APPROVED,
                Withdrawal::STATUS_REJECTED,
            ])],
        ]);

        $withdrawal->update([
            'status' => $data['status'],
        ]);

        return back()->with('status', 'Withdrawal is now '.$withdrawal->statusLabel().'.');
    }
}
