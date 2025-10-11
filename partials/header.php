<?php // partials/header.php ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title><?= $page_title ?? 'SLSU – Quality Forms' ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/style.css">
  <link rel="icon" href="assets/slsu-favicon.png">
</head>
<body>
<header class="slsu-header border-bottom">
  <div class="container d-flex align-items-center justify-content-between py-2">
    <div class="d-flex align-items-center gap-3">
      <img src="assets/slsu-logo.jpg" alt="SLSU" class="slsu-logo">
      <div class="lh-sm">
        <div class="fw-semibold text-uppercase small text-muted">Southern Leyte State University</div>
        <div class="h5 mb-0 fw-bold text-slsu">Quality Forms Portal</div>
      </div>
    </div>
    <div class="text-end">
      <div class="small text-muted">Excellence • Service • Leadership • Innovation</div>
      <a class="btn btn-slsu btn-sm mt-1" href="index.php">Dashboard</a>
    </div>
  </div>
</header>
<main class="py-4">
  <div class="container">
