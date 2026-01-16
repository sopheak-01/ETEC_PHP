<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Form</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container mt-4 p-4 shadow rounded-2 w-50">
        <h2 class="text-center mb-4">Form</h2>

        <form action="insert.php" method="post">

            <!-- Employee Name -->
            <div class="mb-3">
                <label for="name" class="form-label">Employee Name</label>
                <input type="text" id="name" name="name" class="form-control" placeholder="Enter Employee Name..."
                    required>
            </div>

            <!-- Gender -->
            <div class="mb-3">
                <label for="gender" class="form-label">Gender</label>
                <select name="gender" id="gender" class="form-select" required>
                    <option value="" disabled selected>-- Select Gender --</option>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                </select>
            </div>

            <!-- Email -->
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="Enter email..." required>
            </div>

            <!-- Position -->
            <div class="mb-3">
                <label for="position" class="form-label">Position</label>
                <select name="position" id="position" class="form-select" required>
                    <option value="" disabled selected>-- Select Position --</option>
                    <option value="manager">Manager</option>
                    <option value="assistant">Assistant</option>
                    <option value="developer">Developer</option>
                    <option value="designer">Designer</option>
                    <option value="accountant">Accountant</option>
                    <option value="hr">HR</option>
                    <option value="marketing">Marketing</option>
                    <option value="sales">Sales</option>
                    <option value="intern">Intern</option>
                </select>
            </div>

            <!-- Salary -->
            <div class="mb-4">
                <label for="salary" class="form-label">Salary</label>
                <input type="number" id="salary" name="salary" class="form-control" placeholder="Enter salary..."
                    required>
            </div>

            <!-- Submit Button -->
            <div class="d-flex justify-content-center">
                <button name="btnSubmit" type="submit" class="btn btn-success px-4">
                    Submit
                </button>
            </div>

        </form>
    </div>

</body>

</html>