<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        return $this->listing($request);
    }

    public function category(Request $request, Category $category): View
    {
        return $this->listing($request, $category);
    }

    public function show(Post $post): View
    {
        abort_unless(Post::query()->published()->whereKey($post->getKey())->exists(), 404);

        $post->incrementQuietly('views');

        return view('posts.show', [
            'post' => $post->load('category', 'author'),
            'related' => Post::query()->published()
                ->whereKeyNot($post->getKey())
                ->when($post->category_id, fn ($q) => $q->where('category_id', $post->category_id))
                ->latest('published_at')->take(3)->get(),
            'popular' => Post::query()->published()->whereKeyNot($post->getKey())->orderByDesc('views')->take(4)->get(),
        ]);
    }

    protected function listing(Request $request, ?Category $category = null): View
    {
        $search = trim(mb_substr((string) $request->query('q'), 0, 100));

        $posts = Post::query()->published()->with('category')
            ->when($category, fn ($q) => $q->whereBelongsTo($category))
            ->when($search !== '', fn ($q) => $q->where(fn ($q) => $q
                ->where('title', 'like', "%{$search}%")
                ->orWhere('excerpt', 'like', "%{$search}%")
                ->orWhere('body', 'like', "%{$search}%")))
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        return view('posts.index', [
            'posts' => $posts,
            'category' => $category,
            'search' => $search,
            'categories' => Category::query()->withCount(['posts' => fn ($q) => $q->published()])->orderBy('name')->get(),
        ]);
    }
}
