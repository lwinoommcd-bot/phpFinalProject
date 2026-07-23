<?php


$categoryId = $_GET["category_id"];
$stat = $conn->prepare("SELECT * FROM categories WHERE id=$categoryId");
$stat->execute();
$result = $stat->fetchObject();

// update
if (isset($_POST["categoriesEditBtn"])) {
    $categoryName = $_POST["name"];
    $nameError = "";
    if ($categoryName !== "") {
        $stat = $conn->prepare("UPDATE categories SET name= '$categoryName' WHERE id=$categoryId ");
        $stat->execute();
        echo "<script>location.href ='index.php?page=categories'</script>";
    } else {
        $nameError = "This fill needed!";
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
                <h6 class="m-0 font-weight-bold text-primary">Category Edit Form</h6>
                <a href="index.php?page=categories" class="btn btn-primary btn-sm ">Back</a>
            </div>

            <div class="card-body">
                <form action="" method="post">
                    <div class="mb-2">
                        <label for="">Name</label>
                        <input type="text" name="name" class="form-control" value="<?php echo $result->name ?>">
                        <span class="text-danger"><?php echo $nameError ?></span>
                    </div>

                    <button name="categoriesEditBtn" value="btn" class="btn btn-primary btn-sm">Update</button>
                </form>
            </div>
        </div>
    </div>


</div>