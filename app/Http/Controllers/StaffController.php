<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password as PasswordRule;

/**
 * Kelola akun Admin / Operator. Hanya untuk Admin (diatur di routes/web.php).
 */
class StaffController extends Controller
{
    public function index(Request $request)
    {
        $search = is_string($request->query('q')) ? trim($request->query('q')) : '';

        $users = User::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderByRaw("case role when 'admin' then 0 when 'operator' then 1 else 2 end")
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('staff.index', compact('users', 'search'));
    }

    public function create()
    {
        return view('staff.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'username' => Str::lower(trim((string) $request->input('username'))),
            'email' => Str::lower(trim((string) $request->input('email'))),
        ]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'min:3', 'max:30', 'alpha_dash', 'unique:users,username'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'role' => ['required', Rule::in(['admin', 'operator'])],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'password' => ['required', 'confirmed', PasswordRule::min(8)->letters()->mixedCase()->numbers()->symbols()],
        ], $this->messages());

        $created = User::create([
            'name' => $data['name'],
            'username' => $data['username'],
            'email' => $data['email'],
            'role' => $data['role'],
            'status' => $data['status'],
            'password' => Hash::make($data['password']),
        ]);

        ActivityLogger::log('create', 'Staff', $created->id, "Menambahkan akun staff {$created->username} ({$created->role}).");

        return to_route('staff.index')->with('success', 'Akun staff berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('staff.edit', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $request->merge([
            'username' => Str::lower(trim((string) $request->input('username'))),
            'email' => Str::lower(trim((string) $request->input('email'))),
        ]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'min:3', 'max:30', 'alpha_dash', Rule::unique('users', 'username')->ignore($user->id)],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', Rule::in(['admin', 'operator'])],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'password' => ['nullable', 'confirmed', PasswordRule::min(8)->letters()->mixedCase()->numbers()->symbols()],
        ], $this->messages());

        $payload = [
            'name' => $data['name'],
            'username' => $data['username'],
            'email' => $data['email'],
            'role' => $data['role'],
            'status' => $data['status'],
        ];

        // Admin tidak bisa mengubah role/status akunnya sendiri (mencegah terkunci dari sistem).
        if ($request->user()->is($user)) {
            unset($payload['role'], $payload['status']);
        }

        if (! empty($data['password'])) {
            $payload['password'] = Hash::make($data['password']);
        }

        $user->update($payload);

        ActivityLogger::log(
            'update',
            'Staff',
            $user->id,
            "Memperbarui akun staff {$user->username}." . ActivityLogger::changes($user)
        );

        return to_route('staff.index')->with('success', 'Akun staff berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($request->user()->is($user)) {
            return to_route('staff.index')->withErrors(['staff' => 'Anda tidak dapat menghapus akun sendiri.']);
        }

        $label = "{$user->username} ({$user->role})";
        $user->delete();

        ActivityLogger::log('delete', 'Staff', $user->id, "Menghapus akun staff {$label}.");

        return to_route('staff.index')->with('success', 'Akun staff berhasil dihapus.');
    }

    private function messages(): array
    {
        return [
            'name.required' => 'Nama wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah dipakai.',
            'username.alpha_dash' => 'Username hanya boleh huruf, angka, strip, dan garis bawah.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah dipakai.',
            'role.in' => 'Role harus Admin atau Operator.',
            'status.in' => 'Status harus Aktif atau Nonaktif.',
            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ];
    }
}
