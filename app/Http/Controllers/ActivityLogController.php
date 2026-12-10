<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;

/**
 * Audit log aktivitas staff. Hanya untuk Admin (diatur di routes/web.php).
 */
class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $action = $this->value($request, 'action');
        $module = $this->value($request, 'module');
        $user = $this->value($request, 'user');
        $date = $this->value($request, 'date');

        if (! array_key_exists($action, ActivityLog::ACTIONS)) {
            $action = '';
        }
        if (! in_array($module, ActivityLog::MODULES, true)) {
            $module = '';
        }
        if ($user !== 'visitor' && ! ctype_digit($user)) {
            $user = '';
        }
        if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) || ! checkdate((int) substr($date, 5, 2), (int) substr($date, 8, 2), (int) substr($date, 0, 4))) {
            $date = '';
        }

        $logs = ActivityLog::query()
            ->when($action !== '', fn ($q) => $q->where('action', $action))
            ->when($module !== '', fn ($q) => $q->where('module', $module))
            ->when($user === 'visitor', fn ($q) => $q->whereNull('user_id'))
            ->when($user !== '' && $user !== 'visitor', fn ($q) => $q->where('user_id', (int) $user))
            ->when($date !== '', fn ($q) => $q->whereBetween('created_at', [
                // Tanggal dibaca sebagai tanggal WIB, database menyimpan UTC.
                \Illuminate\Support\Carbon::parse($date, 'Asia/Jakarta')->startOfDay()->utc(),
                \Illuminate\Support\Carbon::parse($date, 'Asia/Jakarta')->endOfDay()->utc(),
            ]))
            ->latest()
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $staff = User::whereIn('role', ['admin', 'operator'])->orderBy('name')->get(['id', 'name', 'role']);

        return view('activity-logs.index', [
            'logs' => $logs,
            'staff' => $staff,
            'filters' => compact('action', 'module', 'user', 'date'),
            'actions' => ActivityLog::ACTIONS,
            'modules' => ActivityLog::MODULES,
        ]);
    }

    private function value(Request $request, string $key): string
    {
        $value = $request->query($key);

        return is_string($value) ? trim($value) : '';
    }
}
