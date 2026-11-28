<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    /**
     * ログインユーザーの通知を新しい順に取得し、一覧表示する。
     *
     * @param  Request  $request  ログインユーザー情報を含むリクエスト
     * @return View 通知一覧画面
     */
    public function index(Request $request): View
    {
        $notifications = $request->user()
            ->notifications()
            ->latest()
            ->get();

        return view('notifications.index', compact('notifications'));
    }

    /**
     * ログインユーザー自身の通知を既読にする。
     *
     * 対象の通知が存在しない場合は404を返す。
     *
     * @param  Request  $request  ログインユーザー情報を含むリクエスト
     * @param  string  $notificationId  既読にする通知のID
     * @return RedirectResponse 通知一覧画面へのリダイレクト
     */
    public function read(Request $request, string $notificationId): RedirectResponse
    {
        $notification = $request->user()
            ->notifications()
            ->where('id', $notificationId)
            ->firstOrFail();

        $notification->markAsRead();

        return redirect()
            ->route('notifications.index')
            ->with('success', '通知を既読にしました。');
    }
}
