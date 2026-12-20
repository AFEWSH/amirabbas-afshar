<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    public const INQUIRY_STATUSES = [
        'new' => 'New', 'reviewing' => 'Under review', 'replied' => 'Replied', 'closed' => 'Closed',
    ];

    protected $fillable = [
        'name', 'email', 'subject', 'message', 'read_at', 'service_id', 'inquiry_status', 'phone', 'business',
        'locale', 'currency', 'estimated_amount', 'monthly_amount', 'configuration',
    ];

    protected function casts(): array
    {
        return ['read_at' => 'datetime', 'configuration' => 'array', 'estimated_amount' => 'integer', 'monthly_amount' => 'integer'];
    }
}
