<?php

namespace App\Support;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;

/**
 * Mencatat siapa melakukan apa, terhadap modul apa, dan kapan (audit log).
 * Kegagalan mencatat log tidak boleh menggagalkan aksi utama, jadi dibungkus try/catch.
 */
class ActivityLogger
{
    public static function log(string $action, string $module, ?int $recordId, string $description): void
    {
        try {
            $user = auth()->user();

            ActivityLog::create([
                'user_id' => $user?->id,
                'user_name' => $user?->name ?? 'Visitor (pendaftaran publik)',
                'user_role' => $user?->role ?? 'visitor',
                'action' => $action,
                'module' => $module,
                'record_id' => $recordId,
                'description' => mb_substr($description, 0, 500),
                'ip_address' => request()?->ip(),
            ]);
        } catch (\Throwable $e) {
            report($e);
        }
    }

    /** Daftar kolom yang berubah setelah update(), mis. " Perubahan: name, fee." */
    public static function changes(Model $model): string
    {
        $keys = collect(array_keys($model->getChanges()))
            ->reject(fn ($key) => $key === 'updated_at')
            ->values();

        return $keys->isEmpty() ? '' : ' Perubahan: ' . $keys->implode(', ') . '.';
    }
}
