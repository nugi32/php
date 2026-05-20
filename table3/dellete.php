<?php
include "../lib/connect.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $stmt = $conn->prepare("DELETE FROM table3 WHERE id = ?");
    $stmt->bind_param("i", $id);

    if($stmt->execute()) {
        echo "<script>alert('Data Delleted Successfuly');
        window.location.href='/projects/crudBasic/table3/index.php';</script>";
    } else {
        echo "<script>alert('Failed To Dellete Data');
        window.location.href='/projects/crudBasic/table3/index.php'</script>";
    }
}
?>