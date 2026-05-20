<?php
include "../lib/connect.php";

if (!isset($_GET['id'])) {
    echo "<script>alert('err while getting data');
    window.location.href='/projects/crudBasic/table2/index.php';</script>";
    exit;
}

$id = $_GET['id'];
$sql = "SELECT * FROM table3 WHERE id = $id";
$result = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Document</title>
</head>

<body class="bg-primary-subtle">
    <div class="container vh-100 d-flex justify-content-center align-items-center">

        <div class="card border-0 shadow-lg p-4" style="width: 400px;">
            <h3 class="mb-4">Update Data</h3>
            <form method="POST" action="proccess.php">

                <div class="form-floating mb-3">
                    <input type="text" name="varchar1" class="form-control" placeholder="Data1" value="<?php echo $data['varchar1']; ?>" required>
                    <label class="form-label">Data1</label>
                </div>

                <div class="form-floating mb-3">
                    <input type="text" name="text1" class="form-control" placeholder="Data1" value="<?php echo $data['text1']; ?>" required>
                    <label class="form-label">Data1</label>
                </div>

                <div class="form-floating mb-3">
                    <input type="date" name="date1" class="form-control" placeholder="Data1" value="<?php echo $data['date1']; ?>" required>
                    <label class="form-label">Data1</label>
                </div>

                <div class="form-floating mb-3">
                    <input type="int" name="firstInt" class="form-control" placeholder="Data1" value="<?php echo $data['firstInt']; ?>" required>
                    <label class="form-label">Data1</label>
                </div>

                <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
                <div class="m-3 d-flex">
                    <button name="update" type="submit" class="btn btn-primary m-1">Submit</button>
                    <a href="/projects/crudBasic/table3/index.php" class="btn btn-danger m-1">Cancel</a>
                </div>

            </form>
        </div>
    </div>
</body>
</html>