<?php if (!session_id()) session_start(); ?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>PasarNusantara</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/custom.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-success mb-4">
  <div class="container">
  <a class="navbar-brand d-flex align-items-center" href="#">
  <img src="assets/images/logoku.png" alt="Logo" width="50" height="50" class="me-2 rounded-circle">
  <span>PasarNusantara</span>
</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
      <span class="navbar-toggler-icon"></span>
    </button>
  </div>
</nav>
<div class="container">
<?php
$suc = flash_get('success');
if ($suc) echo '<div class="alert alert-success">'.e($suc).'</div>';
$err = flash_get('error');
if ($err) echo '<div class="alert alert-danger">'.e($err).'</div>';
?>