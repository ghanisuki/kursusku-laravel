<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use App\Support\ActivityLogger;
use App\Support\ParticipantPhoto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ParticipantController extends Controller
{
    public function index(Request $request)
    {
        $search = is_string($request->query('q')) ? trim($request->query('q')) : '';

        $participants = Participant::query()
            ->withCount('enrollments')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('participants.index', compact('participants', 'search'));
    }

    public function create()
    {
        return view('participants.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->normalize($request);

        $data = $request->validate($this->rules(), $this->messages());

        $payload = Arr::except($data, ['photo']);

        if ($request->hasFile('photo')) {
            $payload['photo_path'] = ParticipantPhoto::store($request->file('photo'));
        }

        $participant = Participant::create($payload);

        ActivityLogger::log('create', 'Participant', $participant->id, "Menambahkan participant {$participant->name}.");

        return to_route('participants.index')->with('success', 'Participant berhasil ditambahkan.');
    }

    public function show(Participant $participant)
    {
        $participant->load('enrollments.course');

        return view('participants.show', compact('participant'));
    }

    public function edit(Participant $participant)
    {
        return view('participants.edit', compact('participant'));
    }

    public function update(Request $request, Participant $participant): RedirectResponse
    {
        $this->normalize($request);

        $data = $request->validate($this->rules($participant->id), $this->messages());

        $payload = Arr::except($data, ['photo']);

        // Ganti foto: simpan foto baru, lalu hapus foto lama.
        if ($request->hasFile('photo')) {
            $oldPath = $participant->photo_path;
            $payload['photo_path'] = ParticipantPhoto::store($request->file('photo'));
            ParticipantPhoto::delete($oldPath);
        }

        $participant->update($payload);

        ActivityLogger::log(
            'update',
            'Participant',
            $participant->id,
            "Memperbarui participant {$participant->name}." . ActivityLogger::changes($participant)
        );

        return to_route('participants.show', $participant)->with('success', 'Participant berhasil diperbarui.');
    }

    /** Hanya Admin (diatur di routes/web.php). */
    public function destroy(Participant $participant): RedirectResponse
    {
        ParticipantPhoto::delete($participant->photo_path);

        // Enrollment ikut terhapus lewat cascade di database.
        $participant->delete();

        ActivityLogger::log('delete', 'Participant', $participant->id, "Menghapus participant {$participant->name}.");

        return to_route('participants.index')->with('success', 'Participant berhasil dihapus.');
    }

    private function normalize(Request $request): void
    {
        $request->merge([
            'name' => trim((string) $request->input('name')),
            'email' => Str::lower(trim((string) $request->input('email'))),
            'phone' => trim((string) $request->input('phone')) ?: null,
        ]);
    }

    private function rules(?int $ignoreId = null): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:120', Rule::unique('participants', 'email')->ignore($ignoreId)],
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
            'photo' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    private function messages(): array
    {
        return [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah dipakai participant lain.',
            'phone.regex' => 'Nomor HP hanya boleh berisi angka, spasi, tanda + atau -.',
            'photo.image' => 'File harus berupa gambar.',
            'photo.mimes' => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
            'photo.uploaded' => 'Foto gagal diunggah. Pastikan ukurannya maksimal 2 MB.',
        ];
    }
}
