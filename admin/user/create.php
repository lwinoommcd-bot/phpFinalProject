<?php

if (isset($_POST["userCreateBtn"])) {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $password = md5($password);
    $role = $_POST["role"];
    $error = "";
    if ($name !== "" && $email !== "" && $password !== "" && $role !== "") {
        $stat = $conn->prepare("INSERT INTO users(name,email,role,password) VALUES('$name','$email','$role','$password')");
        $stat->execute();
        echo "<script>location.href = 'index.php?page=users'</script>";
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
                        <input type="text" name="name" class="form-control">
                        <span class="text-danger"><?php echo $nameError ?></span>
                    </div>
                    <div class="mb-2">
                        <label for="">Email</label>
                        <input type="text" name="email" class="form-control">
                        <span class="text-danger"><?php echo $emailError ?></span>
                    </div>
                    <div class="mb-2">
                        <label for="">Role</label>
                        <select name="role" id="" class="form-control">
                            <option value="admin">admin</option>
                            <option value="user">user</option>
                        </select>
                        <span class="text-danger"><?php echo $roleError ?></span>
                    </div>
                    <div class="mb-2">
                        <label for="">Password</label>
                        <input type="password" name="password" class="form-control">
                        <span class="text-danger"><?php echo $passwordError ?></span>
                    </div>
                    <button name="userCreateBtn" value="btn" class="btn btn-primary">Submit</button>
                </form>
            </div>
        </div>
    </div>


</div>