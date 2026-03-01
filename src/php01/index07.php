
<?php
function addnumber($score1, $score2,  $score3)
{
  $value = $score1 + $score2 + $score3;
  return $value;
}

$total = addnumber(70, 90, 80);

if($total >= 210){
    echo "合計点が" . $total . "なので合格です";
}
else{
    echo "合計点が" . $total . "なので不合格です";
}
echo "<br />";


function Sankaku($under, $height) {
    return ($under * $height) / 2;
}
function Sikaku($under, $height) {
    return $under * $height;
}
function Daikei($under, $top, $height) {
    return ($under + $top) * $height / 2;
}

$ans_san = Sankaku(10, 5);    
$ans_sik = Sikaku(20, 8);    
$ans_dai = Daikei(10, 15, 6); 

echo "三角形は" . $ans_san . "です<br />";
echo "四角形は" . $ans_sik . "です<br />";
echo "台形は" . $ans_dai . "です<br />";