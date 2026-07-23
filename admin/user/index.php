<?php

$stat = $conn->prepare("SELECT * FROM users");
$stat->execute();
$users = $stat->fetchAll(PDO::FETCH_OBJ);

// Delete
if (isset($_POST["userDeleteBtn"])) {
    $userId = $_POST["userId"];
    $stat = $conn->prepare("DELETE FROM users WHERE id=$userId");
    $stat->execute();
    echo "<script>location.href = 'index.php?page=users'</script>";
}



?>




<div class="container-fluid">

    <!-- Page Heading
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Category List</h1>
    </div> -->

    <!-- Content Row -->
    <div class="row">
        <!-- DataTales Example -->
        <div class="col-md-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3 align-items-center d-flex justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">User Lists</h6>
                    <a href="index.php?page=users-create" class="btn btn-primary btn-sm ">+ Add new</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Id</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php
                                foreach ($users as $user):
                                    ?>
                                    <tr>
                                        <td><?php echo $user->id ?></td>
                                        <td><?php echo $user->name ?></td>
                                        <td><?php echo $user->email ?></td>
                                        <td><?php echo $user->role ?></td>
                                        <td class="">
                                            <form action="" method="post">
                                                <input type="hidden" name="userId" value="<?php echo $user->id ?>">
                                                <a href="index.php?page=users-edit&user_id=<?php echo $user->id  ?>"
                                                    class="btn btn-success btn-sm">Edit</a>
                                                <button href="" name="userDeleteBtn" class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Are you sure Delete!')">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>


                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>


</div>