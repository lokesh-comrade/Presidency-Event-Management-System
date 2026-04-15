<?php
$events = json_decode(file_get_contents("events.json"), true);
$xml = simplexml_load_file("categories.xml");

$filter = $_GET['category'] ?? "";
$search = $_GET['search'] ?? "";
?>

<!DOCTYPE html>
<html>
<head>
<title>College Event Portal</title>

<style>
body {
    font-family: Arial;
    background: linear-gradient(to right, #667eea, #764ba2);
    text-align: center;
    margin: 0;
    color: white;
}

.container {
    width: 90%;
    margin: auto;
}

.event {
    background: white;
    color: black;
    padding: 15px;
    margin: 15px;
    border-radius: 10px;
    display: inline-block;
    width: 250px;
    transition: 0.3s;
}

.event:hover {
    transform: translateY(-8px);
    box-shadow: 0 0 15px #000;
}

input, select {
    padding: 6px;
    margin: 5px;
}

button {
    padding: 6px 12px;
    background: #667eea;
    color: white;
    border: none;
    cursor: pointer;
}

button:hover {
    background: #5a67d8;
}
</style>

</head>
<body>

<h1>🎓 Presidency University Event Portal</h1>

<a href="login.php"><button>Admin Login</button></a>

<!-- SEARCH + FILTER -->
<form method="GET">
    <input type="text" name="search" placeholder="Search event...">

    <select name="category">
        <option value="">All</option>
        <?php foreach ($xml->category as $cat): ?>
            <option value="<?= $cat ?>"><?= $cat ?></option>
        <?php endforeach; ?>
    </select>

    <button>Apply</button>
</form>

<p>Total Events: <?= count($events) ?></p>

<div class="container">

<?php if ($events): ?>
<?php foreach ($events as $event): ?>

<?php
if ($filter && $event['category'] != $filter) continue;
if ($search && stripos($event['name'], $search) === false) continue;
?>

<div class="event">

<h3><?= $event['name'] ?></h3>
<p> <?= $event['category'] ?></p>
<p>📅 <?= $event['date'] ?></p>

<?php
$today = date("Y-m-d");
if ($event['date'] >= $today) {
    echo "<p style='color:green;'>Upcoming</p>";
}
?>

<form action="register.php" method="POST">
    <input type="hidden" name="event" value="<?= $event['name'] ?>">
    <input type="text" name="name" placeholder="Your Name" required>
    <input type="email" name="email" placeholder="Your Email" required>
    <button>Register</button>
</form>

</div>

<?php endforeach; ?>
<?php else: ?>
<p>No events available</p>
<?php endif; ?>

</div>

</body>
</html>