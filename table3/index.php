<?php
include "../lib/connect.php";
include "../layout/header.php";
include "../layout/footer.php";

$sql = "SELECT * FROM table3";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Document</title>
</head>
<body>
      <div class="container mt-5">
        <div class="top justify-content-between d-flex align-itmes-center mb-4">
            <h1>table2</h1>
            <a href="insert.php" class="btn btn-primary">ADD +</a>
        </div>

        <div class="mainContainer">
            <table class="table table-bordered table-striped table-hover">
                <thead>
                    <tr>
                        <th scope="col">id</th>
                        <th scope="col">Varchar</th>
                        <th scope="col">Text</th>
                        <th scope="col">Date</th>
                        <th scope="col">Int</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if(mysqli_num_rows($result) > 0): 
                        while ($data = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= $data['id']; ?></td>
                            <td><?= $data['varchar1']; ?></td>
                            <td><?= $data['text1']; ?></td>
                            <td><?= $data['date1']; ?></td>
                            <td><?= $data['firstInt']; ?></td>
                            <td> <a href="Edit.php?id=<?= $data['id']?>" class="btn btn-primary">Edit</a> <a href="dellete.php?id=<?= $data['id']?>" class="btn btn-secondary">Dellete</a> </td>
                        </tr>

                        <?php endwhile; ?>

                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center">Cannot Find Any Data</td>
                            </tr>

                        <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>