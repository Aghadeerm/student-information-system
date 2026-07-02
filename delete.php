<?php
include 'config.php';
$conn = Connect();

if( isset($_GET['id'])){
$id = $_GET['id'];

$sql = "DELETE FROM students WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i",$id);

if ($stmt->execute()) {
    header('Location: index.php?msg=Record deleted successfully'); 
    exit();
} else {
    echo "Error while deleting record: ".$stmt->error;
}
$stmt->close();
$conn->close();
}
?>