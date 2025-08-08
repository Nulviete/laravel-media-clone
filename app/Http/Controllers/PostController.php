<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostCreateRequest;
use App\Http\Requests\PostUpdateRequest;
use App\Models\Category;
use App\Models\Post;
use DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Log;
use Str;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {


        $user = Auth::user();

        $query = Post::with(['user', 'media'])
        ->where('published_at', '<=', now())
        ->withCount('claps')
        ->orderBy('created_at', 'DESC');

        // If the user is authenticated, get the posts from users they follow
        if ($user) {
            $ids = $user->following()->pluck('users.id');
            $query = $query->whereIn('user_id', $ids);
        }

        $posts = $query->simplePaginate(5);

        return view("post.index", [
            'posts' => $posts,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::get();
        return view('post.create', [
            'categories'=> $categories,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PostCreateRequest $request)
    {
        $data = $request->validated();

        // $image = $data['image'];

        // removes image from data
        // unset($data['image']);

        $data['user_id'] = Auth::user()->id;


        // $imagePath = $image->store('posts', 'public');
        // $data['image'] = $imagePath;

        $post = Post::create($data);

        $post->addMediaFromRequest('image')
            ->toMediaCollection();



        return redirect()->route('dashboard');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $username, Post $post)
    {
        return view('post.show', [
            'post'=> $post,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        // Check if the authenticated user is the owner of the post
        if (Auth::user()->id !== $post->user_id) {
            abort(403);
        }
        $categories = Category::get();
        return view('post.edit', [
            'post' => $post,
            'categories'=> $categories,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PostUpdateRequest $request, Post $post)
    {
        // Check if the authenticated user is the owner of the post
        if (Auth::user()->id !== $post->user_id) {
            abort(403);
        }

        $data = $request->validated();

        $post->update($data);

        if ($request->hasFile('image') ?? false) {
            $post->clearMediaCollection();
            $post->addMediaFromRequest('image')
                ->toMediaCollection();
        }

        return redirect()->route('myPosts')->with('success', 'Post updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        // Check if the authenticated user is the owner of the post
        if (Auth::user()->id !== $post->user_id) {
            abort(403);
        }

        $post->delete();

        return redirect()->route('dashboard')->with('success', 'Post deleted successfully.');
    }

    public function category(Category $category)
    {
        $user = Auth::user();
        $query = $category->posts()
            ->where('published_at', '<=', now())
            ->with(['user', 'media'])
            ->withCount('claps')
            ->orderBy('created_at', 'DESC');

        if ($user) {
            $ids = $user->following()->pluck('users.id');
            $query = $query->whereIn('user_id', $ids);
        }
        $posts = $query->paginate(5);


        return view('post.index', [
            'posts' => $posts,
        ]);
    }


    public function myPosts()
    {
        $user = Auth::user();
        $posts = $user->posts()
            ->with(['user', 'media'])
            ->withCount('claps')
            ->orderBy('created_at', 'DESC')
            ->simplePaginate(5);

        return view('post.index', [
            'posts' => $posts,
        ]);
    }
}
