# Kikuta2025Experiment
菊田の卒業研究用プログラム
PHPExample2022を元に作成

index.php
consent.php
task02-1.php
task02-2.php
task02-3.php
task02-4.php
task02.php
survey.php
end.php
の順に遷移し、end.phpが呼び出されたらGoogleフォームへリダイレクトする。結果はdist/output/内に格納される。

# assetフォルダのcsvファイルについて
latin.csv：どの描画手法を適用するかを記している。各行は各個人に対応している（例：番号が1の人はa,b,c,d,e,f,g,h,iの順）。main.jsから参照される。

node.csv：どのノードをハイライトするかを記している。main.jsから参照される。

distance.csv：各グラフでハイライトされるノード番号と距離（2 or 3）が記入されている。他のプログラムなどで利用しておらず、確認用。

# PHPExample2022
TypeScript + PHP で作る実験プログラムの例

### 関連情報
[PHPプログラムの開発方法](readme/readme1.md)

## ファイル構成

PHPのプログラム（.php）とTypeScriptのプログラム（.ts）からなる。TypeScriptのプログラムはコンパイルされてJavaScriptのプログラム（main.js）になり、HTMLファイルから呼び出される。

実験としては、Task1とTask2およびアンケート（Survey）から構成されるとしている。

## 大まかな流れ

index.php から task01-1.php, task01-2.php, task01-3.php, task01-4.php の順に遷移して、task01.php でTypeScriptのプログラムを呼び出す。そのあと、task02-1.php, task02-2.php, task02-3.php, task02-4.php の順に遷移して、task02.php で再度TypeScriptのプログラムを呼び出す。その後はsurvey-1.php, survey-2.php, end-1.php, end-2.php の順に遷移して終わる。

receive-ans.php は、画面の表示は行わず、TypeScriptから実験結果（データ）を受け取り、ファイルに書き込む。

## 実験結果のファイル

実験結果は一人分ずつひとつのCSVファイルに記録される。例では、タスク情報（タスク番号、グループ番号、タスクセット番号）に続いて、実験結果（時間と回答）が1回の試行に対して1行記録される。

## HTMLファイル（PHPプログラム）とTypeScriptプログラムのデータ交換

task01.php および task02.php に記載した、idとvalueをTypeScriptプログラム側で受け取っている。サンプルプログラムでは以下の5つを渡している。

### filename: 実験結果を記録するCSVファイルのファイル名（TypeScript側では使っていない）
### taskid: タスク番号
### group_id: 実験参加者をグループ分けするためのグループ番号
### taskset_id: タスクセットを複数用意するための番号
### trialnum: 各タスクにおける試行回数（実際にはPHP側から指定する必要はないかもしれない）
### next_page: タスク終了後に遷移するページ

## TypeScriptのサンプルプログラム

グレーの正方形を表示する。

### Task 1（taskid=1）の場合

正方形の内部でのクリックをイベントとして受け取り、座標を開始からの経過時間（ms）とともに記録する。指定回数分が貯まったら receive-ans.php に送り、next_pageで指定されたページ（task02-1.php） に遷移する。

### Task 2（taskid=2）の場合

「Yes」ボタンと「No」ボタンのクリック、または「Y」キー、「N」キーの打鍵をイベントとして受け取り、Yes（Y）の場合は1、No（N）の場合は0を開始からの経過時間（ms）とともに記録する。指定回数分が貯まったら receive-ans.php に送り、next_pageで指定されたページ（survey-1.php） に遷移する。

以上

## 開発環境の整備

jQueryを使用しているので、新規に環境を整える際には、jqueryおよび@types/jqueryをインストールする必要がある。

---
kikuta naoto(2026)
