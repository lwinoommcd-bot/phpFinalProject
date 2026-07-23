<?php

$stat = $conn->prepare("SELECT blogs.id,blogs.title,blogs.content,blogs.image,blogs.created_at,categories.name as category_name,users.name as user_name FROM blogs 
INNER JOIN categories ON blogs.category_id = categories.id INNER JOIN users ON blogs.user_id = users.id ");
$stat->execute();
$blogs = $stat->fetchAll(PDO::FETCH_OBJ);

// Delete
if (isset($_POST["blogDeleteBtn"])) {
    $blog_id = $_POST["blogId"];
    $getStat = $conn->prepare("SELECT image FROM blogs WHERE id=$blog_id");
    $getStat->execute();
    $blog = $getStat->fetchObject();
    if ($blog) {
        $imgName = $blog->image;
        $delStat = $conn->prepare("DELETE FROM blogs WHERE id=$blog_id");
        $result = $delStat->execute();
        if ($result) {
            $filePath = "../assets/blog-image/$imgName";
            if (!empty($imgName) && file_exists($filePath)) {
                unlink($filePath);
            }
            echo "<script>sweetAlert('Deleted','blogs')</script>";
        }

    }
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
                    <a href="index.php?page=blogs-create" class="btn btn-primary btn-sm ">+ Add new</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Id</th>
                                    <th>Image</th>
                                    <th>category Id</th>
                                    <th>Title</th>
                                    <th>Content</th>
                                    <th>Author</th>
                                    <th>Create At</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php
                                foreach ($blogs as $blog):
                                    ?>
                                    <tr>
                                        <td><?php echo $blog->id ?></td>
                                        <td><img src="../assets/blog-image/<?php echo $blog->image ?>" alt=""
                                                style="width:100px;height:80px;"></td>
                                        <td><?php echo $blog->category_name ?></td>
                                        <td><?php echo $blog->title ?></td>
                                        <td>
                                            <div class="" style="max-width:400px;max-height:200px;overflow:auto;">
                                                <?php echo $blog->content ?>
                                            </div>
                                        </td>
                                        <td><?php echo $blog->user_name ?></td>
                                        <td><?php echo $blog->created_at ?></td>
                                        <td class="">
                                            <form action="" method="post" class="d-flex align-items-center">
                                                <input type="hidden" name="blogId" value="<?php echo $blog->id ?>">
                                                <a href="index.php?page=blogs-edit&blog_id=<?php echo $blog->id ?>"
                                                    class="btn btn-success btn-sm mr-2">Edit</a>
                                                <button href="" name="blogDeleteBtn" class="btn btn-danger btn-sm mr-2"
                                                    onclick="return confirm('Are you sure Delete!')">Delete</button>
                                                    <a href="index.php?page=blogs-comments&blog_id=<?php echo $blog->id ?>" class="btn btn-info btn-sm ">Comments</a>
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