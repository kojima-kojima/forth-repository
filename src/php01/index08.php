<?php

$people = array(
  'person1' => 'Taro',
  'person2'  => 'Jiro',
  'person3'  => 'Saburo'
);

echo $people['person1'];
echo "<br />";


$people = [
  [
    "last_name" => "山田",
    "first_name" => "太郎",
    "age" => 29,
    "gender" => "男性"
  ],
  [
    "last_name" => "鈴木",
    "first_name" => "次郎",
    "age" => 25,
    "gender" => "男性"
  ],
  [
    "last_name" => "佐藤",
    "first_name" => "花子",
    "age" => 20,
    "gender" => "女性"
  ]
];

echo $people[0]["last_name"];
echo "<br />";

$people = array('Taro', 'Jiro', 'Saburo');

foreach ($people as $person) {
  echo $person;
  echo '<br />';
}

echo "<br />";
$people = array(
  'person1' => 'Taro',
  'person2'  => 'Jiro',
  'person3'  => 'Saburo'
);

foreach ($people as $person => $name) {
  print $person . "は" . $name . "です" . '<br />';
}
echo "<br />";


$people = [
  "person1" => [
    "name" => "taro",
    "age" => 25,
    "gender" => "female"
  ],
  "person2" => [
    "name" => "jiro",
    "age" => 20,
    "gender" => "female"
  ],
  "person3" => [
    "name" => "hanako",
    "age" => 16,
    "gender" => "male"
  ]
];

foreach ($people as $person => $data) {
  print $person . $data["name"] . $data["age"] . $data["gender"] .'<br />';
}
