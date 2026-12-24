<?php

namespace App\Http\Controllers\API;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Post;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(['posts' => Post::all()], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validator::make(inputs,rules,error);
        $messages = [
            'required' => 'The :attribute field is required',
        ];
        $validator = Validator::make($request->all(),[
            'title' => 'required',
            'description' => 'required',
        ],$messages);

        if($validator->fails()){
            return response()->json(['msg' => $validator->errors()], 200);
        }else{
            $post = Post::create([
                'title' => $request->title,
                'description' => $request->description,
            ]);
            return response()->json(['post' => $post,'msg' => 'Data created Sucessfully'], 200);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $post = Post::find($id);
        return response()->json(['post' => $post], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $post = Post::findOrFail($id);
        $post->update([
            'title'=>$request->title,
            'description'=>$request->description,
        ]);

        return response()->json(['msg' => 'Update Sucess'], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $post = Post::findOrFail($id);
        $post->delete();

        return response()->json(['deletePost' => $post,'msg' => 'Delete Success'], 200);
    }
}
