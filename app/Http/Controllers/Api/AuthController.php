<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class AuthController extends Controller
{

  //sign up
  //sign in
  //logout
  //add avatar






  
  public function register(Request $request)
{
   

      //validator::make bta5od mne data w rules
    $validator = Validator::make($request->all(), [
        'Full Name' => 'required|string|max:255',
        'Username'  => 'required|string|max:255|unique:users',
        'email'     => 'required|string|email|max:255|unique:users',
        'password'  => 'required|string|min:8',
        'avatar'    => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    ]);

     if ($validator->fails()) {
        return response()->json([
    
            'errors' => $validator->errors()->first() 
        ], 422);
     }





    if ($request->hasFile('avatar')) {
        $avatarPath = $request->file('avatar')->store('avatars', 'public');
    } else {
        $avatarPath = 'avatars/default-avatar.png'; 
    }

    $user = User::create([
        'Full Name' =>$request->input('Full Name'),
        'Username'  => $request->input('Username'),
        'email'     => $request->input('email'),
        'password'  => Hash::make($request->input('password')),
        'avatar'    => $avatarPath,
    ]);

    $token = $user->createToken('auth_token')->plainTextToken;

    return response()->json([
        'success' => true,
        'message' => 'User registered successfully',
        'data' => [
            'token' => $token,
            'tokenType' => 'Bearer',
          
            'user' => $user
        ]
    ], 201);
}


    public function updateAvatar(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

           $user = $request->user();
        if ($request->hasFile('avatar')) {
            // hms7 al sor al adema
            if ($user->avatar && $user->avatar !== 'avatars/default-avatar.png') {
                Storage::disk('public')->delete($user->avatar);
            }

            // t8yer sora
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = $avatarPath;
            $user->save();
        }

        return response()->json([
            'success' => true,
            'message' => 'Avatar updated successfully',
            'data' => [
            'user' => $user
            ]
        ], 200);
    }


public function login(Request $request)
{
    $request->validate([
        'email'    => 'required|string|email',
        'password' => 'required|string',
    ]);

    $user = User::where('email', $request->email)->first();

    if (!$user || !Hash::check($request->password, $user->password)) {
        return response()->json([
            'success' => false,
            'message' => 'Invalid credentials',
            'data' => null
        ], 401);
    }

    $token = $user->createToken('auth_token')->plainTextToken;

    return response()->json([
        'success' => true,
        'message' => 'signed in successfully',
        'data' => [
            'token' => $token,
            'tokenType' => 'Bearer',
       
            'user' => $user
        ]
    ], 200);
}





public function logout(Request $request)
{
    $request->user()->currentAccessToken()->delete();

    return response()->json([
        'success' => true,
        'message' => 'Logged out successfully',
        'data' => null
    ], 200);
}
}
