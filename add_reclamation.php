<?php

include "config.php";

$user_id = $_POST['user_id'];
$category_id = $_POST['category_id'];
$title = $_POST['title'];
$description = $_POST['description'];

$sql = "INSERT INTO reclamations(user_id,category_id,title,description)

VALUES('$user_id','$category_id','$title','$description')";

if($conn->query($sql)){

echo "Reclamation envoyee";

}
else{

echo "Erreur";

}

?><?php

include "config.php";

$sql = "SELECT 

reclamations.id,
users.username,
categories.category_name,
reclamations.title,
reclamations.description,
reclamations.status,
reclamations.created_at

FROM reclamations

JOIN users
ON reclamations.user_id = users.id

JOIN categories
ON reclamations.category_id = categories.id";

$result = $conn->query($sql);

$data = [];

while($row = $result->fetch_assoc()){

$data[] = $row;

}

echo json_encode($data);

?>