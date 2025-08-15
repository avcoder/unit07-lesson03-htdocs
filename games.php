<?php

// connect to db
require_once 'db-queries.php';

$conn = db_connect();

// build sql query
$sql = "SELECT * FROM games";

$games = db_queryAll($sql, $conn);

// Try: 1) echo $games 2) var_dump($games) 3) print_r($games)
// 4) echo json_encode($games) 5) echo json_encode($games[2]) 6) echo json_encode($games[2]['title'])
require_once 'partials/header.php';
// show db results
echo "<table>";
foreach ($games as $game) {
  echo "<tr><td>" . $game['title'] . "</td>";
  echo "<td>" . $game['year'] . "</td>";
  echo "<td>" . $game['genre'] . "</td>";
  echo "<td>" . $game['url'] . "</td>";
  echo "<td>Edit</td>";
  echo "<td>Delete</td></tr>";
}
echo "</table>";
require_once 'partials/footer.php';


?>