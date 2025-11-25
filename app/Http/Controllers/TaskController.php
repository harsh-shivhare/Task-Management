<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
class TaskController extends Controller
{  // this is my funcation 
    public function add(){

      return view('task.add'); 
    }
    public function store(Request $request){
       // dd($request->all());               it is use for chek the data  from form
       $data = array('title'=>$request->title, 'descripation'=>$request->descripation );
       $insert = Task::create($data);
        if($insert==true){
        return redirect('task-add')->with('success','successfully add');
    }else{
        return redirect('task-add')->with('error','failed to add');
        }

}
public function delete(Request $request, $id){
   $delete=Task::where('id',$id)->delete();
   if ($delete==true) {
        return redirect('task-list')->with('success','successfully deleted');
   }else{
             return redirect('task-list')->with('error','failed to delete');
   }
}

public function list(Request $request){
    $data=Task::get();
   
    return view('task.list',compact('data')); 
}


}