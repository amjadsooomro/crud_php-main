<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Application - Student Dashboard</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-iYQeCzEYFbKjA/T2uDLTpkwGzCiq6soy8tYaI1GyVh/UjpbCx/TYkiZhlZB6+fzT" crossorigin="anonymous">
    <style>
        body {
            background-color: #f4f6f9;
        }

        h1 {
            padding: 15px;
            border-radius: 5px;
        }

        .table thead th {
            text-align: center;
        }

        .table tbody td {
            vertical-align: middle;
            text-align: center;
        }
    </style>
</head>

<body>

    <div class="container my-5">

        <!-- Header + Add Student Button -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="text-white bg-danger flex-grow-1 text-center">:: CRUD Application ::</h1>
            <a href="insert.php"><button class="btn btn-success ms-3">+ Add Student</button></a>
        </div>

        <!-- Student Table -->
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Student ID</th>
                        <th>Image</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Department Name</th>
                        <th>Age</th>
                        <th colspan="3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    include("db_conn.php");
                    $query = "SELECT * FROM student";
                    $result = mysqli_query($conn, $query);

                    if ($result->num_rows > 0) {
                        while ($res = mysqli_fetch_assoc($result)) {
                    ?>
                            <tr>
                                <td><?php echo $res['id']; ?></td>
                                <td>
                                    <?php 
                                        if(!empty($res['image'])) {
                                            echo '<img src="uploads/'.$res['image'].'" alt="Student Image" width="50">';
                                        } else {
                                            echo 'No Image';
                                        }
                                    ?>
                                </td>
                                <td><?php echo $res['first_name']; ?></td>
                                <td><?php echo $res['last_name']; ?></td>
                                <td><?php echo $res['deppt_name']; ?></td>
                                <td><?php echo $res['age']; ?></td>
                                <td>
                                    <a href="update.php?id=<?php echo $res['id']; ?>" class="btn btn-success btn-sm">Update</a>
                                </td>
                                <td>
                                    <a href="delete.php?id=<?php echo $res['id']; ?>" class="btn btn-danger btn-sm">Delete</a>
                                </td>
                                <td>
                                    <a href="view.php?id=<?php echo $res['id']; ?>" class="btn btn-info btn-sm">View</a>
                                </td>
                            </tr>
                    <?php
                        }
                    } else {
                        echo '<tr><td colspan="9" class="text-center">No records found</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>

    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
