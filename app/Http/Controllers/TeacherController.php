<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Teacher;
use App\RoleEnum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class TeacherController extends Controller
{
   
    public function index()
    {
        $teachers = User::where('role', RoleEnum::Teacher)
            ->with('teacher')
            ->get();

        return response()->json($teachers);
    }

    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'firstname' => 'required|string|max:255',
            'lastname'  => 'required|string|max:255',
            'email'     => 'required|email|unique:users,email',
            'specialty' => 'required|string',
            'bio'       => 'nullable|string',
            'phone'     => 'nullable|string',
        ]);

        return DB::transaction(function () use ($validated) {
            $user = User::create([
                'firstname' => $validated['firstname'],
                'lastname'  => $validated['lastname'],
                'email'     => $validated['email'],
                'password'  => Hash::make('password123'),
                'role'      => RoleEnum::Teacher,
                'phone'     => $validated['phone'] ?? null,
                'photo'     => 'default_teacher.png',
            ]);

            $user->teacher()->create([
                'specialty' => $validated['specialty'],
                'bio'       => $validated['bio'] ?? null,
            ]);

            return response()->json(['message' => 'Formateur créé', 'data' => $user->load('teacher')], 201);
        });
    }

   
    public function show(string $id)
    {
        $teacher = User::where('role', RoleEnum::Teacher)
            ->with('teacher')
            ->findOrFail($id);

        return response()->json($teacher);
    }

    
    public function update(Request $request, string $id)
    {
        $user = User::where('role', RoleEnum::Teacher)->findOrFail($id);

        $validated = $request->validate([
            'firstname' => 'sometimes|string|max:255',
            'lastname'  => 'sometimes|string|max:255',
            'specialty' => 'sometimes|string',
            'bio'       => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated, $user) {
            $user->update($validated);

            if ($user->teacher) {
                $user->teacher->update($validated);
            }
        });

        return response()->json(['message' => 'Profil mis à jour', 'data' => $user->load('teacher')]);
    }

    
    public function destroy(string $id)
    {
        $user = User::where('role', RoleEnum::Teacher)->findOrFail($id);
        
        $user->delete();

        return response()->json(['message' => 'Formateur supprimé avec succès']);
    }
}