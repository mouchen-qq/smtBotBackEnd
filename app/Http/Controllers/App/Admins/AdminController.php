<?php

namespace App\Http\Controllers\App\Admins;

use Validator;
use App\Enums\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $admins = User::query();
        $admins->role(Role::ADMIN);
        if (!empty($request->search)) {
            $value = $request->search;
            $admins->where(function($query) use ($value){
                $query->where('id',$value)
                ->orWhere('name','LIKE',"%{$value}%")
                ->orWhere('email','LIKE',"%{$value}%")
                ->orWhere('phone',$value);
            });
        }

        $admins = $admins->latest()->paginate();

        return view('admin.admins.index', compact('admins'));

    }

    public function create()
    {
        return view('admin.admins.create');
    }
    
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [

            'name'=>'required',
            'phone'=>'required',
            'email'=>'required|unique:users,email',
            'password'=>'required',

        ]);
        if ($validator->fails()) {
            
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);

        }else{
            $user = User::create($request->all());
            if ($user) {
                $user->markEmailAsVerified();

                $role = [Role::ADMIN]; 
                $user->assignRole($role); 

                return response()->json([
                    'status' => true,
                    'message' => 'تم إنشاء المشرف بنجاح',
                    'redirect' => route('admin.admins.edit', $user->id)
                ]);
            }
            return response()->json([
                'status' => false, 
                'error' => __('something wrong!')
            ]);
        }
    }
    
    public function edit(Request $request, $id)
    {
        $item = User::find($id);
        return view('admin.admins.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $user = User::find($id);

        $validator = Validator::make($request->all(), [

            'name'=>"required",
            'phone'=>"required",
            'email'=>"required|unique:users,email,$user->id",

        ]);
        if ($validator->fails()) {
            
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);

        }else{
       
            $update = $user->update($request->except('password'));

            if($request->password != null){
                $user->update([
                    'password'=>Hash::make($request->password),    
                    'remember_token' => null           
                ]);  
            }
            if ($update) {
                return response()->json([
                    'status' => true,
                    'message' => 'تم تعديل المشرف بنجاح'
                ]);
            }
            return response()->json([
                'status' => false,
                'error' => __('something wrong!')
            ]);
        }
    }
    
    public function destroy(Request $request, $id)
    {
        $user = User::find($id);

        if ($user) {
          
            $user->delete();

            return response()->json([
                'status' => true,
                'message' => 'تم حدف المشرف بنجاح'
            ]);
        }
        return response()->json([
            'status' => false,
            'message' => __('something wrong!')
        ]);
    }
}
