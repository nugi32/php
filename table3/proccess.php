<?php
include "../lib/connect.php";
if (isset($_POST['add'])) {
    $Varchar = $_POST['varchar1'];
    $Text = $_POST['text1'];
    $Date = $_POST['date1'];
    $Int = $_POST['firstInt'];

    $stmt = $conn->prepare("INSERT INTO table3(varchar1, text1, date1, firstInt) VALUES(?,?,?,?)");
    $stmt->bind_param("sssi", $Varchar, $Text, $Date, $Int);

    if ($stmt->execute()) {
        echo "<script>alert('Data Saved Successfuly');
        window.location.href='/projects/crudBasic/table3/index.php';</script>";
    } else {
        echo "<script>alert('Failed To Saved Data');
        window.location.href='/projects/crudBasic/table3/index.php'</script>";
    }
} elseif (isset($_POST['update'])) {
    $id = $_POST['id'];
    $Varchar1 = $_POST['varchar1'];
    $Text1 = $_POST['text1'];
    $Date1 = $_POST['date1'];
    $Int1 = $_POST['firstInt'];

    $statement = $conn->prepare("UPDATE table3 SET varchar1 = ?, text1 = ?, date1 = ?, firstInt = ? WHERE id = ?");
    $statement->bind_param("ssssi", $Varchar1, $Text1, $Date1, $Int1, $id);

    if ($statement->execute()) {
        echo "<script>alert('Data Saved Successfuly');
        window.location.href='/projects/crudBasic/table3/index.php';</script>";
    } else {
        echo "<script>alert('Failed To Saved Data');
        window.location.href='/projects/crudBasic/table3/index.php'</script>";
    }
}
?>