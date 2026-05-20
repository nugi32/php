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
                        <input type="text" class="form-control" name="varchar1" placeholder="Data1" required>
                        <label>Data1</label>
                    </div>


                    <div class="form-floating mb-4">
                        <input type="text" class="form-control" name="text1" placeholder="Data2" required>
                        <label>Data2</label>
                    </div>

                    <div class="form-floating mb-4">
                        <input type="date" class="form-control" name="date1" placeholder="Data3" required>
                        <label>Data3</label>
                    </div>

                    <div class="form-floating mb-4">
                        <input type="float" class="form-control" name="float1" placeholder="Data4" required>
                        <label>Data4</label>
                    </div>

                    <div class="d-flex">
                        <button type="submit" name="add" class="btn btn-primary m-1">Submit</button>
                        <a href="/projects/crudBasic/table2/index.php" class="btn btn-danger m-1">Cancel</a>
                    </div>

                </form>
            </div>
        </div>
    </div>

</body>

</html>