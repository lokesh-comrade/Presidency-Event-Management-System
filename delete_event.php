<?php
$events = json_decode(file_get_contents("events.json"), true);

$name = $_POST['name'];

$events = array_filter($events, function($e) use ($name) {
    return $e['name'] != $name;
});

file_put_contents("events.json", json_encode(array_values($events), JSON_PRETTY_PRINT));

header("Location: admin.php");
?>