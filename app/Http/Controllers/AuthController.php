<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    private $userFile;
    private $sessionFile;

    public function __construct()
    {
        $this->userFile = storage_path('users.json');
        $this->sessionFile = storage_path('sessions.json');

        if (!File::exists($this->userFile)) {
            File::put($this->userFile, json_encode([], JSON_PRETTY_PRINT));
        }

        if (!File::exists($this->sessionFile)) {
            File::put($this->sessionFile, json_encode([], JSON_PRETTY_PRINT));
        }
    }

    // Register
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'password' => 'required|string'
        ]);

        $users = json_decode(File::get($this->userFile), true);

        foreach ($users as $u) {
            if ($u['email'] === $request->email) {
                return response()->json(['message' => 'Email already exists'], 409);
            }
        }

        $newUser = [
            'id' => count($users) + 1,
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password
        ];

        $users[] = $newUser;
        File::put($this->userFile, json_encode($users, JSON_PRETTY_PRINT));

        return response()->json(['message' => 'User registered successfully'], 201);
    }

    // Get all users
    public function allUsers()
    {
        $users = json_decode(File::get($this->userFile), true);
        return response()->json($users);
    }

    // Login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string'
        ]);

        $users = json_decode(File::get($this->userFile), true);

        foreach ($users as $u) {
            if ($u['email'] === $request->email && $u['password'] === $request->password) {
                $sessionId = Str::random(40);

                $sessions = json_decode(File::get($this->sessionFile), true);
                $sessions[] = [
                    'session_id' => $sessionId,
                    'user_id' => $u['id']
                ];

                File::put($this->sessionFile, json_encode($sessions, JSON_PRETTY_PRINT));

                return response()->json(['message' => 'Login successful'])
                    ->cookie('session_id', $sessionId, 60);
            }
        }

        return response()->json(['message' => 'Invalid credentials'], 401);
    }

    // Dashboard
    public function dashboard(Request $request)
    {
        $sessionId = $request->cookie('session_id');
        $sessions = json_decode(File::get($this->sessionFile), true);

        foreach ($sessions as $s) {
            if ($s['session_id'] === $sessionId) {
                $users = json_decode(File::get($this->userFile), true);
                $user = null;

                foreach ($users as $u) {
                    if ($u['id'] === $s['user_id']) {
                        $user = $u;
                        break;
                    }
                }

                return response()->json([
                    'message' => 'Welcome to the dashboard!',
                    'user' => $user
                ]);
            }
        }

        return response()->json(['message' => 'Invalid session'], 401);
    }
}
