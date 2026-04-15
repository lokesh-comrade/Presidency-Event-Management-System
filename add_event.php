<?php

$events = file_get_contents("events.json");
$events = json_decode($events, true);

if (!$events) {
    $events = [];
}

$new = [
    "name" => $_POST['name'],
    "category" => $_POST['category'],
    "date" => $_POST['date']
];

$events[] = $new;

file_put_contents("events.json", json_encode($events, JSON_PRETTY_PRINT));

header("Location: admin.php");
exit();
?>