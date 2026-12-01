<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use App\Models\User;

class PengaturanAkunController extends Controller
{
    // Menampilkan halaman pengaturan akun
    public function index()
    {
        /** @var User $admin */
        $admin = Auth::user();

        return view('admin.pengaturan-akun.index', compact('admin'));
    }

    // Memperbarui nama dan email admin
    public function updateProfil(Request $request)
    {
        /** @var User $admin */
        $admin = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($admin->id),
            ],
        ], [
            'name.required' => 'Nama admin wajib diisi.',
            'name.max' => 'Nama maksimal 255 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan akun lain.',
        ]);

        $admin->update($validated);

        return redirect()
            ->route('admin.pengaturan.index')
            ->with('success', 'Profil admin berhasil diperbarui.');
    }

    // Memperbarui password admin
    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => [
                'required',
                'current_password',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ], [
            'current_password.required' => 'Password lama wajib diisi.',
            'current_password.current_password' => 'Password lama tidak sesuai.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        /** @var User $admin */
        $admin = Auth::user();

        $admin->update([
            'password' => $validated['password'],
        ]);

        return redirect()
            ->route('admin.pengaturan.index')
            ->with('success', 'Password berhasil diperbarui.');
    }
}
