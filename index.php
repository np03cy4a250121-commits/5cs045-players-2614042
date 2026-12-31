<?php
require __DIR__ . '/connect.php';

try {
    // Get phones with their brand names using JOIN
    $sql = "SELECT exam_players.player_id, exam_players.player_name, exam_players.age, exam_cities.city_name
            FROM exam_players
            JOIN exam_cities
            ON exam_players.city_id = exam_cities.city_id";

    $stmt = $pdo->query($sql);
    $exam_players = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    exit($e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exam Player</title>
</head>
<body>

    <h1>Players</h1>

    <a href="add.php">Add Players</a>

    <table border="1" cellpadding="10">
        <tr>
            <th>Player ID</th>
            <th>Player Name</th>
            <th>Age</th>
            <th>City Name</th>
        </tr>

        <?php foreach ($exam_players as $players) { ?>
            <tr>
                <td><?= htmlspecialchars($players['player_id']) ?></td>

                <td><?= htmlspecialchars($players['player_name']) ?></td>

                <td><?= htmlspecialchars($players['age']) ?></td>

                <td><?= htmlspecialchars($players['city_name']) ?></td>

                <td>
                    <a href="edit.php?id=<?= htmlspecialchars($players['player_id']) ?>">Edit</a>

                    <form method="POST" action="delete.php">

                    <input
                        type="hidden"
                        name="player_id"
                        value="<?= htmlspecialchars($players['player_id']) ?>"
                    >

                    <button type="submit">Delete</button>

                </form>
                </td>
            </tr>
        <?php } ?>

    </table>

</body>
</html>
