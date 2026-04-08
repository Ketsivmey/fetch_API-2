<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Stmt\TryCatch;
use Symfony\Component\Console\Input\Input;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Facades\JWTAuth;

class UserController extends Controller
{
   public function Register(Request $request){
    $input=$request->validate([
        'name' => 'required',
        'email' => 'required|email',
        'password' => 'required|min:6'
    ]);
    $input['password']=Hash::make($request->password);
    if($request->hasFile('profile')){
        $file=$request->file('profile');
        $filename=$file->getClientOriginalName();
        $file->move('upload',$filename);
        $input['profile']=url('upload/'.$filename);
    }
    $insert= User::create($input);
    $token=JWTAuth::fromUser($insert);
    if($insert){
        return response()->json([
            'status' => 201,
            'message' => 'Register account success.',
            'token' => $token
        ]);
    }
   }
  public function Getuser(){
    $users = User::all();

    return response()->json([
        'status' => 200,
        'users' => $users
    ]);
}

   public function Editusers(Request $request,$id){
       $input=$request->validate([
        'name' => 'required',
        'email' => 'required|email',
        'password' => 'required|min:6'
    ]);
    $input['password']=Hash::make($request->password);
    if($request->hasFile('profile')){
        $file=$request->file('profile');
        $filename=$file->getClientOriginalName();
        $file->move('upload',$filename);
        $input['profile']=url('upload/'.$filename);
    }
    $update=User::query()->where('id',$id)->update($input);
     if($update){
        return response()->json([
            'status' => 201,
            'message' => 'Register account success.',
        ]);
    }else{
        return response()->json([
            'status' => 404,
            'message' => 'Update account Not success.',
        ]);
    }
   }
 public function Deleteusers($id){
    User::findOrFail($id)->delete();

    return response()->json([
        'status' => 200,
        'message' => 'Delete account success.'
    ]);
}

        public function Detailusers($id){
            $user = User::findOrFail($id);

            return response()->json([
                'status' => 200,
                'user' => $user
            ]);
        }

 public function Searchusers($name){
    $result = User::where('name', 'LIKE', "%$name%")->get();

    return response()->json([
        'status' => 200,
        'users' => $result
    ]);
}

   public function Login(Request $request){
    $credentials=$request->validate([
         'email' => 'required|email',
         'password' => 'required'
    ]);
      if(!$token=JWTAuth::attempt($credentials)){
        return response()->json([
             'status' => 401,
            'message' => 'Invalid email or password.'
        ]);
      }
      return response()->json([
           'status' => 200,
        'message' => 'Login success.',
        'token' => $token,
         'role' => auth()->user()->role
      ]);

   }
public function Logout(){
    try {
        $token = JWTAuth::getToken();

        if (!$token) {
            return response()->json([
                'status' => 401,
                'message' => 'Token not provided or invalid.'
            ], 401);
        }

        JWTAuth::invalidate($token); // Blacklist the token

        return response()->json([
            'status' => 200,
            'message' => 'User successfully logged out.'
        ]);
    } catch (JWTException $e) {
        return response()->json([
            'status' => 500,
            'message' => 'Failed to logout, please try again.'
        ], 500);
    }
}


}
