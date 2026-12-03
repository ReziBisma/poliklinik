<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('profile.edit', ['user' => Auth::user()]);
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'password_lama'       => 'required',
            'password_baru'       => 'required|min:6|different:password_lama',
            'password_konfirmasi' => 'required|same:password_baru',
        ], [
            'password_lama.required'       => 'Password lama wajib diisi.',
            'password_baru.required'       => 'Password baru wajib diisi.',
            'password_baru.min'            => 'Password baru minimal 6 karakter.',
            'password_baru.different'      => 'Password baru tidak boleh sama dengan password lama.',
            'password_konfirmasi.required' => 'Konfirmasi password wajib diisi.',
            'password_konfirmasi.same'     => 'Konfirmasi password tidak sama dengan password baru.',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->password_lama, $user->password)) {
            return back()->withErrors([
                'password_lama' => 'Password lama yang Anda masukkan salah.',
            ]);
        }

        // Model User punya cast 'hashed', jadi password otomatis di-hash saat disimpan
        $user->update(['password' => $request->password_baru]);

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Password berhasil diganti.');
    }
}