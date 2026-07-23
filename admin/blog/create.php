<?php
session_start();
// getCategories
$stat = $conn->prepare("SELECT * FROM categories");
$stat->execute();
$categories = $stat->fetchAll(PDO::FETCH_OBJ);



$fillError = "";
if (isset($_POST["blogCreateBtn"])) {
    $title = $_POST["title"];
    $category_id = $_POST["category_id"];
    $content = $_POST["content"];
    $user_id = $_SESSION["user"]->id;
    $imgName = $_FILES["img"]["name"];
    $imgTam = $_FILES["img"]["tmp_name"];
    $imgType = $_FILES["img"]["type"];

    if ($title == "" || $content == "") {
        $fillError = "Fill all";
    } else {
        $imgName = uniqid() . '-' . $imgName;
        if (in_array($imgType, ['image/png', 'image/jpeg', 'image/jpg'])) {
            move_uploaded_file($imgTam, "../assets/blog-image/$imgName");
        }

        $stat = $conn->prepare("INSERT INTO blogs (title,category_id,content,image,user_id,created_at) 
        VALUES ('$title',$category_id,'$content','$imgName',$user_id, NOW())");
        if ($stat->execute()) {
            echo "<script>sweetAlert('Created','blogs')</script>";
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
                        <input type="text" name="title" class="form-control">
                        <span class="text-danger"><?php echo $nameError ?></span>
                    </div>
                    <div class="mb-2">
                        <label for="">category</label>
                        <select name="category_id" class="form-control">
                            <option value="">Select category</option>
                            <?php foreach ($categories as $category): ?> 
                            <option value="<?php echo $category->id; ?> "><?php echo $category->name ?> </option>
                            <?php endforeach;?> 
                            
                        </select>
                        <span class="text-danger"><?php echo $nameError ?></span>
                    </div>
                    <div class="mb-2">
                        <label for="">Content</label>
                        <textarea name="content" id="" class="form-control"></textarea>
                        <span class="text-danger"><?php echo $emailError ?></span>
                    </div>
                    <div class="mb-2">
                        <label for="">Image</label>
                        <input type="file" name="img" class="form-control-file">
                        <span class="text-danger"><?php ?></span>
                    </div>
                    <button name="blogCreateBtn" value="btn" class="btn btn-primary">Create</button>
                </form>
            </div>
        </div>
    </div>


</div>