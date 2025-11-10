<?php

namespace App\Http\Controllers;

use App\Repositories\PostRepositoryInterface;
use Illuminate\Http\Request;

class PostController extends Controller
{
    protected $postRepository;

    // Dependency Injection
    public function __construct(PostRepositoryInterface $postRepository)
    {
        $this->postRepository = $postRepository;
    }

    public function index()
    {
        $posts = $this->postRepository->getAll();
        return view('posts.index', compact('posts'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'   => 'required|string|max:255',
            'content' => 'required',
            'user_id' => 'required|integer',
        ]);

        $this->postRepository->create($data);
        return redirect()->back()->with('success', 'Post created successfully!');
    }

    public function update(Request $request, $id)
    {
        $post = $this->postRepository->getById($id);

        $data = $request->validate([
            'title'   => 'required|string|max:255',
            'content' => 'required',
        ]);

        $this->postRepository->update($post, $data);
        return redirect()->back()->with('success', 'Post updated successfully!');
    }

    public function destroy($id)
    {
        $post = $this->postRepository->getById($id);
        $this->postRepository->delete($post);

        return redirect()->back()->with('success', 'Post deleted successfully!');
    }
}
