<?php

namespace App\Traits;

use Illuminate\Support\Facades\Auth;
use App\Models as Models;
use Carbon\Carbon;

trait HelperTrait {
    public static function getCreatedByName($admin){
        return Models\Admin::where('status', 'active')->where('id', $admin)->first()->user_name;
    }
    public static function getCreatedAtDateTime($date){
        return Carbon::createFromTimestamp(strtotime($date))->setTimezone('Asia/Kolkata')->format('d-m-Y h:i A');
    }
    public static function getCreatedAtDate($date){
        return Carbon::createFromTimestamp(strtotime($date))->setTimezone('Asia/Kolkata')->format('d-m-Y');
    }
    public static function getCurrentDate(){
        return Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d');
    }

    public function checkMobileExists($user_id, $mobile){
        return Models\User::whereNotNull('mobile_verified_at')->where(function ($query) use ($mobile) {
            $query->where('mobile', $mobile);
        })
        ->when($user_id, function ($query) use ($user_id) {
            $query->where('id', '!=', $user_id);
        })->exists();
    }
    
    public function checkEmailExists($user_id, $email){
        return Models\User::whereNotNull('email_verified_at')->where(function ($query) use ($email) {
            $query->where('email', $email);
        })
        ->when($user_id, function ($query) use ($user_id) {
            $query->where('id', '!=', $user_id);
        })->exists();
    }

    public function generateOTP(){
        $otp = '';
        for ($i = 0; $i < 6; $i++) {
            $otp .= rand(1, 9); 
        }
        return $otp;
    }
}