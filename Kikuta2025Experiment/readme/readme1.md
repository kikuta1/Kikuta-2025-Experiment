# PHPプログラムの開発について
2023.06.08時点の情報
## MAMPの利用

PHPのプログラムを開発する際にはPHPを処理できるWebサーバーを用意する必要がある。
その一つの方法がMAMPの利用である。

## MAMPのインストール

MAMPのサイト https://www.mamp.info/en/windows/ 
でMAMP一式（たとえば、MAMP_MAMP_PRO_6.8-Intel-x86.pkg）をダウンロードして、インストールする。

## MAMP PRO は不要

ディフォールとの設定でインストールすると MAMP PRO も一緒にインストールされるが、MAMP PRO は不要なので、アンインストールして良い。

Macの場合には、アプリケーション（Applications）フォルダ内の

  MAMP PRO > Contents > MacOS > MAMP PRO Uninstaller

を起動してアンインストールする。

## MAMPの起動

通常のアプリケーションと同様にMAMPを起動する。

### Document rootの設定

  MAMP > htdocs

に設定されているので、適当な場所（開発中のWebページがあるディレクトリ）に変更する。
そうすると、ブラウザで、URLとして「localhost:8888/」を指定すると、その場所のファイル（index.htmlなど）が表示されることになる。

### サーバーのスタート

「Start」ボタンをクリックする。

### サーバーの停止

「Stop」ボタンをクリックする。


---
(C) Kazuo Misue (2023) 