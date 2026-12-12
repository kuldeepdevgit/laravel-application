<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCompany;
use Database\Factories\UserMatchingBinaryAbTreeFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserMatchingBinaryAbTree extends Model
{
    /** @use HasFactory<UserMatchingBinaryAbTreeFactory> */
    use BelongsToCompany, HasFactory;

    public $timestamps = false;

    protected $table = 'user_matching_binaryabtree';

    protected $fillable = [
        'company_id',
        'user_id',
        'user_leftlist',
        'user_onlyleft',
        'user_rightlist',
        'user_onlyright',
    ];

    /**
     * Member who owns these side lists.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Member ids stored as 1,2,3. Blank and zero ids are left out.
     *
     * @return list<int>
     */
    public function memberIds(string $column): array
    {
        $ids = [];

        foreach (explode(',', (string) $this->getAttribute($column)) as $id) {
            $id = (int) trim($id);

            if ($id > 0 && ! in_array($id, $ids, true)) {
                $ids[] = $id;
            }
        }

        return $ids;
    }
}
