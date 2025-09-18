<?php
echo"Hello world!".'<br>';
echo date('<b>'.'Y-m-d H:i:s'.'</b>'.'<br>');

ini_set('display_error', 1);
error_reporting(E_ALL);

define('UPLOAD_DIR','__DIR__'.'/uploads');
define('DATA_DIR','__DIR__'.'/data');

if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);
if (!is_dir(DATA_DIR)) mkdir(DATA_DIR, 0755, true);


$events_file = DATA_DIR .'/events.json';
if (!file_exists($events_file)){
    $sample = [
        ['id' => 1, 'title' => 'День открытых дверей', 'date' => date('Y-m-d', strtotime('+14 days')), 'desc' => '...'],
        ['id' => 2, 'title' => 'Выставка студенческих работ', 'date' => date('Y-m-d', strtotime('+30 days')), 'desc'=> '...']
    ];
    file_put_contents($events_file, json_encode($sample, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

$events = json_decode(file_get_contents($events_file), true);

echo'<h3>События:</h3>';
foreach ($events as $event) {
    echo "<p><b>{$event['title']}</b><br>";
    echo "Дата: {$event['date']}<br>";
    echo "Описание {$event['desc']}</p>";
}







?>


<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Здесь могла быть ваша реклама, но здесь всего лишь заголовок</title>
</head>
<body>
</body>
</html>