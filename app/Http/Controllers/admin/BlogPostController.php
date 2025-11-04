<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Tag;                 // ⬅️ add
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;         // ⬅️ add

class BlogPostController extends Controller
{
    public function index(Request $request)
    {
        $q = BlogPost::query()
            ->when($request->filled('s'), function ($query) use ($request) {
                $s = $request->input('s');
                $query->where(function ($qq) use ($s) {
                    $qq->where('titre', 'like', "%{$s}%")
                       ->orWhere('category', 'like', "%{$s}%");
                });
            })
            ->orderByDesc('date_publication')
            ->orderByDesc('id');

        $posts = $q->paginate(12)->withQueryString();

        return view('admin.blog.index', compact('posts'));
    }

    public function create()
    {
        return view('admin.blog.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'titre'            => ['required','string','max:255'],
            'contenu'          => ['required','string'],
            'date_publication' => ['required','date'],
            'category'         => ['nullable','string','max:120'],
            'image'            => ['nullable','image','mimes:png,jpg,jpeg,webp','max:4096'],
            'tags'             => ['nullable','string','max:500'],   // ⬅️ add
        ]);

        $data['user_admin_id'] = Auth::id();

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('blog', 'public');
        }

        $post = BlogPost::create($data);

        // ⬅️ sync tags
        $this->syncTags($post, $request->input('tags'));

        return redirect()->route('admin.blog.index')
            ->with('success', 'Article créé avec succès.');
    }

    public function edit(BlogPost $post)
    {
        return view('admin.blog.edit', compact('post'));
    }

    public function update(Request $request, BlogPost $post)
    {
        $data = $request->validate([
            'titre'            => ['required','string','max:255'],
            'contenu'          => ['required','string'],
            'date_publication' => ['required','date'],
            'category'         => ['nullable','string','max:120'],
            'image'            => ['nullable','image','mimes:png,jpg,jpeg,webp','max:4096'],
            'delete_image'     => ['nullable','boolean'],
            'tags'             => ['nullable','string','max:500'],   // ⬅️ add
        ]);

        if ($request->boolean('delete_image') && $post->image_path) {
            try { Storage::disk('public')->delete($post->image_path); } catch (\Throwable $e) {}
            $data['image_path'] = null;
        }

        if ($request->hasFile('image')) {
            if ($post->image_path) {
                try { Storage::disk('public')->delete($post->image_path); } catch (\Throwable $e) {}
            }
            $data['image_path'] = $request->file('image')->store('blog', 'public');
        }

        $post->update($data);

        // ⬅️ sync tags
        $this->syncTags($post, $request->input('tags'));

        return redirect()->route('admin.blog.index')
            ->with('success', 'Article mis à jour.');
    }

    public function destroy(BlogPost $post)
    {
        if ($post->image_path) {
            try { Storage::disk('public')->delete($post->image_path); } catch (\Throwable $e) {}
        }
        $post->delete();

        return back()->with('success', 'Article supprimé.');
    }

    /**
     * Create/attach tags from a comma/semicolon list.
     */
    private function syncTags(BlogPost $post, ?string $raw): void
    {
        $names = collect(preg_split('/[,;]+/', (string) $raw))
            ->map(fn ($t) => trim($t))
            ->filter()
            ->unique()
            ->take(25);

        $ids = $names->map(function ($name) {
            return Tag::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            )->id;
        })->all();

        $post->tags()->sync($ids); // detach if empty, attach current
    }
}
