<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Task;  // 追記　タスクモデルをインポート

use App\Http\Resources\TaskResource;  // 追記　タスクリソースをインポート
use App\Http\Requests\StoreTaskRequest;  // 追記　バリデーションリクエストをインポート
use App\Http\Requests\UpdateTaskRequest;  // 追記　バリデーションリクエストをインポート


class TaskController extends Controller
{
    /**
     * タスク一覧を取得
     */
    public function index()
    {
        // user_id = 1 のタスクを取得
        $tasks = Task::where('user_id', 1)->get();

        return TaskResource::collection($tasks);
    }

    /**
     * タスクを作成
     */
    public function store(StoreTaskRequest $request)
    {
        // バリデーション
        $validated = $request->validated();

        // タスクを作成
        $data = array_merge($validated, [
            'user_id' => 1,  // 本来は認証ユーザーのIDが入る
            'status' => 'pending',
        ]);

        $task = Task::create($data);

        return (new TaskResource($task))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * タスク詳細を取得
     */
    public function show(string $id)
    {
        // タスクを取得
        $task = Task::where('user_id', 1)->find($id);

        // タスクが見つからない場合
        if (!$task) {
            return response()->json([
                'message' => 'タスクが見つかりません'
            ], 404);
        }

        return new TaskResource($task);
    }

    /**
     * タスクを更新
     */
    public function update(UpdateTaskRequest $request, string $id)
    {
        // タスクを取得
        $task = Task::where('user_id', 1)->find($id);

        // タスクが見つからない場合
        if (!$task) {
            return response()->json([
                'message' => 'タスクが見つかりません'
            ], 404);
        }

        // バリデーション
        $validated = $request->validated();

        // タスクを更新
        $task->update($validated);

        return new TaskResource($task);
    }

    /**
     * タスクを削除
     */
    public function destroy(string $id)
    {
        // タスクを取得
        $task = Task::where('user_id', 1)->find($id);

        // タスクが見つからない場合
        if (!$task) {
            return response()->json([
                'message' => 'タスクが見つかりません'
            ], 404);
        }

        // タスクを削除
        $task->delete();

        return response()->json(null, 204);
    }
}
