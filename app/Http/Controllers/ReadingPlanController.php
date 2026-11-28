<?php

namespace App\Http\Controllers;

use App\Enums\ReadingPlanStatus;
use App\Http\Requests\StoreReadingPlanRequest;
use App\Http\Requests\UpdateReadingPlanRequest;
use App\Models\Book;
use App\Models\ReadingPlan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReadingPlanController extends Controller
{
    /**
     * ログインユーザーの読書計画を取得し、指定された状態で絞り込んで一覧表示する。
     *
     * @param  Request  $request  一覧の絞り込み条件を含むリクエスト
     * @return View 読書計画一覧画面
     */
    public function index(Request $request): View
    {
        $currentStatus = $request->status;

        $readingPlans = ReadingPlan::query()
            ->with('book')
            ->where('user_id', auth()->id())
            ->when(
                $currentStatus,
                fn ($query, $status) => $query->where('status', $status)
            )
            ->orderBy('target_date')
            ->get();

        return view(
            'reading-plans.index',
            compact('readingPlans', 'currentStatus')
        );
    }

    /**
     * 読書計画の登録画面を表示する。
     *
     * @return View 読書計画登録画面
     */
    public function create(): View
    {
        $books = Book::orderBy('title')->get();

        return view('reading-plans.create', compact('books'));
    }

    /**
     * ログインユーザーの読書計画を新規登録する。
     *
     * @param  StoreReadingPlanRequest  $request  検証済みの登録内容を含むリクエスト
     * @return RedirectResponse 読書計画一覧画面へのリダイレクト
     */
    public function store(
        StoreReadingPlanRequest $request
    ): RedirectResponse {
        ReadingPlan::create([
            'user_id' => $request->user()->id,
            'book_id' => $request->validated('book_id'),
            'target_date' => $request->validated('target_date'),
            'status' => ReadingPlanStatus::InProgress,
            'completed_at' => null,
        ]);

        return redirect()
            ->route('reading-plans.index')
            ->with('success', '読書計画を登録しました。');
    }

    /**
     * 編集権限を確認し、指定された読書計画の編集画面を表示する。
     *
     * @param  ReadingPlan  $readingPlan  編集対象の読書計画
     * @return View 読書計画編集画面
     */
    public function edit(ReadingPlan $readingPlan): View
    {
        $this->authorize('update', $readingPlan);

        $readingPlan->load('book');

        return view(
            'reading-plans.edit',
            compact('readingPlan')
        );
    }

    /**
     * 編集権限を確認し、読書計画の期日を更新する。
     *
     * @param  UpdateReadingPlanRequest  $request  検証済みの更新内容を含むリクエスト
     * @param  ReadingPlan  $readingPlan  更新対象の読書計画
     * @return RedirectResponse 読書計画一覧画面へのリダイレクト
     */
    public function update(
        UpdateReadingPlanRequest $request,
        ReadingPlan $readingPlan
    ): RedirectResponse {
        $this->authorize('update', $readingPlan);

        $readingPlan->update([
            'target_date' => $request->validated('target_date'),
        ]);

        return redirect()
            ->route('reading-plans.index')
            ->with('success', '読書計画を更新しました。');
    }

    /**
     * 編集権限を確認し、読書計画を完了状態にして完了日時を保存する。
     *
     * @param  ReadingPlan  $readingPlan  読了対象の読書計画
     * @return RedirectResponse 読書計画一覧画面へのリダイレクト
     */
    public function complete(
        ReadingPlan $readingPlan
    ): RedirectResponse {
        $this->authorize('update', $readingPlan);

        $readingPlan->update([
            'status' => ReadingPlanStatus::Completed,
            'completed_at' => now(),
        ]);

        return redirect()
            ->route('reading-plans.index')
            ->with('success', '読了しました。');
    }

    /**
     * 削除権限を確認し、指定された読書計画を削除する。
     *
     * @param  ReadingPlan  $readingPlan  削除対象の読書計画
     * @return RedirectResponse 読書計画一覧画面へのリダイレクト
     */
    public function destroy(
        ReadingPlan $readingPlan
    ): RedirectResponse {
        $this->authorize('delete', $readingPlan);

        $readingPlan->delete();

        return redirect()
            ->route('reading-plans.index')
            ->with('success', '読書計画を削除しました。');
    }
}
