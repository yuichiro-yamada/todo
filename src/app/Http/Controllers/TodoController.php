<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Todo;
use App\Http\Requests\TodoRequest;

class TodoController extends Controller
{
    public function index(){
        $todos=Todo::all();
        $categories=Category::all();
        return view('index',['todos'=>$todos,'categories'=>$categories]);
    }
    public function store(TodoRequest $request){
        Todo::create([
            'content'=>$request->content,
            'category_id'=>$request->category_id,
        ]);
        return redirect('/')->with('message','Todoを作成しました');
    }
    public function update(TodoRequest $request){
        $todo_data=Todo::find($request->id);
        $todo_data->content=$request->content;
        $todo_data->category_id=$request->category_id;
        $todo_data->save();
        return redirect('/')->with('message','Todoを1件修正しました');
    }
    public function destroy(TodoRequest $request){
        $todo=$request->only(['id']);
        Todo::destroy($todo['id']);
        return redirect('/')->with('message','Todoを1件削除しました');
    }
    public function search(Request $request){
        $todos = Todo::with('category')->CategorySearch($request->category_id)->KeywordSearch($request->keyword)->get();
        $categories = Category::all();
        return view('index', compact('todos', 'categories'));
    }
}
