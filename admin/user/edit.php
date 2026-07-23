<?php

// getValue
$userId = $_GET["user_id"];
$stat = $conn->prepare("SELECT * FROM users WHERE  id=$userId");
$stat->execute();
$users = $stat->fetch(PDO::FETCH_OBJ);

// update
if (isset($_POST["userEditBtn"])) {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $role = $_POST["role"];
    $error = "";
    if ($name !== "" && $email !== "" && $role !== "") {
        if ($password == "") {
            $stat = $conn->prepare("UPDATE users SET name='$name' ,email= '$email' ,role = '$role' WHERE id=$userId ");
            $stat->execute();
            echo "<script>location.href = 'index.php?page=users'</script>";
        } else {
            $password = md5($password);
            $stat = $conn->prepare("UPDATE users SET name='$name' ,email= '$email' ,role = '$role',password = '$password' WHERE id=$userId ");
            $stat->execute();
            echo "<script>location.href = 'index.php?page=users'</script>";
        }

    } else {
        $error = "fill everything!";
    }
}




?>


<div class="container-fluid">

    <!-- <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Category Create</h1>
    </div> -->

    <!-- Content Row -->
    <div class="col-md-12">
        <!-- DataTales Example -->
        <div class=" card shadow mb-4">
            <div class="card-header py-3 align-items-center d-flex justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">User Creation Form</h6>
                <a href="index.php?page=users" class="btn btn-primary btn-sm ">Back</a>
            </div>

            <div class="card-body">
                <form action="" method="post">
                    <span class="text-danger"><?php echo $error ?></span>
                    <div class="mb-2">
                        <label for="">Name</label>
                        <input type="text" name="name" class="form-control" value="<?php echo $users->name ?>">
                        <span class="text-danger"><?php echo $nameError ?></span>
                    </div>
                    <div class="mb-2">
                        <label for="">Email</label>
                        <input type="text" name="email" class="form-control" value="<?php echo $users->email ?>">
                        <span class="text-danger"><?php echo $emailError ?></span>
                    </div>
                    <div class="mb-2">
                        <label for="">Role</label>
                        <select name="role" id="" class="form-control">
                            <option value="admin" <?php if ($users->role == 'admin'): ?> selected <?php endif; ?>>admin
                            </option>
                            <option value="user" <?php if ($users->role == 'user'): ?> selected <?php endif; ?>>user
                            </option>
                        </select>
                        <span class="text-danger"><?php echo $roleError ?></span>
                    </div>
                    <div class="mb-2">
                        <label for="">show password</label>
                        <input type="checkbox" id="checkBox" class="selected" onclick="showPass()">
                        <input type="password" id="showPassword" name="password" class="form-control"
                            placeholder="Enter new password" style="display:none;">
                    </div>
                    <button name="userEditBtn" value="btn" class="btn btn-primary">Update</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>

    function showPass() {
        let checkbox = document.getElementById("checkBox");
        let pass = document.getElementById("showPassword");
        if (checkbox.checked) {
            pass.style.display = 'block';
        } else {
            pass.style.display = 'none';
        }

    }
</script>