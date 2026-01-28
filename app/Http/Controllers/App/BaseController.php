<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Traits\HelperTrait;

class BaseController extends Controller
{
    use HelperTrait;

    public function sendResponse($message, $data, $cookie=''){
        $response = [
            'success' => true,
            'message' => $message,
            'data' => $data,
            // 'app_config' => $this->get_app_configuration(),
        ];

        if(!empty(Auth::user())){
            // $response['is_plan_active'] =  Auth::user()->is_plan_active ? true : false;
            $response['is_disabled'] =  Auth::user()->status == 'inactive' ? true : false;
            $response['is_deleted'] =  !empty(Auth::user()->deleted_at) ? true : false;
        }
        if(!$cookie)
            return response()->json($response, 200);
        return response()->json($response, 200)->withCookie($cookie);
    }

    public function sendError($message, $data = [], $code = 404){
    	$response = [
            'success' => false,
            'message' => $message,
            'is_disabled' => !empty(Auth::user()) ? Auth::user()->deleted_at != null || Auth::user()->status == 'inactive' : false,
            // 'app_config' => $this->get_app_configuration(),
        ];
        if(!empty($data)){
            $response['data'] = $data;
        }
        return response()->json($response, $code);
    }
}
