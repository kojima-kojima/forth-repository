<?php

require_once('config/status_codes.php');
//'config/status_codes.php'をここにペースト
$random_indexes = array_rand($status_codes, 4);
//上記ファイルのstatus_codes.phpの多次元配列$status_codesからランダムに取得された配列のキー 0 〜 3 番目の要素４つ抽出して$random_indexesとする
foreach ($random_indexes as $index) {
    $options[] = $status_codes[$index];
}
//foreach 文を用いてシャッフルされた配列から 4 回新しい配列に代入します。$options[]には選ばれた４つの要素のすべてcode' 'meaning' 'description'の情報がすべて代入される
$question = $options[mt_rand(0, 3)];
//$optionsですでに選ばれた４つの選択肢の中０～３の中からランダムに１つ選んで$questionとする
?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Code Quiz</title>
    <link rel="stylesheet" href="css/sanitize.css">
    <link rel="stylesheet" href="css/common.css">
    <link rel="stylesheet" href="css/index.css">
</head>

<body>
    <header class="header">
        <div class="header__inner">
        <a class="header__logo" href="/">
        Status Code Quiz
        </a>
    </div>
    </header>

    <main>
    <div class="quiz__content">
        <div class="question">
        <p class="question__text">Q. 以下の内容に当てはまるステータスコードを選んでください</p>
        <p class="question__text">
            <?php echo $question['description'] ?>
            <!--ここで定義した$questionの中のキー'description'を出力問題文になる-->
        </p>
        </div>
        <form class="quiz-form" action="result.php" method="post">
        <!--データの送信は、form タグを利用します。 送信先が result.phpファイルとなるように form タグの action 属性を指定します。また、配列を利用した長いデータとなるため method 属性を post とします。-->
        <input type="hidden" name="answer_code" value="<?php echo $question['code'] ?>">
        <!--<input>タグの type 属性が hidden となっているのは、ブラウザに表示をさせないためです。この記述があることでブラウザに表示させず、データの送信を行うことができます。
        今回は、配列の中の code を通して答え合わせを行えるようにします。これが正解になる<input>タグがresult.phpのanswer_codeにPOSTで送られる　　　$questionになっていることがみそ-->
        <div class="quiz-form__item">
            <?php foreach ($options as $option) : ?><!--$random_indexes = array_rand($status_codes, 4);で$options[]は４つ分データを持っているので４回くりかえす-->
            <div class="quiz-form__group">
                <input class="quiz-form__radio" id="<?php echo $option['code'] ?>" type="radio" name="option" value="<?php echo $option['code'] ?>">
            <!--<input>タグの id 属性と label タグの for 属性に同じものを指定することで、input タグと紐づけることができ、label 要素をクリックすることで input にチェックをつけることができvalue="<php echo $option['code'] ?>"はユーザーが送信ボタンを押したときに、「どの値が選ばれたか」をサーバー（PHP）に伝えるためのデータ-->
                <label class="quiz-form__label" for="<?php echo $option['code'] ?>">
                <?php echo $option['code'] ?><!--formに表示される文字-->
                </label>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="quiz-form__button">
            <button class="quiz-form__button-submit" type="submit">
            回答
            </button>
        </div>
        </form>
    </div>
    </main>
</body>

</html>
