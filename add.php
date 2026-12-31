<?php
require 'connect.php';

$exam_cities= $pdo->query("SELECT * FROM exam_cities"
)->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST')
	{
		$player_name = $_POST['player_name']?? '';
		$age = $_POST['age']?? '';
		$city_id = $_POST['city_id']?? '';


if (
    empty($player_name) ||
    empty($age) ||
    empty($city_id)
) {
    exit('All fields are required.');
}

		$stmt = $pdo->prepare(
			'INSERT INTO exam_players(player_name, age, city_id) VALUES (?, ?, ?)'
		);

		$stmt->bindValue(1, $player_name);
		$stmt->bindValue(2, $age);
		$stmt->bindValue(3, $city_id);

		$stmt->execute();


		header('Location: index.php');
		exit;
	}
	?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Add Player</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
	<h1>Add Player</h1>

	<form method="POST">
		<label>
			Player Name:
			<input
				type="text"
				name="player_name"
				required
			>
		</label>
		<br><br>

		<label>
			Player Age:
			<input
				type="number"
				name="age"
				required
			>
		</label>
		<br><br>



		<select name="city_id" required>
			<option value="">Select City</option>

			<?php foreach ($exam_cities as $city): ?>

				<option value="<?= htmlspecialchars($city['city_id']); ?>">

				<?php echo htmlspecialchars($city['city_name']); ?>

			</option>

		<?php endforeach; ?>
			
		</select>
		<br><br>

		<button type="submit">Add Players</button>
	</form>

	<p>
		<a href="index.php">Back</a>
	</p>

</body>
</html>







