<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function categoryServices(){
        $categories = Category::paginate(10);
        return view('admin.category',compact('categories'));

    }

    public function create(request $request){

        $validateCategory = $request->validate([
            'categoryName' => 'required|max:255|unique:categories,category_name',
        ],
        [
            'categoryName.required' => '***Please Enter Category Name',
        ]);

       if ($validateCategory) {
        Category::create(['category_name' => $validateCategory['categoryName']]);
        return to_route('admin.category.services');
       }
    }

    public function delete($id){
        Category::where('category_id',$id)->delete();
        return to_route('admin.category.services');
    }

    public function edit($id){
        $category = Category::where('category_id',$id)->first();
        $categories = Category::all();
        return view('admin.categoryedit',compact('category','categories'));
    }

    public function update(Request $request){
        $validateUpdate = $request->validate([
            'categoryName' => 'required|max:255|unique:categories,category_name',
        ],
        [
            'categoryName.required' => '***Please Enter Category Name',
        ]);

        if($validateUpdate){
            Category::where('category_id',$request->categoryid)->update(['category_name'=>$request->categoryName]);

            return to_route('admin.category.services');
        }
    }

}
