<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;


use App\Models\RoleFunction;
use App\Models\RoleModule;
use App\Models\MFunction;
use App\Models\Module;
use App\Models\Role;

use DB;

class RoleController extends Controller
{
    public function all(Request $request){
        $searchv   = $request->get('searchv',false);

        try {

            $roles = Role::select('id as key','name as value');

            return response()->json(array(
                'status'  => true,
                'message' => null,
                'roles'   => $roles->where('deleted_at', null)->get()
            ));
        } catch (Exception $e) {
            return response()->json(array(
                'status' => false,
                'message' => null
            ));  
        }
    }

}
