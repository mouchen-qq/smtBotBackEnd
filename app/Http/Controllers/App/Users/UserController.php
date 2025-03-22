<?php

namespace App\Http\Controllers\App\Users;

use Validator;
use App\Enums\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::query();
        $users->role(Role::CUSTOMER);
        if (!empty($request->search)) {
            $value = $request->search;
            $users->where(function($query) use ($value){
                $query->where('id',$value)
                ->orWhere('name','LIKE',"%{$value}%")
                ->orWhere('email','LIKE',"%{$value}%")
                ->orWhere('phone',$value);
            });
        }

        $users = $users->latest()->paginate();

        return view('admin.users.index', compact('users'));

    }

    public function create()
    {
        return view('admin.users.create');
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

                $role = [Role::CUSTOMER]; 
                $user->assignRole($role); 

                return response()->json([
                    'status' => true,
                    'message' => 'تم إنشاء العميل بنجاح',
                    'redirect' => route('admin.users.edit', $user->id)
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
        return view('admin.users.edit', compact('item'));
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
                    'message' => 'تم تعديل العميل بنجاح'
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
                'message' => 'تم حدف العميل بنجاح'
            ]);
        }
        return response()->json([
            'status' => false,
            'message' => __('something wrong!')
        ]);
    }
}
