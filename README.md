# task-crud-practice

## 概要
COACHTECH 教材「11-2-8: ハンズオン - タスク管理APIのCRUD実装」で作成した成果物です。
- 1.当初開発
  - CRUDメソッド「TaskController.php」の実装
  - ルーティング「api.php」の実装
- 2.追加開発
  - バリデーションの共通化（StoreTaskRequest.php、UpdateTaskRequest.php）の実装
  - レスポンス整形の共通化（TaskResource.php）の実装
  - CRUDメソッド「TaskController.php」の修正

## 使用技術
- PHP 8.5.5
- Laravel Framework 10.50.0
- Laravel Sail / Docker（開発環境）
- REST API（CRUD）
- API Resources、FormRequest（バリデーション）
- Postman

## 学んだこと
- タスク管理API、CRUD操作の実装。
- HTTPメソッドとステータスコードの関係
- Postmanを使ったリクエストの送信とレスポンスの確認
- 既開発に対しての変更対応とその確認

## 動作確認
- Postmanでの動作確認
  - メソッド、URL、Headers（POST、PUT時）を変更して、ステータスコードとレスポンス内容を確認
  - 確認結果詳細は「動作確認のスクショ」を参照ください

## 動作確認のスクショ
- ファイル名の（丸数字）_1が最初の開発確認結果、（丸数字）_2が追加開発結果となっています。

<details>
<summary>📸 テスト実行結果のスクリーンショット（クリックで展開）</summary>

#### 一覧取得結果
![一覧取得結果 1](test-evidence/①_1_11-2-8_ハンズオン_一覧取得結果.png)
![一覧取得結果 2](test-evidence/①_2_11-2-8_ハンズオン_一覧取得結果.png)

#### タスク作成結果
![タスク作成結果 1](test-evidence/②_1_11-2-8_ハンズオン_タスク作成結果.png)
![タスク作成結果 2](test-evidence/②_2_11-2-8_ハンズオン_タスク作成結果.png)

#### タスク詳細結果
![タスク詳細結果 1](test-evidence/③_1_11-2-8_ハンズオン_タスク詳細結果.png)
![タスク詳細結果 2](test-evidence/③_2_11-2-8_ハンズオン_タスク詳細結果.png)

#### タスクの更新結果
![タスクの更新結果 1](test-evidence/④_1_11-2-8_ハンズオン_タスクの更新結果.png)
![タスクの更新結果 2](test-evidence/④_2_11-2-8_ハンズオン_タスクの更新結果.png)

#### タスクの削除結果
![タスクの削除結果 1](test-evidence/⑤_1_11-2-8_ハンズオン_タスクの削除結果.png)
![タスクの削除結果 2](test-evidence/⑤_2_11-2-8_ハンズオン_タスクの削除結果.png)

#### バリデーションエラー
![バリデーションエラー 1](test-evidence/⑥_1_11-2-8_ハンズオン_バリデーションエラー.png)
![バリデーションエラー 2](test-evidence/⑥_2_11-2-8_ハンズオン_バリデーションエラー.png)

#### 存在しないタスク
![存在しないタスク](test-evidence/⑦_2_11-2-8_存在しないタスク.png)

</details>
