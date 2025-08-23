<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class PostController extends Controller
{
    public function index(){

        $posts = Post::all();
        return view('posts.index',['posts' => $posts]);
    }

    public function create(){
        return view('posts.create');
    }

    public function store(Request $request){

        try {
            $post = new Post;
            $post->title = $request->title;
            $post->content = $request->content;
            $post->status = 'published';
            $post->save();

            return redirect('/posts')->with('success','게시글이 성공적으로 저장되었습니다');
        } catch (\Throwable $th) {
            return redirect('/posts')->with('error','게시글이 저장 에러');
        }
    }

    // 수정 폼 이동
    public function edit($id){
        $post = Post::find($id);

        return view('posts.edit',['post'=>$post]);
    }

    // 수정 폼에서 업데이트
    public function update($id,Request $request){
        try {
            $post =  Post::find($id);

            $post->title = $request->title;
            $post->content = $request->content;

            $post->save();

            return redirect('/posts')->with('success','게시글이 성공적으로 저장되었습니다');

        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function destroy($id){
        try {
            $post = Post::find($id);

            $post->delete();
            return redirect('/posts')->with('success','게시글이 성공적으로 삭제되었습니다');
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
