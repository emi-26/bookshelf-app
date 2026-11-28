<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class FavoriteController extends Controller
{
    /**
     * ログインユーザーのお気に入り書籍を10件ずつ取得し、一覧表示する。
     *
     * @return View お気に入り一覧画面
     */
    public function index(): View
    {
        $books = Auth::user()
            ->favoriteBooks()
            ->paginate(10);

        return view('favorites.index', compact('books'));
    }

    /**
     * ログインユーザーのお気に入り登録・解除を切り替える。
     *
     * @param  Book  $book  登録・解除する書籍
     * @return RedirectResponse 操作元の画面へのリダイレクト
     */
    public function toggle(Book $book): RedirectResponse
    {
        Auth::user()
            ->favoriteBooks()
            ->toggle($book->id);

        return back();
    }
}
