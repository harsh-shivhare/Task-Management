<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
class HomeController extends Controller
{
   /*
   
   */ 
   public function registrationPage(){
     return view('registration');
   }
    /*it is funcation that store the data 
    */
   public function registrationStore(Request $request){  
        $data = array(
        'name'=>'arsh',
        'email'=>$request->email, 
        'password'=>$request->password
        );
        $insert = User::create($data);
        if($insert==true){
        return redirect('registration')->with('success','successful register');

        }else{
        return redirect('registration')->with('error','failed to register');
        }
   }


}
 
