<?php
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }

[$errors, $head] = validate_header($_POST);
$rows = normalize_rows($_POST['rows'] ?? []);
$rows = array_values(array_filter($rows, fn($r)=>$r['topic'] !== ''));

if (!empty($errors) || empty($rows)) {
  die('Validation failed. Please go back and complete the form (need at least 1 topic).');
}

if (!empty($_POST['form_id'])) {
  $form_id = (int)$_POST['form_id'];
  $stmt = $mysqli->prepare("UPDATE tos_forms SET subject=?, instructor=?, semester=?, school_year=? WHERE id=?");
  $stmt->bind_param('ssssi',$head['subject'],$head['instructor'],$head['semester'],$head['school_year'],$form_id);
  $stmt->execute(); $stmt->close();
} else {
  $stmt = $mysqli->prepare("INSERT INTO tos_forms(subject,instructor,semester,school_year) VALUES(?,?,?,?)");
  $stmt->bind_param('ssss',$head['subject'],$head['instructor'],$head['semester'],$head['school_year']);
  $stmt->execute(); $form_id = $stmt->insert_id; $stmt->close();
}

$stmt = $mysqli->prepare("SELECT IFNULL(MAX(version_no),0)+1 AS nextv FROM tos_versions WHERE form_id=?");
$stmt->bind_param('i',$form_id); $stmt->execute();
$nextv = (int)(($stmt->get_result()->fetch_assoc()['nextv']) ?? 1); $stmt->close();

$note = trim($_POST['note'] ?? '');
$stmt = $mysqli->prepare("INSERT INTO tos_versions(form_id,version_no,note) VALUES(?,?,?)");
$stmt->bind_param('iis',$form_id,$nextv,$note);
$stmt->execute(); $version_id = $stmt->insert_id; $stmt->close();

$ins = $mysqli->prepare("INSERT INTO tos_topics(version_id,topic,items_remember,items_understand,items_apply,items_analyze,items_evaluate,items_create)
                         VALUES(?,?,?,?,?,?,?,?)");
foreach ($rows as $r) {
  $ins->bind_param('isiiiiii',$version_id,$r['topic'],$r['r'],$r['u'],$r['a'],$r['an'],$r['e'],$r['c']);
  $ins->execute();
}
$ins->close();

header("Location: view.php?form=$form_id&v=$nextv");
