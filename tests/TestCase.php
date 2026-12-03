<?php

namespace Tests;

use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * Sejak UAS 15, halaman Course, Participant, dan Enrollment hanya untuk staff.
     * Supaya tes lama tetap berjalan, setiap tes memakai Admin sebagai pengguna bawaan.
     * Pengguna ini tidak disimpan ke database (new User, bukan create).
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs($this->makeStaff('admin'));
    }

    protected function makeStaff(string $role): User
    {
        return (new User)->forceFill([
            'id' => 1,
            'name' => 'Pengguna Tes',
            'username' => 'pengguna-tes',
            'email' => 'pengguna-tes@kursusku.test',
            'role' => $role,
            'status' => 'active',
        ]);
    }
}
