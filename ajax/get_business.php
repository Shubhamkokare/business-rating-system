<?php

include '../db.php';

$id = $_POST['id'];

$stmt = $conn->prepare("
SELECT * FROM businesses
WHERE id=?
");

$stmt->bind_param("i", $id);

$stmt->execute();

$result = $stmt->get_result();

echo json_encode($result->fetch_assoc());
?>