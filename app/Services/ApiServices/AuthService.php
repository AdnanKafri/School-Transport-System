<?php

namespace App\Services\ApiServices;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Traits\ApiResponseTrait;


class AuthService {
    //trait customize the methods for successful , failed , authentecation responses.
    use ApiResponseTrait;
    /**
     * function to login users
     * @return /Illuminate\Http\JsonResponse if have an error
     */
    public function login($credentials){
        // This method authenticates a user with their email and password. 
        //When a user is successfully authenticated, the Auth facade attempt() method returns the JWT token. 
        //The generated token is retrieved and returned as JSON with the user object
        try {
            $authCredentials = [
                'email' => $credentials['email'],
                'password' => $credentials['password'],
            ];

            $token = Auth::guard('api')->attempt($authCredentials);
            if (!$token) {
                //throw new(, 401);
                throw new \Exception('اسم المستخدم أو كلمة المرور غير صحيحة' , 401);
            }
        $user = Auth::guard('api')->user(); // تأكد من استرجاع المستخدم من الحارس الصحيح
        
        //من أجل تخزين توكين الفايربيز الخاص باليوزر الذي يسجل دخوله لأول مرة
        if (!empty($credentials['fcm_token'])) {
            $user->update(['fcm_token' => $credentials['fcm_token']]);
        }

        return ['token' => $token, 'user' => $user];
        } catch (\Exception $e) { Log::error($e->getMessage()); return $this->failed_Response($e->getMessage(), 401);
        }catch (\Throwable $th) { Log::error($th->getMessage()); return $this->failed_Response('Something went wrong with login', 400);}
    }
//========================================================================================================================
    /**
     * function to logout users
     * @return /Illuminate\Http\JsonResponse if have an error
     */
    public function logout(){
        try {
            Auth::logout();
            return true;
        } catch (\Throwable $th) { Log::error($th->getMessage()); return $this->failed_Response('Something went wrong with logout', 400);}
    }
//========================================================================================================================
    /**
     * function to refresh token
     * @return /Illuminate\Http\JsonResponse if have an error
     */
    public function refresh(){
        try {
            $token = Auth::refresh();
            $user = Auth::setToken($token)->user();
            return [
                'user' => $user,
                'token' => $token,
            ];

        } catch (\Throwable $th) { Log::error($th->getMessage()); return $this->failed_Response('Something went wrong with refresh token', 400);}
    }
//========================================================================================================================
}