<?php
require 'connect.php';

$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare('
	SELECT * FROM exam_players WHERE player_id=?'
);
$stmt->execute([$id]);

$exam_players = $stmt->fetch();

if (!$exam_players){
	exit('Player Record not found.');
}

$exam_cities = $pdo-> query(
	'SELECT * FROM exam_cities'
)->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST')
	{

	$player_name = $_POST['player_name'] ?? '';
	$age = $_POST['age'] ?? '';
	$city_id = $_POST['city_id'] ?? '';


	$stmt = $pdo->prepare(
	'UPDATE exam_players
	SET player_name = ?, age = ?, city_id = ?
	WHERE player_id = ?'
	);

	$player_id = $_POST['player_id'];

	$stmt->bindParam(1, $player_name);
	$stmt->bindParam(2, $age);
	$stmt->bindParam(3, $city_id);
	$stmt->bindParam(4, $player_id);

	$stmt->execute();

	header('Location:index.php');
	exit;
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Player</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <h1>Edit Player</h1>

    <form method="post">

    	<input 
    		type="hidden"
    		name="player_id"
    		value="<?= htmlspecialchars($exam_players['player_id'])?>"
    	>

    	<label>
    		Players Name:
    		<input type="text" name="player_name"
    		value="<?= htmlspecialchars($exam_players['player_name'] ?? '') ?>"
    		required
    		>

    	</label>
    	<br><br>


    	<label>
    		Age:
    		<input type="number" name="age"
    		value="<?= htmlspecialchars($exam_players['age'] ?? '') ?>"
    		required
    		>

    	</label>
    	<br><br>

 

    	<label>City:</label>

    	<select name="city_id" required>
    		
    		<option value="">Select City</option>


    		<?php foreach ($exam_cities as $city): ?>

    			<<option
				    value="<?= htmlspecialchars($city['city_id']) ?>"
				    <?= $exam_players['player_id'] == $city['city_id'] ? 'selected' : '' ?>
				>
				    <?= htmlspecialchars($city['city_name']) ?>
				</option>

    		<?php endforeach; ?>
    	</select>
    	<br><br>

    	<button type="submit">Save Changes</button>

    </form>

    <p>
    	<a href="index.php">Back</a>
    </p>