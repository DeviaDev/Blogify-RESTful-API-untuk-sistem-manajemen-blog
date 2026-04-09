<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Tag(
    name: "Articles",
    description: "API untuk manajemen artikel"
)]
class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    #[OA\Get(
        path: "/api/articles",
        summary: "Menampilkan daftar artikel",
        tags: ["Articles"],
        parameters: [
            new OA\Parameter(
                name: "limit",
                in: "query",
                required: false,
                description: "Jumlah data per halaman",
                schema: new OA\Schema(type: "integer", example: 10)
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Daftar artikel berhasil diambil"
            )
        ]
    )]
    public function index(Request $request): JsonResponse
    {
        $limit = (int) $request->query('limit', 10);

        $articles = Article::with('category')
            ->latest()
            ->paginate($limit);

        return response()->json([
            'success' => true,
            'message' => 'Daftar artikel berhasil diambil.',
            'data'    => $articles->items(),
            'meta'    => [
                'current_page' => $articles->currentPage(),
                'per_page'     => $articles->perPage(),
                'total'        => $articles->total(),
                'last_page'    => $articles->lastPage(),
            ],
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    #[OA\Post(
        path: "/api/articles",
        summary: "Membuat artikel baru",
        tags: ["Articles"],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["title", "content", "author", "category_id"],
                properties: [
                    new OA\Property(property: "title", type: "string", example: "Judul Artikel"),
                    new OA\Property(property: "content", type: "string", example: "Isi artikel"),
                    new OA\Property(property: "author", type: "string", example: "Admin"),
                    new OA\Property(property: "category_id", type: "integer", example: 1)
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: "Artikel berhasil dibuat"
            )
        ]
    )]
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'content'     => 'required|string',
            'author'      => 'required|string|max:255',
            'category_id' => 'required|integer|exists:categories,id',
        ]);

        $article = Article::create($validated);

        $article->load('category');

        return response()->json([
            'success' => true,
            'message' => 'Artikel berhasil dibuat.',
            'data'    => $article,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    #[OA\Get(
        path: "/api/articles/{id}",
        summary: "Menampilkan detail artikel",
        tags: ["Articles"],
        parameters: [
            new OA\Parameter(
                name: "id",
                in: "path",
                required: true,
                description: "ID artikel",
                schema: new OA\Schema(type: "integer")
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Detail artikel berhasil diambil"
            ),
            new OA\Response(
                response: 404,
                description: "Artikel tidak ditemukan"
            )
        ]
    )]
    public function show(string $id): JsonResponse
    {
        $article = Article::with('category')->find($id);

        if (!$article) {
            return response()->json([
                'success' => false,
                'message' => 'Artikel tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail artikel berhasil diambil.',
            'data'    => $article,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    #[OA\Put(
        path: "/api/articles/{id}",
        summary: "Memperbarui artikel",
        tags: ["Articles"],
        parameters: [
            new OA\Parameter(
                name: "id",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer")
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "title", type: "string"),
                    new OA\Property(property: "content", type: "string"),
                    new OA\Property(property: "author", type: "string"),
                    new OA\Property(property: "category_id", type: "integer")
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: "Artikel berhasil diperbarui"
            ),
            new OA\Response(
                response: 404,
                description: "Artikel tidak ditemukan"
            )
        ]
    )]
    public function update(Request $request, string $id): JsonResponse
    {
        $article = Article::find($id);

        if (!$article) {
            return response()->json([
                'success' => false,
                'message' => 'Artikel tidak ditemukan.',
            ], 404);
        }

        $validated = $request->validate([
            'title'       => 'sometimes|required|string|max:255',
            'content'     => 'sometimes|required|string',
            'author'      => 'sometimes|required|string|max:255',
            'category_id' => 'sometimes|required|integer|exists:categories,id',
        ]);

        $article->update($validated);
        $article->load('category');

        return response()->json([
            'success' => true,
            'message' => 'Artikel berhasil diperbarui.',
            'data'    => $article,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    #[OA\Delete(
        path: "/api/articles/{id}",
        summary: "Menghapus artikel",
        tags: ["Articles"],
        parameters: [
            new OA\Parameter(
                name: "id",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer")
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Artikel berhasil dihapus"
            ),
            new OA\Response(
                response: 404,
                description: "Artikel tidak ditemukan"
            )
        ]
    )]
    public function destroy(string $id): JsonResponse
    {
        $article = Article::find($id);

        if (!$article) {
            return response()->json([
                'success' => false,
                'message' => 'Artikel tidak ditemukan.',
            ], 404);
        }

        $article->delete();

        return response()->json([
            'success' => true,
            'message' => "Artikel dengan ID {$id} berhasil dihapus.",
        ]);
    }

    /**
     * Search articles
     */
    #[OA\Get(
        path: "/api/articles/search",
        summary: "Mencari artikel",
        tags: ["Articles"],
        parameters: [
            new OA\Parameter(
                name: "keyword",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "string")
            ),
            new OA\Parameter(
                name: "category_id",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "integer")
            ),
            new OA\Parameter(
                name: "limit",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "integer", example: 10)
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Hasil pencarian artikel"
            )
        ]
    )]
    public function search(Request $request): JsonResponse
    {
        $query = Article::with('category');

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                  ->orWhere('content', 'like', "%{$keyword}%");
            });
        }

        $limit = (int) $request->query('limit', 10);
        $articles = $query->latest()->paginate($limit);

        return response()->json([
            'success' => true,
            'message' => 'Hasil pencarian artikel.',
            'data'    => $articles->items(),
            'meta'    => [
                'current_page' => $articles->currentPage(),
                'per_page'     => $articles->perPage(),
                'total'        => $articles->total(),
                'last_page'    => $articles->lastPage(),
            ],
        ]);
    }
}