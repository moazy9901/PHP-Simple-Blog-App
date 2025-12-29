<?php require_once 'inc/header.php' ?>

<!-- Page Content -->
<div class="page-heading products-heading header-text">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <div class="text-content">
          <h4>new Post</h4>
          <h2>add new personal post</h2>
        </div>
      </div>
    </div>
  </div>
</div>

<?php
require_once 'inc/connect.php';
require_once "inc/message.php";

Mes("updated_success");
?>

<div class="best-features about-features">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <div class="section-heading">
          <h2>Our Background</h2>
        </div>
      </div>

      <?php


      if (! isset($_GET['id'])) {
        header('Location: index.php');
        exit;
      }
      $id = intval($_GET['id']);



      $query = "select * from posts where id = $id";
      $result = mysqli_query($conn, $query);
      if (mysqli_num_rows($result) == 1) {
        $post = mysqli_fetch_assoc($result);
      } else {
        $Mes = "no data founed";
      }
      ?>

      <?php if (!empty($post)): ?>
        <div class="col-md-6">
          <div class="right-image">
            <img src="assets/images/postimage/<?php echo $post["image"] ?>" alt="">
          </div>
        </div>
        <div class="col-md-6">
          <div class="left-content">
            <h4><?php echo $post["title"] ?></h4>
            <p><?php echo $post["body"] ?></p>
            <?php if (isset($_SESSION['currentUser'])) : ?>
              <div class="d-flex justify-content-center gap-3">
                <a href="editPost.php?id=<?php echo $post["id"] ?>" class="btn btn-success mr-3 "> edit post</a>

                <a href="handel/deletePost.php?id=<?php echo $post["id"] ?>" class="btn btn-danger "> delete post</a>
              </div>
            <?php endif; ?>
          </div>
        </div>
      <?php
      else:
        echo $Mes;
      endif;
      ?>
    </div>
  </div>
</div>

<?php require_once 'inc/footer.php' ?>