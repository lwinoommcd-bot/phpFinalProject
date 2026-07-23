<?php
require_once("layout/header.php");

// nav
require_once("layout/navbar.php");

// getBlog
$blogId = $_GET["blog_id"];
$stat = $conn->prepare("SELECT  blogs.title,blogs.content,blogs.image,blogs.created_at,users.name  FROM blogs
INNER JOIN  users ON blogs.user_id = users.id WHERE blogs.id=$blogId ");
$stat->execute();
$blogs = $stat->fetchObject();

//create Comment
if (isset($_POST["commentBtn"])) {
    $text = $_POST["text"];
    $userId = $_SESSION["user"]->id;
    // $date = date('Y-m-d H:i:s');
    $statComment = $conn->prepare("INSERT INTO comments (title, blog_id, user_id, created_at)
     VALUES ('$text',$blogId, $userId , NOW())");
    $result = $statComment->execute();

    if ($result) {

        echo "<script>location.href='blog-detail.php?blog_id=$blogId'</script>";
    } else {

        echo "<script>alert('Failed!');</script>";
    }
}

// get-Comments
$getCommentStat = $conn->prepare("SELECT comments.title,comments.created_at,users.name FROM comments
INNER JOIN users ON comments.user_id = users.id WHERE blog_id=$blogId");
$getCommentStat->execute();
$comments = $getCommentStat->fetchAll(PDO::FETCH_OBJ);



?>


<div id="blog-detail">
    <div class="container">
        <div class="row mt-5">
            <div class="col-md-8">
                <h3 data-aos="fade-right" data-aos-duration="2000">Blog Detail</h3>
                <div class="heading-line" data-aos="fade-left" data-aos-duration="2000"></div>
                <div class="card my-3" data-aos="zoom-in" data-aos-duration="2000">
                    <div class="card-body p-0">
                        <div class="img-wrapper">
                            <img src="assets/blog-image/<?php echo $blogs->image ?>" class="img-fluid" alt="">
                        </div>
                        <div class="content p-3">
                            <h5><?php echo $blogs->title ?></h5>
                            <div class="mb-3"><?php echo $blogs->created_at . "|" . $blogs->name ?></div>
                            <p>
                                <?php echo $blogs->content ?>
                            </p>
                        </div>
                    </div>
                </div>


                <!-- Comment -->
                <div class="comment">
                    <?php if (!isset($_SESSION["user"])): ?>
                        <a href="#signIn" data-bs-toggle="offcanvas" aria-controls="staticBackdrop"
                            class="btn btn-sm fw-bold">Comment</a>
                    <?php endif; ?>
                    <?php if (isset($_SESSION["user"])): ?>
                        <form action="" data-aos="fade-left" data-aos-duration="2000" method="post">
                            <!-- <input type="hidden" name="blog_id" value="<?php echo $blogId ?>"> -->
                            <div class="mb-2">
                                <textarea name="text" rows="5" class="form-control" placeholder="Leave a comment"
                                    required></textarea>
                            </div>
                            <button class="btn" name="commentBtn" type="submit">Submit</button>
                        </form>
                    <?php endif; ?>


                    <?php foreach ($comments as $comment): ?>
                        <div class="card card-body my-3" data-aos="fade-right" data-aos-duration="2000">
                            <h6><?php echo $comment->name ?></h6>
                            <?php echo $comment->title ?>
                            <div class="mt-3">
                                <span class="float-end"><?php echo $comment->created_at ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>

                </div>
            </div>
            <!-- Blogs Categories -->
            <?php require_once("layout/right-side.php") ?>
        </div>
    </div>
</div>

<?php
require_once('layout/footer.php');
?>