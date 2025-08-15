<?php

require_once 'db_cred.php';

function db_queryAll($sql, $conn) {
  $cmd = $conn -> prepare($sql);
  $cmd -> execute();
  $games = $cmd -> fetchAll();

  return $games;
}

function db_connect() {
  $conn = new PDO('mysql:host=' . DB_SERVER . ';dbname=' . DB_NAME, DB_USERNAME, DB_PASSWORD);
  return $conn;
}

function db_disconnect() {
  if (isset($conn)) {
      $conn = null;
  }
}

?>