<?php

function searchCityTime($city_name)//  関数の定義。$city_name 引数を受け取ります$city_nameはこの時点ではからの箱、この関数はresult.phpで機能しているイメージというよりこのフォルダ全体が一つの関数

{
    require('config/cities.php');//search_city_time.phpファイルに cities.phpファイルをペースト

    foreach ($cities as $society)// $citiesはcities.phpで各国のデータが入った二次元配列のこと、foreach 文によって二次元配列 cities を一つずつの配列に分解します。 foreach 文によって、分解された変数 $society（適当につけた名前の箱） には一つ一つのデータが格納されていきます。
    {
        if ($society['name'] === $city_name)// 分解して取り出した変数$societyのなかの'name'という変数が$city_nameと一致したら
        {
            {
            $date_time = new DateTime('', new DateTimeZone($society['time_zone']));//new DateTime(...) という「時計オブジェクト」を作っています。カッコの中には、「いつ（時間）」 と 「どこ（場所）」 の2つの情報を渡しています。$date_time = new DateTime('いつ', 'どこ');（''）のままにしておくと、PHPは現在時刻と判断してくれます。$city["time_zone"]: さっき foreach で取り出したタンス（$society）の中から、「その都市のタイムゾーン（例：Asia/Tokyo）」 というラベルの値を引っ張ってきています。
            $time = $date_time->format('H:i');//  時刻を「時:分（H:i）」の形式に整えます（例：14:30
            $society['time'] = $time;//  名簿から取り出したデータに、新しく「time」という項目を追加して時刻を入れます。result.php 側の $tokyo という変数に、そのセット（名前、場所、画像、時間）がすべて代入される。だから、$tokyo['img'] と書くだけで、自動的に japan.jpg という文字が取り出せる。他都市も同様。

            return $society;//
            }
        }
    }
}
//キー（ラベル）	内容（データの例）	     どこから来たか
//['name']	     "ロンドン"	                 cities.php（最初からあった）
//['time_zone']	 "Europe/London"  	        cities.php（最初からあった）
//['img']	     "london.jpg"	            cities.php（最初からあった）
//['time']	     "そのtime_zoneの現在時刻"	 関数の中で計算して追加した！