<?php

namespace App\Http\Controllers;

use App\Http\Requests\IsbnSearchRequest;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Http;

class IsbnController extends Controller
{
    /**
     * ISBNをもとにGoogle Books APIから書籍情報を取得する。
     *
     * @param  IsbnSearchRequest  $request  検証済みの検索リクエスト
     * @param  string  $isbn  検索対象のISBN
     * @return JsonResponse 書籍情報またはエラーレスポンス
     */
    public function show(IsbnSearchRequest $request, string $isbn): JsonResponse
    {
        $validated = $request->validated();

        try {
            $response = Http::get(
                'https://www.googleapis.com/books/v1/volumes',
                [
                    'q' => "isbn:{$validated['isbn']}",
                ]
            );
        } catch (ConnectionException $e) {
            return response()->json([
                'error' => '書籍情報の取得に失敗しました。',
            ], 502);
        }

        if ($response->failed()) {
            return response()->json([
                'error' => '書籍情報の取得に失敗しました。',
            ], 502);
        }

        $item = $response->json('items.0.volumeInfo');

        if (! $item) {
            return response()->json([
                'error' => '書籍が見つかりませんでした。',
            ], 404);
        }

        return response()->json([
            'title' => $item['title'] ?? '',
            'author' => collect($item['authors'] ?? [])->join(', '),
            'description' => $item['description'] ?? '',
            'image_url' => $item['imageLinks']['thumbnail'] ?? '',
            'published_date' => $item['publishedDate'] ?? '',
        ]);
    }
}
