<?php

namespace App\Modules\Participant\Controllers;

use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

use App\Http\Controllers\Controller;

class ProfileSettingsController extends Controller
{
    public function edit(): Response
    {
        return Inertia::render('participant/profile/Settings');
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'username' => "required|string|max:255|unique:users,username,{$user->id}",
            'firstname' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            // 'email' => "required|string|email|max:255|unique:users,email,{$user->id}",
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'zip' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:255',
            'gender' => 'required|in:male,female',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'remove_photo' => 'required|boolean',
        ]);


        if ($request->hasFile('photo')) {

            // Eliminar foto anterior si existe
            if ($user->photo && Storage::disk('public')->exists($user->photo)) {
                Storage::disk('public')->delete($user->photo);
            }

            // Guardar nueva foto
            $validated['photo'] = $request->file('photo')->store('users/photos', 'public');
        } else {
            unset($validated['photo']);
        }

        // Manejar la foto del usuario
        if ($request->boolean('remove_photo')) {
            // Eliminar foto existente
            if (Storage::disk('public')->exists($user->photo)) {
                Storage::disk('public')->delete($user->photo);
            }
            $validated['photo'] = null;
        }

        unset($validated['remove_photo']);

        // Actualizar datos del usuario
        $user->update($validated);

        return back();
    }
}
