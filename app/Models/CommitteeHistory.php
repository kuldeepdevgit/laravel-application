<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCompany;
use Database\Factories\CommitteeHistoryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CommitteeHistory extends Model
{
    /** @use HasFactory<CommitteeHistoryFactory> */
    use BelongsToCompany, HasFactory;

    public const ACTION_ADDED = 'added';

    public const ACTION_REMOVED = 'removed';

    protected $fillable = [
        'company_id',
        'user_id',
        'admin_id',
        'action',
    ];

    /**
     * Member whose committee status changed.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Super admin who changed the committee status.
     *
     * @return BelongsTo<User, $this>
     */
    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function actionLabel(): string
    {
        return match ($this->action) {
            self::ACTION_REMOVED => 'Removed',
            default => 'Added',
        };
    }

    public function formattedDate(): string
    {
        return $this->created_at?->format('M j, Y') ?: '—';
    }
}
