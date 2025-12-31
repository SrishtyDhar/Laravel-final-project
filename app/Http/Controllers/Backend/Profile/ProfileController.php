<?php

namespace App\Http\Controllers\Backend\Profile;

use Illuminate\Http\Request;
use SweetAlert2\Laravel\Swal;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    //index
    public function index(){
        $authenticateUserInfo = Auth::user();
        return view('backend.profile.index', compact('authenticateUserInfo'));
    }
    // Store
    public function store(Request $request){
        $request->validate([
            'name'=> 'required',
            'email'=> 'required|unique:users,email,'. Auth::user()->id,
        ]);
        $authenticateUserUpdate = Auth::user();
        $authenticateUserUpdate->name = $request->name;
        $authenticateUserUpdate->email = $request->email;
        $authenticateUserUpdate->save();
        Swal::success([
        'title' => 'Information Updated',
        ]); 
        return back();
    }

    // Password Update
    public function passwordUpdate(Request $request){
        $request->validate([
            'current_password'=> 'required',
            
        ]);
        $passUpdate = Auth::user();
        if(!Hash::check($request->current_password, $passUpdate->password)){
            return back();
        }
        if($request->new_password != $request->confirm_password){
             return back();
        }
        $passUpdate->password = Hash::make($request->new_password);
        $passUpdate->save();
        Swal::success([
        'title' => 'Password Updated',
        ]); 
        return back();
    }

    // Image Update
    public function imageUpdate(Request $request){

        $authUserImage = Auth::user();
        

        if($request->hasFile('image')){
           $image = $request->file('image');
           $imgUniqueName = 'profile-' . time() . $image->getClientOriginalName();
           $image->storeAs('profile/', $imgUniqueName, 'public');
           $authUserImage->image = $imgUniqueName;
           $authUserImage->save();
           Swal::success([
           'title' => 'Image Updated',
           ]); 
           return back();
            
        }
    }
    
}
