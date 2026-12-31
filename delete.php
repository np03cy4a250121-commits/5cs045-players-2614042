<?php
require 'connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST'){
	$stmt = $pdo->prepare('DELETE FROM exam_players WHERE player_id=?');
	$stmt->execute([$_POST['player_id']]);
}

header('Location: index.php');
exit;