<?php

namespace App\Http\Controllers;

use App\Http\Resources\FoodResources;
use App\Models\Foods;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FoodsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $food = new Foods();
        $data = $food->get();
        return response()->json([
            "result"=> true,
            "message"=> "All FOODS",
            "data"=>FoodResources::collection($data)
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'image'=> ['required','file','mimetypes:image/png,image/jpeg','max:2048'],
            'name'=> ['required','string','max:255'],
            'description'=> ['required','string','max:255'],
            'price'=> ['required','numeric','min:0'],
            'category'=>['required','string','max:255']
        ]);
        $image = "imgFoods/no_image.png";
        if($request->hasFile("image")){
            $image = $request->file("image")->store("foods",['disk'=>'public']);
        }
        $food = new Foods();
        $food->image = $image;
        $food->name = $request->name;
        $food->descriptions = $request->description;
        $food->price = $request->price;
        $food->category = $request->category;

        $food->save();
        return response()->json([
            "result"=>true,
            "message" => "Foods Created successful !",
            "data"=>$food
        ]);
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update($id,Request $request)
    {
        $request->merge(['id'=>$id]);
        $request->validate([
            "id"=> ['required','integer','min:0',"exists:foods,id"],
            'image'=>['required','file','mimetypes:image/png,image/jpeg','max:2048'],
            "name"=>['required','string','max:255'],
            'price'=>['required','numeric','min:0'],
            'description'=>['nullable','string','max:255'],
            'category'=>['required','string','max:255']            
        ]);
        $food = new Foods();
        $newImage = null;
        $image = null;
        if($request->hasFile('image')){
            $newImage = $request->file("image")->store("foods",['disk'=>'public']);
            $image = $food->where('id',$id)->first('image')->image;
            Storage::disk('public')->delete($image);
        }
        $data = $request->only("image","name","price","description","category");
        if($newImage){
            $data['image'] = $newImage;
        }
        $food->where("id",$id)->update($data);

        return response()->json([
            "result"=>true,
            "message"=>"The data update successful !",
            "data"=>null
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id, Request $request)
    {
        $request->merge(['id'=>$id]);
        $request->validate([
            'id'=>['required','integer','min:0','exists:foods,id']
        ]);
        $food = new Foods();
        $image = ($food->where('id',$id)->first(['image']))->image;
        if($image!="imgFoods/no_image.png"){
            Storage::disk("public")->delete($image);
        }
        $food->where('id',$id)->delete();

        return response()->json([
            "result"=>true,
            "message"=>"The data deleted successful !",
            "data"=>null
        ]);
    
    }
}
