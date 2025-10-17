<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;


class ApiController extends Controller
{
    public function Register(Request $request)
    {
    $request->validate([
    "name" => "required|string",
    "email" => "required|email|unique:users,email",
    "password" => "required|confirmed"
    ]);
        User::create($request->all());
        return response()->json([
            "status"=>true,
             "message"=>"user register successfully"
           ]);
    }

    public function Login(Request $request)
{
    $request->validate([
        "email" => "required|email",
        "password" => "required"
    ]);

    $user = User::where("email", $request->email)->first();

    if (!$user) {
        return response()->json([
            "status" => false,
            "message" => "Email not found"
        ], 404);
    }

    if (!Hash::check($request->password, $user->password)) {
        return response()->json([
            "status" => false,
            "message" => "Password didn't match"
        ], 401);
    }

    $token = $user->createToken("mytoken")->plainTextToken;

    return response()->json([
        "status" => true,
        "message" => "Logged in successfully",
        "token" => $token,
        "user" => $user
    ]);
}

    public function Profile()
    {
      $userdata = auth()->user();
                  return response()->json([
                       "status"=>true,
                        "message"=>"Logged successfully",
                         "data"=>$userdata,
                         "id"=>auth()->user()->id
                   ]);   
    }


    public function Logout()
    {
      auth()->user()->tokens()->delete();
       return response()->json([
                       "status"=>true,
                        "message"=>"Logout",
                        
                   ]);
    }
}
