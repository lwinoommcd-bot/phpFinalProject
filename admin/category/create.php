<?php
$nameError = "";
if (isset($_POST["categoriesBtn"])) {
    $name = $_POST["name"];
    if ($name == "") {
        $nameError = "Name field is required!";
    } else {
        $stmt = $conn->prepare("INSERT INTO categories (name) VALUES ('$name')");
        $stmt->execute();


        echo "<script>sweetAlert('Created','categories')</script>";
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
                <h6 class="m-0 font-weight-bold text-primary">Category Creation Form</h6>
                <a href="index.php?page=categories" class="btn btn-primary btn-sm ">Back</a>
            </div>

            <div class="card-body">
                <form action="" method="post">
                    <div class="mb-2">
                        <label for="">Name</label>
                        <input type="text" name="name" class="form-control">
                        <span class="text-danger"><?php echo $nameError ?></span>
                    </div>

                    <button name="categoriesBtn" value="btn" class="btn btn-primary">Submit</button>
                </form>
            </div>
        </div>
    </div>


</div>