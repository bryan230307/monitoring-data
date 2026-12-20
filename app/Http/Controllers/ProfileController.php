<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $columns = Schema::getColumnListing('users');

        // Ambil semua data yang udah divalidasi, kecuali file foto
        $data = $request->safe()->except(['foto', 'photo', 'image']);

        // Cuma simpen kolom yang BENERAN ADA di tabel users, biar gak error Unknown column
        $data = array_filter($data, function ($key) use ($columns) {
            return in_array($key, $columns);
        }, ARRAY_FILTER_USE_KEY);

        $user->fill($data);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        // Handle foto - cek 3 nama input: foto / photo / image
        $fotoFile = $request->file('foto') ?? $request->file('photo') ?? $request->file('image');

        if ($fotoFile) {
            // Cari foto lama dari kolom mana pun yang ada
            $fotoLama = null;
            foreach (['foto', 'photo', 'image', 'profile_photo', 'avatar'] as $col) {
                if (in_array($col, $columns) && !empty($user->$col)) {
                    $fotoLama = $user->$col;
                    break;
                }
            }

            if ($fotoLama && Storage::disk('public')->exists($fotoLama)) {
                Storage::disk('public')->delete($fotoLama);
            }

            $path = $fotoFile->store('profil', 'public');

            // Simpan ke SEMUA kolom foto yang ada, biar About & Edit sama-sama kebaca
            // Ini yang bikin About kemarin gak berubah, karena cuma kesimpen di 1 kolom
            if (in_array('foto', $columns)) {
                $user->foto = $path;
            }
            if (in_array('photo', $columns)) {
                $user->photo = $path;
            }
            if (in_array('image', $columns)) {
                $user->image = $path;
            }
        }

        $user->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $columns = Schema::getColumnListing('users');
        $fotoLama = null;
        foreach (['foto', 'photo', 'image', 'profile_photo', 'avatar'] as $col) {
            if (in_array($col, $columns) && !empty($user->$col)) {
                $fotoLama = $user->$col;
                break;
            }
        }
        if ($fotoLama && Storage::disk('public')->exists($fotoLama)) {
            Storage::disk('public')->delete($fotoLama);
        }

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}