<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    // Register
    public function register(Request $request)
    {
        $user = User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>Hash::make($request->password)
        ]);

        return response()->json($user);
    }

    // Login
    // public function login(Request $request)
    // {
    //     $user = User::where('email',$request->email)->first();

    //     if(!$user || !Hash::check($request->password,$user->password)){
    //         return response()->json(['message'=>'Invalid login']);
    //     }

    //     return response()->json(['message'=>'Login success']);
    // }

    public function login(Request $request)
{
    $user = User::where('email', $request->email)->first();

    if (!$user || !Hash::check($request->password, $user->password)) {
        return response()->json(['message' => 'Invalid login']);
    }

    // Create token
    $token = $user->createToken('api-token')->plainTextToken;

    return response()->json([
        'message' => 'Login successfully!',
        'token' => $token,
        'user' => $user
    ]);
}

    // // Forgot Password
    // public function forgotPassword(Request $request)
    // {
    //     $token = Str::random(60);

    //     DB::table('password_resets')->insert([
    //         'email'=>$request->email,
    //         'token'=>$token,
    //         'created_at'=>now()
    //     ]);

    //     $link = url('/reset-password/'.$token);

    //     Mail::raw("Reset password: ".$link,function($message) use ($request){
    //         $message->to($request->email)
    //         ->subject('Reset Password');
    //     });

    //     return response()->json(['message'=>'Email sent']);
    // }

    // Forgot Password
public function forgotPassword(Request $request)
{
    $token = Str::random(60);

    DB::table('password_resets')->insert([
        'email' => $request->email,
        'token' => $token,
        'created_at' => now()
    ]);

    $link = url('/reset-password/'.$token);

    Mail::raw("Reset password: ".$link, function($message) use ($request) {
        $message->to($request->email)
                ->subject('Reset Password');
    });

    // Return token in response for Postman testing
    return response()->json([
        'message' => 'Email sent',
        'token' => $token,        // <--- added this
        'reset_link' => $link     // optional, also shows the link
    ]);
}

    // Reset Password
    // public function resetPassword(Request $request)
    // {
    //     $data = DB::table('password_resets')
    //     ->where('token',$request->token)
    //     ->first();

    //     if(!$data){
    //         return response()->json(['message'=>'Invalid token']);
    //     }

    //     User::where('email',$data->email)
    //     ->update([
    //         'password'=>Hash::make($request->password)
    //     ]);

    //     DB::table('password_resets')
    //     ->where('email',$data->email)
    //     ->delete();

    //     return response()->json(['message'=>'Password reset success']);
    // }

    // Reset Password
    public function resetPassword(Request $request, $token)
    {
        // 1️⃣ Find token in password_resets table
        $reset = DB::table('password_resets')->where('token', $token)->first();

        if (!$reset) {
            return response()->json(['message' => 'Invalid token'], 400);
        }

        // 2️⃣ Find user by email
        $user = User::where('email', $reset->email)->first();
        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        // 3️⃣ Update user password
        $user->password = bcrypt($request->password);
        $user->save();

        // 4️⃣ Delete the token so it can't be used again
        DB::table('password_resets')->where('token', $token)->delete();

        return response()->json(['message' => 'Password successfully reset']);
    }

}
