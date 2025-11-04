<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use App\Models\BlogPost;
use App\Models\BlogLike;
use App\Models\BlogComment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    // app/Http/Controllers/BlogController.php
public function index(Request $request)
{
    $blogs = BlogPost::published()
    ->when($request->filled('s'), function ($q) use ($request) {
        $term = '%'.$request->s.'%';
        $q->where(function($qq) use ($term) {
            $qq->where('titre', 'like', $term)
               ->orWhere('contenu', 'like', $term)
               ->orWhere('category', 'like', $term);
        });
    })
    ->when($request->filled('cat'), fn ($q) => $q->where('category', $request->cat))

    // 🔹 ADD THIS: filter by tag if present
    ->when($request->filled('tag'), function ($q) use ($request) {
        $q->whereHas('tags', fn($qq) => $qq->where('slug', $request->tag));
    })

    ->orderByDesc('date_publication')
    ->orderByDesc('id')
    ->paginate(9)
    ->withQueryString();


    // category => count
    $catCounts = BlogPost::query()
        ->selectRaw('category, COUNT(*) as c')
        ->whereNotNull('category')->where('category', '<>', '')
        ->groupBy('category')->orderBy('category')
        ->pluck('c', 'category'); // e.g. ['Décoration'=>34, ...]

        $categories = BlogPost::query()
  ->whereNotNull('category')->where('category','<>','')
  ->distinct()->orderBy('category')->pluck('category');
    // set of liked post IDs for the current user (for the tiny heart state)
    $likedSet = [];
if (auth()->check()) {
    $likedIds = DB::table('blog_likes')
        ->where('user_id', auth()->id())
        ->pluck('blog_post_id')
        ->all();
    $likedSet = array_fill_keys($likedIds, true);
}
    // 🔹 ADD THIS: tags for “Tags Populaires”
$popularTags = Tag::select('id','name','slug')
    ->withCount(['posts' => fn($q) => $q->published()])
    ->orderByDesc('posts_count')
    ->limit(20)
    ->get();

return view('blog', compact('blogs','categories','catCounts','likedSet','popularTags'));
}


    // /blog/{post}
    // BlogController@show
public function show(BlogPost $post)
{
    abort_if($post->date_publication && $post->date_publication->isFuture(), 404);

    $post->loadCount('likes')->load(['comments' => function($q){
        $q->latest();
    }, 'comments.user', 'admin']);

    $liked = auth()->check()
        ? $post->likes()->where('user_id', auth()->id())->exists()
        : false;

    $more = BlogPost::published()
        ->where('id','<>',$post->id)
        ->when($post->category, fn($q)=>$q->where('category',$post->category))
        ->latest('date_publication')->limit(3)->get();

        

    return view('blog.show', compact('post','more','liked'));
}

    // POST /blog/{post}/like
    // POST /blog/{post}/like
public function toggleLike(BlogPost $post)
{
    abort_unless(auth()->check(), 401);

    $key = ['user_id' => auth()->id(), 'blog_post_id' => $post->id];
    $liked = DB::table('blog_likes')->where($key)->exists();

    if ($liked) {
        DB::table('blog_likes')->where($key)->delete();
        $liked = false;
    } else {
        DB::table('blog_likes')->insert($key + ['created_at' => now(), 'updated_at' => now()]);
        $liked = true;
    }

    $count = DB::table('blog_likes')->where('blog_post_id', $post->id)->count();

    return response()->json(['liked' => $liked, 'count' => $count]);
}

// POST /blog/{post}/comments
public function storeComment(Request $request, BlogPost $post)
{
    $data = $request->validate([
        'body' => 'required|string|max:2000',
        'parent_id' => 'nullable|exists:blog_comments,id',
    ]);

    BlogComment::create([
        'blog_post_id' => $post->id,
        'user_id'      => $request->user()->id,
        'body'         => $data['body'],
        'parent_id'    => $data['parent_id'] ?? null,
    ]);

    return back()->with('ok','Commentaire ajouté.');
}



}