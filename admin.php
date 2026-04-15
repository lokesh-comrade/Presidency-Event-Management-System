<?php
session_start();

// CHECK LOGIN
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// ADMIN NAME
$adminName = $_SESSION['admin'] ?? "Admin";

// LOAD XML
$xml = simplexml_load_file("categories.xml");

// LOAD EVENTS
$eventsData = file_get_contents("events.json");
$events = json_decode($eventsData, true);

// FIX EMPTY JSON
if (!is_array($events)) {
    $events = [];
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Panel</title>

<style>
body {
    font-family: Arial;
    background: #f4f4f4;
    text-align: center;
}

h1 {
    margin-top: 20px;
}

.welcome {
    color: green;
    font-size: 18px;
}

.box {
    background: white;
    padding: 20px;
    margin: 20px auto;
    width: 350px;
    border-radius: 10px;
}

input, select {
    width: 90%;
    padding: 8px;
    margin: 5px;
}

button {
    padding: 8px 15px;
    background: green;
    color: white;
    border: none;
    cursor: pointer;
}

button:hover {
    opacity: 0.9;
}

.logout {
    background: black;
}

.delete-btn {
    background: red;
}

.event {
    background: white;
    padding: 10px;
    margin: 10px auto;
    width: 300px;
    border-radius: 8px;
}
</style>

</head>

<body>

<h1>Admin Dashboard</h1>

<p class="welcome">Welcome, <b><?= $adminName ?></b> 👋</p>

<a href="logout.php">
    <button class="logout">Logout</button>
</a>

<div class="box">

<h3>Add Event</h3>

<form action="add_event.php" method="POST">

<input type="text" name="name" placeholder="Event Name" required>

<select name="category" required>
<?php foreach ($xml->category as $cat): ?>
    <option value="<?= $cat ?>"><?= $cat ?></option>
<?php endforeach; ?>
</select>

<input type="date" name="date" required>

<button type="submit">Add Event</button>

</form>

</div>

<h3>Existing Events</h3>

<?php if (!empty($events)): ?>
<?php foreach ($events as $event): ?>
<div class="event">

<b><?= $event['name'] ?></b><br>
<?= $event['category'] ?> | <?= $event['date'] ?>

<form action="delete_event.php" method="POST">
    <input type="hidden" name="name" value="<?= $event['name'] ?>">
    <button class="delete-btn">Delete</button>
</form>

</div>
<?php endforeach; ?>
<?php else: ?>
<p>No events available</p>
<?php endif; ?>

</body>
</html>