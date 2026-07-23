<?php
$userId = $_SESSION["user"]->id;

$stat = $conn->prepare("SELECT * FROM users WHERE id=$userId");
$stat->execute();
$user = $stat->fetchObject();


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
                    <h6 class="m-0 font-weight-bold text-primary">User Profile</h6>

                </div>
                <div class="card-body">
                    <div><strong>Name : </strong><?php echo $user->name ?></div>
                    <div><strong>Email : </strong><?php echo $user->email ?></div>
                    <div><strong>Role : </strong><?php echo $user->role ?></div>
                </div>
            </div>
        </div>
    </div>


</div>