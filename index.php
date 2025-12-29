<?php require_once 'inc/header.php' ?>
<!-- Page Content -->
<!-- Banner Starts Here -->
<div class="banner header-text">
  <div class="owl-banner owl-carousel">
    <div class="banner-item-01">
      <div class="text-content">
        <!-- <h4>Best Offer</h4> -->
        <!-- <h2>New Arrivals On Sale</h2> -->
      </div>
    </div>
    <div class="banner-item-02">
      <div class="text-content">
        <!-- <h4>Flash Deals</h4> -->
        <!-- <h2>Get your best products</h2> -->
      </div>
    </div>
    <div class="banner-item-03">
      <div class="text-content">
        <!-- <h4>Last Minute</h4> -->
        <!-- <h2>Grab last minute deals</h2> -->
      </div>
    </div>
  </div>
</div>
<!-- Banner Ends Here -->

<div class="latest-products">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <div class="section-heading">
          <h2>Latest Posts</h2>
          <!-- <a href="products.html">view all products <i class="fa fa-angle-right"></i></a> -->
        </div>
      </div>


      <?php
      require_once "inc/connect.php";
      require_once "inc/message.php";

      $limit = 3;
      $page = isset($_GET["page"]) ? (int)$_GET["page"] : 1;
      $page = max($page, 1);

      // get total posts
      $query = "SELECT COUNT(id) AS count FROM posts";
      $result = mysqli_query($conn, $query);
      $numOfPosts = mysqli_fetch_assoc($result)['count'];

      $numOfPages = ceil($numOfPosts / $limit);

      if ($page > $numOfPages && $numOfPages > 0) {
        header("Location: " . $_SERVER["PHP_SELF"] . "?page=1");
        exit;
      }

      $offset = ($page - 1) * $limit;

      $query = "SELECT * FROM posts ORDER BY id DESC LIMIT $limit OFFSET $offset";
      $result = mysqli_query($conn, $query);

      $posts = [];
      if (mysqli_num_rows($result) > 0) {
        $posts = mysqli_fetch_all($result, MYSQLI_ASSOC);
      } else {
        $Mes = "No posts found";
      }

      ?>
      <?php Mes("create_success") ?>
      <?php Mes("delete_success") ?>
      <?php Mes("wellcome") ?>
      <?php Mes("logout") ?>
      <?php if (!empty($posts)) : ?>
        <?php foreach ($posts as $post) : ?>
          <div class="col-md-4">
            <div class="product-item">
              <a href="#">
                <img src="assets/images/postimage/<?php echo htmlspecialchars($post['image']); ?>" style="height:12rem;">
              </a>
              <div class="down-content">
                <h4><?php echo htmlspecialchars($post['title']); ?></h4>
                <p class="lead"><?php echo htmlspecialchars($post['created_at']); ?></p>

                <div class="d-flex justify-content-end">
                  <a href="viewPost.php?id=<?php echo (int)$post['id']; ?>" class="btn btn-info">View</a>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else : ?>
        <div class="col-md-4">
          <div class="product-item">
            <img src="assets/images/postimage/default.jpg" style="height:12rem;">
            <div class="down-content">
              <h4>Welcome to My Blog</h4>
              <p class="lead">2025-01-01</p>
              <div class="d-flex justify-content-end">
                <a href="#" class="btn btn-secondary disabled">Demo</a>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="product-item">
            <img src="assets/images/postimage/default.jpg" style="height:12rem;">
            <div class="down-content">
              <h4>First Blog Post</h4>
              <p class="lead">2025-01-02</p>
              <div class="d-flex justify-content-end">
                <a href="#" class="btn btn-secondary disabled">Demo</a>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="product-item">
            <img src="assets/images/postimage/default.jpg" style="height:12rem;">
            <div class="down-content">
              <h4>PHP Blog Example</h4>
              <p class="lead">2025-01-03</p>
              <div class="d-flex justify-content-end">
                <a href="#" class="btn btn-secondary disabled">Demo</a>
              </div>
            </div>
          </div>
        </div>
      <?php endif; ?>



    </div>
  </div>
</div>
<?php if (count($posts) >= 3) : ?>
  <nav aria-label="Page navigation example">
    <ul class="pagination d-flex justify-content-center">

      <li class="page-item <?php echo ($page <= 1) ? 'disabled' : ''; ?>">
        <a class="page-link" href="?page=<?php echo $page - 1; ?>">Previous</a>
      </li>

      <?php for ($i = 1; $i <= $numOfPages; $i++) : ?>
        <li class="page-item <?php echo ($page == $i) ? 'active' : ''; ?>">
          <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
        </li>
      <?php endfor; ?>

      <li class="page-item <?php echo ($page >= $numOfPages) ? 'disabled' : ''; ?>">
        <a class="page-link" href="?page=<?php echo $page + 1; ?>">Next</a>
      </li>

    </ul>
  </nav>
<?php endif; ?>

<?php require_once 'inc/footer.php' ?>