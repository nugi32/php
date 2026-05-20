<?php
include "../lib/connect.php";
if (!isset($_GET['id'])) {
    echo "<script>alert('err while getting data');
    window.location.href='/projects/crudBasic/table2/index.php';</script>";
    exit;
}

$id = $_GET['id'];
$query = "SELECT * FROM table2 WHERE id = $id";
$result = mysqli_query($conn, $query);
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
    <div class="d-flex justify-content-center align-items-center vh-100">
        <div class="card border-0 shadow-lg">
            <div class="card-body p-4">
                <h3>Add New Data</h3>

                <form action="proccess.php" method="POST">

                    <div class="form-floating mb-4">
                        <input type="text" class="form-control" name="varchar1" id="varchar1" value="<?php echo $data['varchar1']; ?>" required>
                        <label for="varchar1" class="form-label">Data1</label>
                    </div>

                    
                    <div class="form-floating mb-4">
                        <input type="text" class="form-control" name="text1" value="<?php echo $data['text1']; ?>" required>
                        <label>Data2</label>
                    </div>
                    
                    <div class="form-floating mb-4">
                        <input type="date" class="form-control" name="date1" value="<?php echo $data['date1']?>" required>
                        <label>Data3</label>
                    </div>
                    
                    <div class="form-floating mb-4">
                        <input type="float" class="form-control" name="float1" value="<?php echo $data['float1']?>" required>
                        <label>Data4</label>
                    </div>

                    <div class="d-flex">
                    <button type="submit" name="update" class="btn btn-primary m-1">Submit</button>
                    <a href="/projects/crudBasic/table2/index.php" class="btn btn-danger m-1">Cancel</a>
                    </div>

                </form>
            </div>
        </div>
    </div>
    
</body>
</html>