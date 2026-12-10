<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use App\Support\ActivityLogger;
use App\Support\ParticipantPhoto;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Pendaftaran course oleh visitor (tanpa login).
 */
class RegistrationController extends Controller
{
    public function create()
    {
        // Hanya course berstatus open yang bisa dipilih.
        $courses = Course::where('status', 'open')->orderBy('name')->get();

        return view('registration.create', compact('courses'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'name' => trim((string) $request->input('name')),
            'email' => Str::lower(trim((string) $request->input('email'))),
            'phone' => trim((string) $request->input('phone')),
        ]);

        // Validasi di server (bukan hanya atribut required di HTML).
        $data = $request->validate(
            [
                'course_id' => ['required', Rule::exists('courses', 'id')->where('status', 'open')],
                'name' => ['required', 'string', 'max:100'],
                'email' => ['required', 'email', 'max:120'],
                'phone' => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
                'photo' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            ],
            [
                'course_id.required' => 'Course wajib dipilih.',
                'course_id.exists' => 'Course tidak tersedia atau pendaftaran sudah ditutup.',
                'name.required' => 'Nama wajib diisi.',
                'name.max' => 'Nama maksimal 100 karakter.',
                'email.required' => 'Email wajib diisi.',
                'email.email' => 'Format email tidak valid.',
                'phone.required' => 'Nomor HP wajib diisi.',
                'phone.regex' => 'Nomor HP hanya boleh berisi angka, spasi, tanda + atau -.',
                'photo.image' => 'File harus berupa gambar.',
                'photo.mimes' => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
                'photo.max' => 'Ukuran foto maksimal 2 MB.',
                'photo.uploaded' => 'Foto gagal diunggah. Pastikan ukurannya maksimal 2 MB.',
            ]
        );

        $course = Course::findOrFail($data['course_id']);

        // Email sudah ada -> pakai Participant lama. Email baru -> buat Participant baru.
        $participant = Participant::where('email', $data['email'])->first();
        $isNew = $participant === null;

        // Participant yang sama tidak boleh mendaftar dua kali ke course yang sama.
        if (! $isNew && Enrollment::where('participant_id', $participant->id)
            ->where('course_id', $course->id)->exists()) {
            throw ValidationException::withMessages([
                'email' => 'Email ini sudah terdaftar pada course tersebut.',
            ]);
        }

        if ($course->enrollments()->count() >= $course->quota) {
            throw ValidationException::withMessages([
                'course_id' => 'Kuota course ini sudah penuh.',
            ]);
        }

        // Foto hanya dipakai untuk participant baru. Participant lama tidak diubah dari form publik.
        $photoPath = ($isNew && $request->hasFile('photo'))
            ? ParticipantPhoto::store($request->file('photo'))
            : null;

        try {
            $enrollment = null;

            DB::transaction(function () use (&$participant, &$enrollment, $isNew, $data, $course, $photoPath) {
                if ($isNew) {
                    $participant = Participant::create([
                        'name' => $data['name'],
                        'email' => $data['email'],
                        'phone' => $data['phone'],
                        'photo_path' => $photoPath,
                    ]);
                }

                $enrollment = Enrollment::create([
                    'participant_id' => $participant->id,
                    'course_id' => $course->id,
                    'status' => 'registered',
                ]);
            });
        } catch (UniqueConstraintViolationException) {
            // Pengaman terakhir jika dua pendaftaran masuk bersamaan (unique index di database).
            ParticipantPhoto::delete($photoPath);

            throw ValidationException::withMessages([
                'email' => 'Email ini sudah terdaftar pada course tersebut.',
            ]);
        }

        ActivityLogger::log(
            'create',
            'Enrollment',
            $enrollment?->id,
            "Pendaftaran publik: {$participant->name} mendaftar ke Course {$course->name}."
        );

        $message = $isNew
            ? "Pendaftaran berhasil. Participant baru dibuat atas nama {$participant->name} untuk course {$course->name}."
            : "Pendaftaran berhasil. Data participant lama ({$participant->name}) digunakan untuk course {$course->name}.";

        return redirect()->route('registration.create')->with('success', $message);
    }
}
