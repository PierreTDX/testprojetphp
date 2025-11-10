<?php
    require "view_begin_therapeute.php"; // à remplacer par un view_begin_patient.php
    session_start();
?>

<section class="hero">
  <div class="container hero-content">
    <div>
    <h1>YOUPY Bienvenue <?= htmlspecialchars($_SESSION['user_name'])?></h1>
</section>

<?php
    require "view_end.php";
?>

