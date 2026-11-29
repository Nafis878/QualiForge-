<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SubscriptionRequest extends Model
{
    public const STATUS_NEW = 'new';
    public const STATUS_REVIEWING = 'reviewing';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'company_name',
        'contact_name',
        'email',
        'phone',
        'industry',
        'country',
        'requirements',
        'status',
        'reviewed_by',
        'reviewed_at',
        'provisioned_company_id',
    ];

    protected function casts(): array
    {
        return [
            'reviewed_at' => 'datetime',
        ];
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function provisionedCompany(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'provisioned_company_id');
    }

    public function notes(): HasMany
    {
        return $this->hasMany(SubscriptionRequestNote::class)
            ->latest();
    }
}
