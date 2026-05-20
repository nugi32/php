<?php
include "../lib/connect.php";

if(isset($_POST['add'])) {
    $Varchar = $_POST['varchar1'];
    $Text = $_POST['text1'];
    $Date = $_POST['date1'];
    $Float = $_POST['float1'];

    $stmt = $conn->prepare("INSERT INTO table2(varchar1, text1, date1, float1) VALUES(?,?,?,?)");
    $stmt->bind_param("ssss", $Varchar, $Text, $Date, $Float);

    if($stmt->execute()) {
        echo "<script>alert('Data Saved Successfuly');
        window.location.href='/projects/crudBasic/table2/index.php';</script>";
    } else {
        echo "<script>alert('Failed To Saved Data');
        window.location.href='/projects/crudBasic/table2/index.php'</script>";
    }
}

if(isset($_POST['update'])) {
    $id = $_POST['id'];
    $Varchar = $_POST['varchar1'];
    $Text = $_POST['text1'];
    $Date = $_POST['date1'];
    $Float = $_POST['float1'];

    $stmt = $conn->prepare("UPDATE table2 SET varchar1=?, text1=?, date1=?, float1=? WHERE id=?");
    $stmt->bind_param("ssssi", $Varchar, $Text, $Date, $Float, $id);

    if($stmt->execute()) {
        echo "<script>alert('Data Delleted Successfuly');
        window.location.href='/projects/crudBasic/table2/index.php';</script>";
    } else {
        echo "<script>alert('Failed To Dellete Data');
        window.location.href='/projects/crudBasic/table2/index.php'</script>";
    }
}
?>