<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    public $timestamps = false;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'details' => 'array',
            'created_at' => 'datetime',
        ];
    }

    /**
     * Record super-admin activity in the central database.
     *
     * Supports:
     * ActivityLog::record('company.deleted', $id, ['name' => $name]);
     *
     * ActivityLog::record('company.settings_updated', $id,
     *     'Company settings changed',
     *     ['fields_changed' => $changed]
     * );
     */
    public static function record(
        string $action,
        int|string|null $tenantId = null,
        array|string|null $descriptionOrDetails = null,
        array $details = []
    ): static {
        $admin = auth('super')->user();

        // Support both existing calling conventions.
        if (is_array($descriptionOrDetails)) {
            $details = array_merge($descriptionOrDetails, $details);
        } elseif (is_string($descriptionOrDetails) && $descriptionOrDetails !== '') {
            $details['description'] = $descriptionOrDetails;
        }

        // Always write super-admin logs to the central database.
        $centralConnection = config('tenancy.database.central_connection')
            ?: config('database.default');

        $log = new static();

        $log->setConnection($centralConnection);

        $log->forceFill([
            'super_admin_id' => $admin?->getAuthIdentifier(),
            'super_admin_name' => $admin?->name
                ?? $admin?->email
                ?? null,
            'action' => $action,
            'tenant_id' => $tenantId !== null ? (string) $tenantId : null,
            'details' => $details ?: null,
            'ip' => request()->ip(),
            'created_at' => now(),
        ]);

        $log->save();

        return $log;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getDescriptionAttribute(): ?string
    {
        return $this->details['description'] ?? null;
    }
}