<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\App\BaseController as BaseController;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use App\Models as Models;
use Validator;
use Hash;
use Illuminate\Support\Facades\Cookie;

class AuthController extends BaseController
{
    public function send_otp(Request $request){
        $rules = [
            'module' => 'required|in:' . implode(',', config('constant.send_otp')),
            'mobile' => 'required|digits:10',
        ];

        $messages = ['module.in' => 'The module must be one ' . implode(', ', config('constant.send_otp'))];
        $validator = Validator::make($request->all(), $rules, $messages);
        if($validator->fails())
            return $this->sendError('Validation Error.', $validator->errors(), 422);       

        if($request->module === 'register' && $this->checkMobileExists($request->user_id, $request->mobile))
            return $this->sendError('This phone number has already been taken.', '', 422);   

        if($request->module === 'forgot_password' && !$this->checkMobileExists($request->user_id, $request->mobile))
            return $this->sendError('User not found.', '', 422);   
        
        $otp = $this->generateOTP();
        Models\Otp::updateOrCreate(
            ['mobile' => $request->mobile],
            [
                'otp' => $otp,
                'expires_at' => now()->addMinutes(config('constant.otp_expires_in')),
            ]
        );

        return $this->sendResponse('We have send an OTP to your mobile, it is valid for 5 minutes only.', $otp);
    }

    public function register(Request $request){
        $rules = [
            'mobile' => 'required|digits:10',
            'email' => 'required|email:rfc,dns',
            'password' => 'required|string|min:8',
            'confirm_password' => 'required|same:password',
            'otp' => 'required|digits:6',
        ];
        
        $validator = Validator::make($request->all(), $rules);
        if($validator->fails())
            return $this->sendError('Validation Error.', $validator->errors(), 422);       
        
        if($this->checkMobileExists($request->user_id, $request->mobile))
            return $this->sendError('This phone number has already been taken.', '', 422);       
        if($this->checkEmailExists($request->user_id, $request->email))
            return $this->sendError('This email id has already been taken.', '', 422);       

        $checkOtp = Models\Otp::where('mobile', $request->mobile)->where('otp', $request->otp)->where('expires_at', '>', now())->orderBy('id', 'DESC')->first();
        if(!$checkOtp)
            return $this->sendError('Sorry, you have entered wrong OTP', '', 422);
        $checkOtp->delete();
        
        $user_input['role'] = 'user';
        $user_input['mobile'] = $request->mobile;
        $user_input['email'] = $request->email;
        $user_input['mobile_verified_at'] = now();
        $user_input['email_verified_at'] = now();
        $user_input['password'] = Hash::make($request->password);
        $user_input['last_login'] = now();
        $user_input['created_by'] = 'student';
        $user_input['created_ip_address'] = $request->ip();
        $user = Models\User::create($user_input);
        return $this->sendResponse('User register successfully.', '');
    }

    public function forgot_password(Request $request){
        $rules = [
            'mobile' => 'required|digits:10',
            'otp' => 'required|digits:6',
        ];
        
        $validator = Validator::make($request->all(), $rules);
        if($validator->fails())
            return $this->sendError('Validation Error.', $validator->errors(), 422);       
        
        $user = Models\User::whereNotNull('mobile_verified_at')->where('mobile', $request->mobile)->where('status', 'active')->first();
        if(!$user)
            return $this->sendError('This user is not exist.', '', 422);       

        $checkOtp = Models\Otp::where('mobile', $request->mobile)->where('otp', $request->otp)->where('expires_at', '>', now())->orderBy('id', 'DESC')->first();
        if(!$checkOtp)
            return $this->sendError('Sorry, you have entered wrong OTP', '', 422);
        $checkOtp->delete();

        $payload = [
            'user_id' => $user->id,
            'mobile' => $request->mobile,
        ];

        $cookie = Cookie::make('forgotPasswordSession', json_encode($payload), config('constant.forgot_password_cookie_expires_in'), '/', null,  true, true, false, 'Strict');
        return $this->sendResponse('Otp verified successfully.', '', $cookie);
    }
    
    public function reset_password(Request $request){
        $rules = [
            'password' => 'required|string|min:8',
            'confirm_password' => 'required|same:password',
        ];
        
        $validator = Validator::make($request->all(), $rules);
        if($validator->fails())
            return $this->sendError('Validation Error.', $validator->errors(), 422);       

        $session = $request->cookie('forgotPasswordSession');
        if(!$session)
            return $this->sendError('Invalid session! try again', '', 403);
        
        $session = json_decode($session);
        $user = Models\User::where('status', 'active')->where('mobile', $session->mobile)->first();
        if(!$user)
            return $this->sendError('User not found.', '', 422);       
        
        $user->password = Hash::make($request->password);
        $user->save();
        $cookie = Cookie::forget('forgotPasswordSession');
        return $this->sendResponse('Password reset successful.', '', $cookie);
    }

    public function login(Request $request){
        $session = $request->cookie('loginSession');
        if($session)
            return $this->sendError('Already login', '', 400);
        
        $session = json_decode($session);

        $rules = [
            'credential' => 'required',
            'password' => 'required',
        ];

        $messages = ['credential' => 'This field is required'];
        $validator = Validator::make($request->all(), $rules, $messages);
        if($validator->fails())
            return $this->sendError('Validation Error.', $validator->errors(), 422);       

        $credential = $request->credential;
        $isEmail = filter_var($credential, FILTER_VALIDATE_EMAIL);
        $loginField = $isEmail ? 'email' : 'mobile';

        $user = Models\User::where('role', 'user')->where($loginField, $request->credential)->select('id', 'role', 'mobile', 'email', 'password', 'mobile_verified_at', 'email_verified_at', 'status')->orderBy('created_at', 'desc')->first();
        if(!$user)
            return $this->sendError('Unauthorised.', 'Invalid Credentials', 401);
        if(!Hash::check($request->password, $user->password))
            return $this->sendError('Unauthorised.', 'Invalid Credentials', 401);

        Auth::login($user); 
        $user = Auth::user();
        if($user->mobile_verified_at == null)
            return $this->sendError('Unauthorised.', 'Mobile is not verified!', 403);
        if($user->email_verified_at == null)
            return $this->sendError('Unauthorised.', 'Email is not verified!', 403);
        unset($user->password, $user->mobile_verified_at, $user->email_verified_at);

        $cookie = Cookie::make('loginSession', json_encode($user), config('constant.login_cookie_expires_in'), '/', null,  true, true, false, 'Strict');
        return $this->sendResponse('User login successfully.', [$user], $cookie);
    }
}
