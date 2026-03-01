<?php

require_once('functions/search_city_time.php');//result.phpファイルに search_city_time.phpファイルを一度だけ読み込む。requireはその指定されたファイルのすべてをここにペーストするイメージ

$tokyo = searchCityTime('東京');//result.phpファイルに search_city_time.phpファイルを読み込む。ここで$tokyoを定義している。代入: result.php 側の $tokyo という変数に、そのセット（名前、場所、画像、時間）がすべて代入される。だから、$tokyo['img'] と書くだけで、自動的に japan.jpg という文字が取り出せる。

$city = htmlspecialchars($_GET['city'], ENT_QUOTES);// method 属性GET。URLの語尾（?city=ロンドン など）から都市名を受け取る,result.phpファイルで送られたデータを取得するindex.phpファイルの method タグが GET であるため取得する際も $_GET を使用します。htmlspecialchars はフォームを利用したセキリュティの攻撃を防ぐためにエスケープ処理をするための関数です。

$comparison = searchCityTime($city);// 関数 searchCityTime を利用して送信された内容から表示する国を特定する。選んだ都市（$city）の情報を取得し、$comparisonを定義する。同じくこちらもそのセット（名前、場所、画像、時間）がすべて代入される。

?>


<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>World Clock</title>
    <link rel="stylesheet" href="css/sanitize.css">
    <link rel="stylesheet" href="css/common.css">
    <link rel="stylesheet" href="css/result.css">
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
    <div class="result__content">
        <div class="result-cards">
            <div class="result-card">
                <div class="result-card__img-wrapper">
                <!-- $tokyo=["img"]=japan.jpg入っているのはなぜですか？ -->
                    <img class="result-card__img" src="img/<?php echo $tokyo['img']?>" alt="国旗">
                    <!--<img class="result-card__img" src="img/japan.jpg" alt="国旗">と同様の意味になる-->
                </div>
                <div class="result-card__body">
                <h1 class="result-card__city"><?php echo $tokyo['name']?></h1>
                <h1 class="result-card__time"><?php echo $tokyo['time']?></h1>
                </div>
            </div>
            <div class="result-card">
                <div class="result-card__img-wrapper">
                    <img class="result-card__img" src="img/<?php echo $comparison['img']?>" alt="国旗">
                </div>
                <div class="result-card__body">
                    <h1 class="result-card__city"><?php echo $comparison['time_zone']?></h1>
                    <h1 class="result-card__time"><?php echo $comparison['time']?></h1>
                </div>
            </div>
        </div>
    </div>
    </main>
</body>

</html>
