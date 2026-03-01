<?php

require_once('config/status_codes.php');

$answer_code = isset($_POST['answer_code']) ? htmlspecialchars($_POST['answer_code'], ENT_QUOTES) : null;
//送られてきた回答answer_code　index.phpの
//<input type="hidden" name="answer_code" value="<?php echo $question['code'] > ここで送っている
$option = isset($_POST['option']) ? htmlspecialchars($_POST['option'], ENT_QUOTES) : null;
// value="<?php echo $option['code']でユーザーが選んだoptionが送られてくる
if (empty($option)) {//もし選ばれてなかったらindex.phpに飛ぶリダイレクトする
    header('Location: index.php');
    //header(‘Location: 遷移先のURL’)    header 関数とは、別ページに移動させたり、リダイレクトを行ったりしてくれます。
    exit;
}


foreach ($status_codes as $status_code) {
    if ($status_code['code'] === $answer_code) {
        //（$status_code['code']）が、送られてきた正解の番号（$answer_code）と一致するかをチェックします。
        // 送られてきた正解が「404」なら、名簿の中に「404」が出てくるまで探し続けます。
        $code = $status_code['code'];
        $description = $status_code['description'];
        //一致するものが見つかったら、その中に入っている 「コード番号」 と 「説明文（description）」 を、それぞれ $code と $description という変数にコピーして保存します。
    }
}

$result = ($option === $code);//変数 option と変数 code が合致したものを変数 result としています。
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
    <link rel="stylesheet" href="css/result.css">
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
    <div class="result__content">
    <div class="result">
        <?php if ($result): ?><!--$result = ($option === $code)なら-->
        <h2 class="result__text--correct">正解</h2>
        <?php else: ?>
        <h2 class="result__text--incorrect">不正解</h2>
        <?php endif; ?>
    </div>
    <div class="answer-table">
        <table class="answer-table__inner">
        <tr class="answer-table__row">
        <th class="answer-table__header">ステータスコード</th>
        <td class="answer-table__text">
        <?php echo $code ?><!--正解のコード-->
        </td>
        </tr>
        <tr class="answer-table__row">
        <th class="answer-table__header">説明</th>
        <td class="answer-table__text">
        <?php echo $description ?><!--正解の説明-->
        </td>
        </tr>
        </table>
    </div>
    </div>
</main>
</body>

</html>
