<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Table</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container-fluid mt-5 p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0">Employee List</h2>
            <a href="form.php" class="btn btn-success btn-lg">+ Add Employee</a>
        </div>

        <div class="table-responsive shadow rounded-3">
            <table class="table table-hover table-striped mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Gender</th>
                        <th>Email</th>
                        <th>Position</th>
                        <th>Salary</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                include 'connection.php';
                $select = "SELECT * FROM tbl_employee";
                $ex = mysqli_query($conn, $select);
                while($row = mysqli_fetch_assoc($ex)){
                    echo '
                    <tr>
                        <td><strong>'.$row['id'].'</strong></td>
                        <td>'.$row['name'].'</td>
                        <td>'.$row['gender'].'</td>
                        <td>'.$row['email'].'</td>
                        <td>'.$row['position'].'</td>
                        <td>$'.$row['salary'].'</td>
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                <form action="delete.php" method="post" style="display:inline;">
                                    <input type="hidden" name="id" value="'.$row['id'].'">
                                    <button type="submit" name="delete" class="btn btn-outline-danger btn-sm">Delete</button>
                                </form>
                                <a href="edit.php?id='.$row['id'].'" class="btn btn-outline-warning btn-sm">Edit</a>
                            </div>
                        </td>
                    </tr>
                    ';
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>

</body>

</html>