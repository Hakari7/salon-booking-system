<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function service()
    {
        $categories = Category::select('categories.*')->get();
        $services = Service::select('services.*', 'categories.category_name')->leftjoin('categories', 'services.category_id', 'categories.category_id')->get();
        return view('admin.service', compact('categories', 'services'));
    }

    public function create(Request $request)
    {
        $this->validatefunction($request);

        $data = [
            'category_id' => $request->category,
            'service_name' => $request->name,
            'slug'         => Str::slug($request->name),
            'price' => $request->price,
            'title' => $request->title,
            'duration' => $request->duration,
            'description' => $request->description,
        ];

        if ($request->hasFile('image')) {

            $img = uniqid() . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path() . '/img/', $img);
            $data['image'] = $img;
        }
        Service::create($data);
        return to_route('admin.service')->with('success', 'Service Created successfully');;
    }



    function validatefunction($request)
    {
        $request->validate(
            [
                'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp',
                'name' => 'required',
                'category' => 'required',
                'price' => 'required',
                'title' => 'required',
                'duration' => 'required',
                'description' => 'required',
            ]
        );
    }

    public function edit($id)
    {
        $services = Service::select('services.*', 'categories.category_name')->leftjoin('categories', 'services.category_id', 'categories.category_id')->where('service_id', $id)->first();
        $categories = Category::select()->get();

        return view('admin.serviceedit', compact('services', 'categories'));
    }

    public function update(Request $request)
    {

        $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp',
            'name' => 'required',
            'category' => 'required',
            'price' => 'required',
            'title' => 'required',
            'duration' => 'required',
            'description' => 'required',
        ]);

        $data = [
            'category_id' => $request->category,
            'service_name' => $request->name,
            'price' => $request->price,
            'title' => $request->title,
            'duration' => $request->duration,
            'description' => $request->description,
        ];

        $oldImage = $request->oldImage;

        if ($request->hasFile('image')) {
            $oldPath = public_path('img/' . $oldImage);

            if ($oldImage && is_file($oldPath)) {
                unlink($oldPath);
            }

            // upload new image
            $file = uniqid() . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('img'), $file);
            $data['image'] = $file;
        } else {
            $data['image'] = $oldImage;
        }

        Service::where('service_id', $request->serviceid)->update($data);

        return to_route('admin.service')->with('success', 'Service updated successfully');
    }

    public function delete($id)
    {
        $service = Service::where('service_id', $id)->first();

        if ($service && $service->image) {
            $path = public_path('img/' . $service->image);
            if (is_file($path)) {
                unlink($path);
            }
        }

        Service::where('service_id', $id)->delete();

        return redirect()->back()->with('success', 'Service deleted!');
    }

    // Customer side
    public function servicelist()
    {
        $categories = Category::all();

        $services = Service::when(request('categoryId'), function ($query) {
            $query->where('category_id', request('categoryId'));
        })->get();

        return view('user.services', compact('services', 'categories'));
    }


    public function servicedetail($slug)
    {
       $service = Service::where('slug', $slug)->firstOrFail();
        return view('user.servicedetail', compact('service'));
    }
}
