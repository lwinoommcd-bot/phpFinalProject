<?php

// get-Comments
$blogId = $_GET["blog_id"];
$getCommentStat = $conn->prepare("SELECT comments.id,comments.title,comments.created_at,users.name FROM comments
INNER JOIN users ON comments.user_id = users.id WHERE blog_id=$blogId");
$getCommentStat->execute();
$comments = $getCommentStat->fetchAll(PDO::FETCH_OBJ);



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
                    <h6 class="m-0 font-weight-bold text-primary">Comments Lists</h6>

                    <a href="index.php?page=blogs" class="btn btn-primary btn-sm ">Back</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <?php if (count($comments) >= 1): ?>
                            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>Comment Id</th>
                                        <th>user</th>
                                        <th>comment</th>
                                        <th>Created_At</th>

                                    </tr>
                                </thead>

                                <tbody>
                                    <?php
                                    foreach ($comments as $comment):
                                        ?>
                                        <tr>
                                            <td><?php echo $comment->id ?></td>
                                            <td><?php echo $comment->name ?></td>
                                            <td><?php echo $comment->title ?></td>
                                            <td><?php echo $comment->created_at ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>


                            </table>
                        <?php else:
                            echo 'No Comments'; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>


</div>