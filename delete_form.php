<?php
require __DIR__ . '/includes/db.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: index.php'); exit; }

/*
  Deleting a form cascades to all versions & topics because of
  FOREIGN KEY ... ON DELETE CASCADE in schema.sql
*/
$stmt = $mysqli->prepare("DELETE FROM tos_forms WHERE id=?");
$stmt->bind_param('i',$id);
$stmt->execute();
$stmt->close();

header('Location: index.php');
