<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    // GET /api/news
    public function index()
    {
        return response()->json(News::latest()->get());
    }

    // (Opsional) POST /api/news -> buat berita baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'title'   => 'required|string',
            'content' => 'required|string',
            'image'   => 'nullable|string',
        ]);

        $news = News::create($data);

        return response()->json($news, 201);
    }

    // (Opsional) GET /api/news/{id}
    public function show($id)
    {
        return response()->json(News::findOrFail($id));
    }
}
