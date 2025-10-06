<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request){
        $request->validate([
            "fullname"=>["required","string","min:3","max:255"],
            "gender"=>["required","string","min:1","max:7"],
            'phone' => ['required', 'digits_between:8,10','unique:users,phone'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            "password"=>['required','string','min:4','confirmed']
            
            
        ]);
        $user=User::create([
            "name"=>$request->fullname,
            "gender"=>$request->gender,
            "phone"=>$request->phone,
            "email"=>$request->email,
            "password"=>Hash::make($request->password)

        ]);
        $token = $user->createToken("auth_token")->plainTextToken;
        return response()->json([
            "result" => true,
            "message" =>"Register successfully !",
            "data"=>$token
        ]);
    }
    public function login(Request $request){
        $request->validate([
            "email"=>['required','email','max:255'],
            "password"=>['required','string','min:4']
        ]);
        $user=User::where('email',$request->email)->first();
        if(!$user || !Hash::check($request->password,$user->password)){
            return response()->json([
                'result'=>false,
                "email"=>"Invalid email or password !",

            ]);
        }
        $token = $user->createToken("auth_token")->plainTextToken;
        return response()->json([
            "result"=>true,
            "message"=>"login successfully",
            "data"=>$token
        ]);
    }
    public function logout(Request $request){
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            "result"=>true,
            "message"=>"Logout successful !",
            "data"=>[]
        ]);
    }

}
