<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
class TaskController extends Controller
{  
    /*  Funcation name : add
        Descripation: show the add task page
        Author: Harsh
     */

    public function add(){
      return view('task.add'); 
    }

    /*
      Function name: store 
      Descrption: store task data in the database
      Author: Harsh
    */
    public function store(Request $request){          
    $request->validate([
    'title' => 'required|max:100',
    'descripation' => 'required|max:5000',
    ],[
    'title.required'=>'Title is required.'

    ]);

     $data = array('title'=>$request->title, 'descripation'=>$request->descripation);
     $insert = Task::create($data);
     if($insert==true){
        return redirect('task-list')->with('success','successfully add.');
     }else{
        return redirect('task-add')->with('error','failed to add.');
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

    /*  Funcation name : edit
        Descripation: show the page of the edit page
        Author: Harsh
     */

    public function edit(Request $request){
        return view('task.edit');

    }

}
