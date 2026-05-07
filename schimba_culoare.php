<?php
header('Content-Type: application/json');
$culori = ["#ff5733", "#33ff57", "#3357ff", "#f39c12", "#9b59b6", "#1abc9c", "#34495e"];
$culoare_aleasa = $culori[array_rand($culori)];
echo json_encode(["cod_culoare" => $culoare_aleasa]);
exit;
?>