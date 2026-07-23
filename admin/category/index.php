<?php

$statement = $conn->prepare("SELECT * FROM categories");
$statement->execute();
$categories = $statement->fetchAll(PDO::FETCH_OBJ);
// print_r($categories[0]['name']) ;

// category Delete
if (isset($_POST["categoryDeleteBtn"])) {
    $categoryId = $_POST["categoryId"];
    echo $categoryId;
    $stat = $conn->prepare("DELETE FROM categories WHERE id=$categoryId");
    $stat->execute();

    echo "<script>sweetAlert('Deleted','categories')</script>";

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
                    <h6 class="m-0 font-weight-bold text-primary">Category Lists</h6>
                    <a href="index.php?page=categories-create" class="btn btn-primary btn-sm ">+ Add new</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Id</th>
                                    <th>Name</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php
                                foreach ($categories as $category):
                                    ?>
                                    <tr>
                                        <th><?php echo $category->id ?></th>
                                        <td><?php echo $category->name ?></td>
                                        <td class="">
                                            <form action="" method="post">
                                                <input type="hidden" name="categoryId" value="<?php echo $category->id ?>">
                                                <a href="index.php?page=categories-edit&category_id=<?php echo $category->id ?>"
                                                    class="btn btn-success btn-sm">Edit</a>
                                                <button href="" name="categoryDeleteBtn" class="btn btn-danger btn-sm"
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