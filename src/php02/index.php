<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/sanitize.css">
    <link rel="stylesheet" href="css/common.css">
    <link rel="stylesheet" href="css/index.css">
</head>
<body>
    <header class="header">
        <div class="header__inner">
        <a class="header__logo" href="/php02/index.php">
        World Clock
        </a>
        </div>
    </header>
    <main>
        <div class="search-form__content">
            <div class="search-form__heading">
            <h2 class="search-form__content-title">日本と世界の時間を比較</h2>
            </div>
        </div>
        <form class="search-form" action="result.php" method="get">
            <!--get は URLの後ろにデータをくっつけて送る,action="result.php"（送り先）検索ボタンが押されたとき、どのファイルにデータを飛ばすかを決めている.今回は result.php に飛んで、そこで時差の計算や結果表示を行うという流れになる-->
            <div class="search-form__item">
                <select class="search-form__item-select" name="city">
                    <!--value="シドニー"PHPにはcity=シドニーという情報が送られる<option>〜</option>の間の文字列は選択肢になる-->
                    <option value="シドニ">シドニー</option>
                    <option value="上海">上海</option>
                    <option value="モスクワ">モスクワ</option>
                    <option value="ロンドン">ロンドン</option>
                    <option value="ヨハネスブルグ">ヨハネスブルグ</option>
                    <option value="ニューヨーク">ニューヨーク</option>
                </select>
            </div>
            <div class="search-form__button">
            <button class="search-form__button-submit" type="submit">検索</button><!--このフォーム（<form>）に入力されたデータを、指定された宛先（action属性のページ）へ送信（submit）せよという命令を出します。-->
            </div>
        </form>
    </main>
</body>
</html>

<!--method 属性
POST
以下の場合は POST を使用します。
1サーバーに情報を投稿する
2配列などの長いデータを送信する
3ファイルのアップロードを行う

GET
以下の場合は GET を使用します。
1サーバーから情報を取り出す-->