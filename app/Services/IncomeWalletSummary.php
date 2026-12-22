<?php

namespace App\Services;

use App\Models\Income;
use App\Models\LevelIncomeHistory;
use App\Models\User;
use App\Models\UserAutoPoolMemberList;
use App\Models\UserAutoPoolTree;
use App\Models\WalletEntry;

class IncomeWalletSummary
{
    /**
     * Income wallet totals for every income type on this member.
     *
     * @return array{
     *     totalIncome: float,
     *     available: float,
     *     incomes: list<array{label: string, amount: float, subtotal?: bool}>,
     *     deductions: list<array{label: string, amount: float}>
     * }
     */
    public function forUser(User $user): array
    {
        UserAutoPoolMemberList::syncFor($user);
        $members = UserAutoPoolMemberList::sideMemberCounts($user);

        $levelOne = round((float) $user->levelIncomeHistories()->where('level', LevelIncomeHistory::LEVEL_ONE)->sum('income'), 2);
        $levelTwo = round((float) $user->levelIncomeHistories()->where('level', LevelIncomeHistory::LEVEL_TWO)->sum('income'), 2);

        $incomes = [
            [
                'label' => 'Franchise Income',
                'amount' => round((float) $user->incomes()->where('type', Income::TYPE_FRANCHISE)->sum('amount'), 2),
            ],
            [
                'label' => '3x Matrix Level 1 Income',
                'amount' => $levelOne,
            ],
            [
                'label' => '3x Matrix Level 2 Income',
                'amount' => $levelTwo,
            ],
            [
                'label' => 'Total Matrix Level Income',
                'amount' => round($levelOne + $levelTwo, 2),
                'subtotal' => true,
            ],
        ];

        $matching = $user->matchingDailyClosings()
            ->active()
            ->selectRaw('COALESCE(SUM(self_income), 0) as self_income, COALESCE(SUM(sponsor_income), 0) as sponsor_income, COALESCE(SUM(total_income), 0) as total_income')
            ->first();
        $matchingSelf = round((float) $matching?->getAttribute('self_income'), 2);
        $matchingSponsor = round((float) $matching?->getAttribute('sponsor_income'), 2);
        $matchingTotal = round((float) $matching?->getAttribute('total_income'), 2);

        if ($matchingSelf + $matchingSponsor < 0.01 && $matchingTotal >= 0.01) {
            $incomes[] = [
                'label' => '4x Matrix Matching Income',
                'amount' => $matchingTotal,
            ];
        } else {
            $incomes[] = [
                'label' => '4x Matrix Self Income',
                'amount' => $matchingSelf,
            ];
            $incomes[] = [
                'label' => '4x Matrix Sponsor Income',
                'amount' => $matchingSponsor,
            ];
        }

        foreach ([
            UserAutoPoolTree::POOL_SILVER => 'Silver',
            UserAutoPoolTree::POOL_GOLD => 'Gold',
            UserAutoPoolTree::POOL_DIAMOND => 'Diamond',
        ] as $pool => $name) {
            $leftBv = UserAutoPoolMemberList::sideBv($members[$pool]['left'], $pool);
            $rightBv = UserAutoPoolMemberList::sideBv($members[$pool]['right'], $pool);
            $income = UserAutoPoolMemberList::matchingIncome($leftBv, $rightBv);

            $incomes[] = [
                'label' => '2x Matrix '.$name.' Self Income',
                'amount' => $income['self'],
            ];
            $incomes[] = [
                'label' => '2x Matrix '.$name.' Sponsor Income',
                'amount' => $income['sponsor'],
            ];
        }

        $totalIncome = round(array_sum(array_map(
            fn (array $row): float => ($row['subtotal'] ?? false) ? 0.0 : (float) $row['amount'],
            $incomes,
        )), 2);
        $withdrawal = 0.0;
        $debit = round((float) $user->walletEntries()->where('direction', WalletEntry::DEBIT)->sum('amount'), 2);

        return [
            'totalIncome' => $totalIncome,
            'available' => round($totalIncome - $withdrawal - $debit, 2),
            'incomes' => $incomes,
            'deductions' => [
                ['label' => 'Total Withdrawal', 'amount' => $withdrawal],
                ['label' => 'Total Wallet Debit', 'amount' => $debit],
            ],
        ];
    }
}
