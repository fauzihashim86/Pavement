<div class="login-box">
  <div class="login-logo"><img src="src/images/<?php echo $sitelogo;?>" height="75"><img src="src/images/<?php echo $sitelogo2;?>" height="75"></div>
  <div class="card card-outline card-success" style="opacity: 0.8;filter: alpha(opacity=30);">
    <div class="card-header text-center">
      <a href="./" class="h1"><i class="fas fa-road"></i> <?php echo $sitename;?></a>
    </div>
    <div class="card-body">
      <p class="login-box-msg">Sign in to start your session</p>
      <form action="login.php" method="post">
        <div class="input-group mb-3">
          <input type="text" class="form-control" name="user" placeholder="User ID" required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-user"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="password" class="form-control" name="password" placeholder="Password" required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-8">&nbsp;</div>
          <div class="col-4">
            <button type="submit" class="btn btn-success btn-block">Sign In</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
<p style="color:#FFF;text-shadow: 1px 1px #000;">Copyright © <?php echo date("Y");?> Group IT, MTD GROUP</p>
