<?php

function Mes($key , $state = "success"){ ?>
    <div class="my-1">
        <?php
  if (isset($_SESSION[$key])):
    $message = $_SESSION[$key];
  ?>
    <div
    class="alert alert-<?php echo $state?> w-75 mx-auto"
    role="alert">
    <strong><?php echo $state?> : </strong> <?php echo $message ?>
</div>
<?php
  endif;
  ?>
  <?php unset($_SESSION[$key]) ?>
</div>
<?php } ?>