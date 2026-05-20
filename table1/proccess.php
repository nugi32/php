<?php 
include "../lib/connect.php";
 if(isset($_POST['save'])) {
    $Varchar1 = $_POST['varchar1'];
    $Varchar2 = $_POST['varchar2'];
    $Text1= $_POST['text1'];
    $Date = $_POST['date'];

    $statement = $conn->prepare("INSERT INTO table1 (varchar1, varchar2, text1, date) VALUES(?,?,?,?)");

    $statement->bind_Param("ssss", $Varchar1, $Varchar2, $Text1, $Date);

    if($statement->execute()) {
        echo "<script>alert('data saved successfuly');
        window.location.href='index.php'</script>";
    } else {
        echo "<script>alert('failed to save data');
        window.location.href='index.php'</script>";
    }

    $statement->close();
    $conn->close();
 }

 if(isset($_POST['update'])) {
    $id = $_POST['id'];
    $varchar1 = $_POST['varchar1'];
    $varchar2 = $_POST['varchar2'];
    $text1 = $_POST['text1'];
    $date = $_POST['date'];

    $stmt = $conn->prepare("UPDATE table1 SET varchar1=?, varchar2=?, text1=?, date=? WHERE id=? ");

    $stmt->bind_param("ssssi", $varchar1, $varchar2, $text1, $date, $id);

    if($stmt->execute()) {
        echo "<script>alert('data updated successfully');
        window.location.href='index.php'</script>";
    } else {
        
        echo "<script>alert('data failed to update data');
        window.location.href='index.php'</script>";
    }
 }
?>