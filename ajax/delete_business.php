<?php

include '../db.php';

$id = $_POST['id'];

$stmt = $conn->prepare("
DELETE FROM businesses
WHERE id=?
");

$stmt->bind_param("i", $id);

$stmt->execute();

echo "success";
?>