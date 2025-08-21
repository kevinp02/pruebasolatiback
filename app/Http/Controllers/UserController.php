<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\StoreUserRequest;
use App\Models\User;
use DB;
use Exception;
use Hash;
use Illuminate\Http\Request;
use Log;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return User::all();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request)
    {
        $message = null;
        $status = null;

        try {
            DB::transaction(function () use ($request) {
                User::create($request->all());
            }, 3);

            $message = __('User has been created succesfully');
            $status = 201;
        } catch (Exception $e) {
            Log::info('Error al crear usuario', ['error' => $e]);
            $message = __('An error has ocurred, try it again');
            $status = 500;
        } finally {
            return response()->json(['message' => $message], $status);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {

    }

    /**
     * Logs in a user
     */
    public function login(LoginRequest $request)
    {
        $user = null;
        $status = 500;
        $message = "An error has occurred, try again";
        $token = null;

        try {
            $user = User::where('email', $request->email)->first();

            if (!$user || !Hash::check($request->password, $user->password)) {
                $message = __("Provided credentials are incorrect");
                $status = 401;
                $user = null;
            } else {
                $token = $user->createToken('api-token')->plainTextToken;
                $message = __("User has logged correctly");
                $status = 200;
            }
        } catch (Exception $e) {
            $message = __('An error has occurred, try it again');
            $status = 500;
        } finally {
            return response()->json([
                'user' => $user,
                'message' => $message,
                'token' => $token
            ], $status);
        }
    }

    /* Logs out the user */
    public function logout(Request $request)
    {
        $token = $request->bearerToken();
        if ($token) {
            $user = \App\Models\User::whereHas('tokens', function ($q) use ($token) {
                $q->where('plain_text_token', $token); // no es estándar, ver nota
            })->first();

            if ($user) {
                $user->tokens()->where('id', $user->currentAccessToken()->id)->delete();
                return response()->json(['message' => 'Sesión cerrada correctamente'], 200);
            }
        }

        return response()->json(['message' => 'Token no válido'], 401);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
