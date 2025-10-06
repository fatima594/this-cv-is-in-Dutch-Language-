<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\About;
use Illuminate\Support\Facades\Validator;

class AboutController extends Controller
{
    public function index(){
        $about_us = About::all();
        return response()->json($about_us);
    }

 public function store(Request $request){

    $user = auth()->user();

    $validator = Validator::make($request->all() , [
        'title'=>'required',
        'name'=>'required',
        'body'=>'required',
        'image'=>'required|image'
    ]);

    if($validator->Fails()){
        return response()->json([
            'message'=>'All Fields Are Required',
            'errors'=>$validator->messages(),
        ] , 422);
    }


    $imagePath = null;
    if($request->hasFile('image')){
       $image = $request->file('image');

       $imagePath = $image->store('aboutapi' , 'public');
    }


    $about = About::create([
        'title'=>$request->title,
        'name'=>$request->name,
        'body'=>$request->body,
        'image'=>$imagePath,

    ]);


    return response()->json([
        'message'=> 'About Created Successfully',
        'about'=>$about,
    ] , 201);



 }


public function update(Request $request , $id){

    $validator = Validator::make($request->all() , [
        'title'=>'required|string',
        'name'=>'required|string',
        'body'=>'required|string',
        'image' => 'nullable|image',
    ]);

   if ($validator->fails()) {
    return response()->json([
        'message' => 'Validation Failed',
        'errors'  => $validator->messages(),
    ], 422);
}

   $imagePath = null;
    if($request->hasFile('image')){
       $image = $request->file('image');

       $imagePath = $image->store('aboutapi' , 'public');
    }

    $about = About::findOrFail($id);


    $about->update([
        'title'=>$request->title,
        'name'=>$request->name,
        'body'=>$request->body,
        'image'=>$imagePath,
    ]);

    return response()->json([
        'message'=>'About Us Updated Successfully',
        'about'=>$about,
    ]);
}


public function destroy($id){

    $about = About::findOrFail($id);
    $about->delete();

    return response()->json(['message'=>'About Us Deleted Successfully']);
}

}
