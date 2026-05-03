<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Todo;
use App\Http\Requests\CategoryRequest;

class CategoryController extends Controller
{
    public function index(){
        $categories=Category::all();
        return view('category',['categories'=>$categories]);
    }
    public function store(CategoryRequest $request){
        $cate=$request->only(['name']);
        Category::create($cate);
        return redirect('/categories')->with('message','カテゴリを1件作成しました');
    }

    public function update(CategoryRequest $request){
        $cate=$request->all();
        $cate_data=Category::find($cate['id']);
        $cate_data->name=$cate['name'];
        $cate_data->save();
        return redirect('/categories')->with('message','カテゴリ名を1件修正しました');
    }
    public function destroy(Request $request){
        $cate=$request->only(['id']);
        Category::destroy($cate['id']);
        return redirect('/categories')->with('message','カテゴリを1件削除しました');
    }
}
