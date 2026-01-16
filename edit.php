<?php
include 'connection.php';

$id = $_GET['id'];
$select = "SELECT * FROM tbl_employee WHERE id = $id";
$result = mysqli_query($conn, $select);
$row = mysqli_fetch_assoc($result);

if (isset($_POST['btnUpdate'])) {
    $name     = $_POST['name'];
    $gender   = $_POST['gender'];
    $email    = $_POST['email'];
    $position = $_POST['position'];
    $salary   = $_POST['salary'];

    $update = "UPDATE tbl_employee SET name='$name', gender='$gender', email='$email', position='$position', salary='$salary' WHERE id=$id";
    
    $execute = mysqli_query($conn, $update);

    if ($execute) {
        header('location: table.php');
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Employee</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container mt-4 p-4 shadow rounded-2 w-50">
        <h2 class="text-center mb-4">Edit Employee</h2>

        <form action="edit.php?id=<?php echo $row['id']; ?>" method="post">

            <!-- Employee Name -->
            <div class="mb-3">
                <label for="name" class="form-label">Employee Name</label>
                <input type="text" id="name" name="name" class="form-control" value="<?php echo $row['name']; ?>"
                    required>
            </div>

            <!-- Gender -->
            <div class="mb-3">
                <label for="gender" class="form-label">Gender</label>
                <select name="gender" id="gender" class="form-select" required>
                    <option value="male" <?php echo ($row['gender'] == 'male') ? 'selected' : ''; ?>>Male</option>
                    <option value="female" <?php echo ($row['gender'] == 'female') ? 'selected' : ''; ?>>Female</option>
                </select>
            </div>

            <!-- Email -->
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email" class="form-control" value="<?php echo $row['email']; ?>"
                    required>
            </div>

            <!-- Position -->
            <div class="mb-3">
                <label for="position" class="form-label">Position</label>
                <select name="position" id="position" class="form-select" required>
                    <option value="manager" <?php echo ($row['position'] == 'manager') ? 'selected' : ''; ?>>Manager
                    </option>
                    <option value="assistant" <?php echo ($row['position'] == 'assistant') ? 'selected' : ''; ?>>
                        Assistant</option>
                    <option value="developer" <?php echo ($row['position'] == 'developer') ? 'selected' : ''; ?>>
                        Developer</option>
                    <option value="designer" <?php echo ($row['position'] == 'designer') ? 'selected' : ''; ?>>Designer
                    </option>
                    <option value="accountant" <?php echo ($row['position'] == 'accountant') ? 'selected' : ''; ?>>
                        Accountant</option>
                    <option value="hr" <?php echo ($row['position'] == 'hr') ? 'selected' : ''; ?>>HR</option>
                    <option value="marketing" <?php echo ($row['position'] == 'marketing') ? 'selected' : ''; ?>>
                        Marketing</option>
                    <option value="sales" <?php echo ($row['position'] == 'sales') ? 'selected' : ''; ?>>Sales</option>
                    <option value="intern" <?php echo ($row['position'] == 'intern') ? 'selected' : ''; ?>>Intern
                    </option>
                </select>
            </div>

            <!-- Salary -->
            <div class="mb-4">
                <label for="salary" class="form-label">Salary</label>
                <input type="number" id="salary" name="salary" class="form-control"
                    value="<?php echo $row['salary']; ?>" required>
            </div>

            <!-- Submit Button -->
            <div class="d-flex justify-content-center gap-2">
                <button name="btnUpdate" type="submit" class="btn btn-primary px-4">
                    Update
                </button>
                <a href="table.php" class="btn btn-secondary px-4">Cancel</a>
            </div>

        </form>
    </div>

</body>

</html>