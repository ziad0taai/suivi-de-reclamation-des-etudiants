<?php

include "config.php";

$total = $conn->query("SELECT COUNT(*) as total FROM reclamations")
->fetch_assoc()['total'];

$pending = $conn->query("SELECT COUNT(*) as total 
FROM reclamations WHERE status='En attente'")
->fetch_assoc()['total'];

$resolved = $conn->query("SELECT COUNT(*) as total 
FROM reclamations WHERE status='Traité'")
->fetch_assoc()['total'];

echo json_encode([
"total"=>$total,
"pending"=>$pending,
"resolved"=>$resolved
]);

?>