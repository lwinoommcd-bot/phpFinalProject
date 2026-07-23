<?php
session_start();
// getCategories
$stat = $conn->prepare("SELECT * FROM categories");
$stat->execute();
$categories = $stat->fetchAll(PDO::FETCH_OBJ);

// Update
$blog_id = $_GET["blog_id"];
$getStat = $conn->prepare("SELECT * FROM blogs WHERE id=$blog_id");
$getStat->execute();
$blog = $getStat->fetchObject();


$fillError = "";
if (isset($_POST["blogUpdateBtn"])) {
    $title = $_POST["title"];
    $category_id = $_POST["category_id"];
    $content = $_POST["content"];
    $imgName = $_FILES["img"]["name"];
    $imgTam = $_FILES["img"]["tmp_name"];
    $imgType = $_FILES["img"]["type"];

    if ($title == "" || $content == "") {
        $fillError = "Fill all";
    } else {
        if ($imgName == "") {
            $stat = $conn->prepare("UPDATE blogs SET title='$title',category_id='$category_id',content='$content' WHERE id=$blog_id");
        } else {
            $oldImagePath = "../assets/blog-image/$blog->image";
            if (!empty($blog->image) && file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }
            $imgName = uniqid() . '-' . $imgName;
            if (in_array($imgType, ['image/png', 'image/jpeg', 'image/jpg'])) {
                move_uploaded_file($imgTam, "../assets/blog-image/$imgName");
            }
            $stat = $conn->prepare("UPDATE blogs SET title='$title',category_id='$category_id',content='$content',image='$imgName' WHERE id=$blog_id");
        }

        if ($stat->execute()) {
            echo "<script>location.href = 'index.php?page=blogs' </script>";
        }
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
                <h6 class="m-0 font-weight-bold text-primary">Blog Creation Form</h6>
                <a href="index.php?page=blogs" class="btn btn-primary btn-sm ">Back</a>
            </div>

            <div class="card-body">
                <form action="" method="post" enctype="multipart/form-data">
                    <span class="text-danger"><?php echo $fillError ?></span>
                    <div class="mb-2">
                        <label for="">Title</label>
                        <input type="text" name="title" value="<?php echo $blog->title ?>" class="form-control">
                        <span class="text-danger"><?php ?></span>
                    </div>
                    <div class="mb-2">
                        <label for="">category</label>
                        <select name="category_id" class="form-control">
                            <option value="">Select category</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo $category->id; ?>" <?php
                                   if ($category->id == $blog->category_id) {
                                       echo "selected";
                                   }
                                   ?>><?php echo $category->name ?> </option>
                            <?php endforeach; ?>

                        </select>
                        <span class="text-danger"><?php echo $nameError ?></span>
                    </div>
                    <div class="mb-2">
                        <label for="">Content</label>
                        <textarea name="content" id="" class="form-control"><?php echo $blog->content ?></textarea>
                        <span class="text-danger"><?php ?></span>
                    </div>
                    <div class="mb-2">
                        <label for="">Image</label>
                        <input type="file" name="img" class="form-control-file mb-2">
                        <img src="../assets/blog-image/<?php echo $blog->image ?>" style="width:80px;height:50px"
                            alt="">
                        <span class="text-danger"><?php ?></span>
                    </div>
                    <button name="blogUpdateBtn" value="btn" class="btn btn-primary">Update</button>
                </form>
            </div>
        </div>
    </div>


</div>