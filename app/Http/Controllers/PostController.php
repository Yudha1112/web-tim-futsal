<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    /**
     * Tampilkan daftar berita (Admin Dashboard)
     */
    public function index()
    {
        // Cek Admin
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Hanya admin yang boleh mengakses halaman ini.');
        }

        $posts = Post::latest()->paginate(10);
        return view('posts.index', compact('posts'));
    }

    /**
     * Form buat berita baru
     */
    public function create()
    {
        if (auth()->user()->role !== 'admin') abort(403);
        return view('posts.create');
    }

    /**
     * Simpan berita ke database
     */
    public function store(Request $request)
    {
        if (auth()->user()->role !== 'admin') abort(403);

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'status' => 'required|in:draft,published'
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->title) . '-' . Str::random(5); // Slug unik

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('news', 'public');
        }

        Post::create($data);

        return redirect()->route('posts.index')->with('success', 'Berita berhasil diterbitkan!');
    }

    /**
     * Form edit berita
     */
    public function edit(Post $post)
    {
        if (auth()->user()->role !== 'admin') abort(403);
        return view('posts.edit', compact('post'));
    }

    /**
     * Update berita
     */
    public function update(Request $request, Post $post)
    {
        if (auth()->user()->role !== 'admin') abort(403);

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'status' => 'required|in:draft,published'
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->title);

        if ($request->hasFile('thumbnail')) {
            // Hapus gambar lama
            if ($post->thumbnail) {
                Storage::disk('public')->delete($post->thumbnail);
            }
            $data['thumbnail'] = $request->file('thumbnail')->store('news', 'public');
        }

        $post->update($data);

        return redirect()->route('posts.index')->with('success', 'Berita berhasil diperbarui!');
    }

    /**
     * Hapus berita
     */
    public function destroy(Post $post)
    {
        if (auth()->user()->role !== 'admin') abort(403);

        if ($post->thumbnail) {
            Storage::disk('public')->delete($post->thumbnail);
        }

        $post->delete();
        return redirect()->route('posts.index')->with('success', 'Berita dihapus.');
    }
}