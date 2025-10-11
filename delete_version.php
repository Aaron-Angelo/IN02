<?php
require __DIR__ . '/includes/db.php';
$fid = (int)($_GET['form'] ?? 0);
$vno = (int)($_GET['v'] ?? 0);
if ($fid && $vno) {
  $stmt = $mysqli->prepare("DELETE v FROM tos_versions v WHERE v.form_id=? AND v.version_no=?");
  $stmt->bind_param('ii',$fid,$vno); $stmt->execute(); $stmt->close();
}
header("Location: view.php?form=$fid");
