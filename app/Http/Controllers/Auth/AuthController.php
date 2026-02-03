<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Student;
use App\Models\Teacher;
use App\RoleEnum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Exception;

class AuthController extends Controller
{

    public function registerStudent(Request $request)
    {
        try {
            $validated = $request->validate([
                'firstname'         => 'required|string|max:255',
                'lastname'          => 'required|string|max:255',
                'email'             => 'required|email|unique:users,email',
                'password'          => 'required|min:8|confirmed',
                'phone'             => 'nullable|string',
                'birth_date'        => 'required|date',
                'educational_level' => 'required|string',
                'lastDiplome'       => 'required|string',
                'course_id' => 'required|exists:courses,id',
            ]);

            $result = DB::transaction(function () use ($validated) {
                $user = User::create([
                    'firstname' => $validated['firstname'],
                    'lastname'  => $validated['lastname'],
                    'email'     => $validated['email'],
                    'password'  => Hash::make($validated['password']),
                    'phone'     => $validated['phone'] ?? null,
                    'role'      => RoleEnum::Student,
                    'photo'     => 'default_student.png',
                ]);

                $user->student()->create([
                    'birth_date'        => $validated['birth_date'],
                    'educational_level' => $validated['educational_level'],
                    'address'           => null,
                    'lastDiplome'       => $validated['lastDiplome'],
                ]);

                $user->enrollments()->create([
                    'course_id' => $validated['course_id'],
                    'enrolled_at' => now(),
                    'status' => 'pending',
                ]);

                return $user;
            });

            return response()->json([
                'status'  => 'success',
                'message' => 'Compte étudiant créé avec succès',
                'data'    => $result->load(['student', 'enrollments.course'])
            ], 201);
        } catch (ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json(['message' => 'Erreur lors de l\'inscription', 'error' => $e->getMessage()], 500);
        }
    }

    public function login(Request $request)
    {
        try {
            $credentials = $request->validate([
                'email'    => 'required|email',
                'password' => 'required',
            ]);

            if (!Auth::attempt($credentials)) {
                return response()->json(['message' => 'Identifiants incorrects'], 401);
            }

            $user = User::where('email', $credentials['email'])->firstOrFail();
            $token = $user->createToken('auth_token')->plainTextToken;

            $profile = match ($user->role) {
                RoleEnum::Student => 'student',
                RoleEnum::Teacher => 'teacher',
                default           => null,
            };

            return response()->json([
                'status' => 'success',
                'token'  => $token,
                'user'   => $profile ? $user->load($profile) : $user
            ]);
        } catch (ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json(['message' => 'Erreur de connexion', 'error' => $e->getMessage()], 500);
        }
    }
}
