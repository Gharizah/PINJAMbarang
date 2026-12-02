<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Halaman profil.
     */
    public function show(Request $request): View
    {
        $user = $request->user();

        return view('profile.show', [
            'user' => $user,
            'loanCount' => $user->loans()->count(),
        ]);
    }

    /**
     * Update profil. role/is_active tidak boleh diubah dari sini.
     */
    public function update(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:120', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:20'],
            'class_unit' => ['nullable', 'string', 'max:50'],
            'nis' => ['nullable', 'string', 'max:30', Rule::unique('users', 'nis')->ignore($user->id)],
            'user_type' => ['nullable', Rule::in(['siswa', 'guru'])],
        ]);

        $user->update($data);

        return back()->with('status', 'Profil diperbarui.');
    }
}
