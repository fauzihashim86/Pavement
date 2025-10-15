<div class="lockscreen-wrapper">
  <div class="lockscreen-logo">
    <a href="./" style="color:#FFF;text-shadow: 1px 1px #000;"><?php echo $sitename;?></a>
  </div>
  <div class="lockscreen-name" style="color:#FFF;text-shadow: 1px 1px #000;"><?php echo $_SESSION["login"]["name"];?></div>
  <div class="lockscreen-item">
    <div class="lockscreen-image">
      <img src="src/images/mtd_logo.png" alt="User Image">
    </div>
    <form class="lockscreen-credentials" action="login.php" method="post">
      <div class="input-group">
        <input type="password" name="pass" class="form-control" placeholder="password" required>
        <div class="input-group-append">
          <button type="submit" class="btn">
            <i class="fas fa-arrow-right text-muted"></i>
          </button>
        </div>
      </div>
    </form>
  </div>
  <div class="help-block text-center" style="color:#FFF;text-shadow: 1px 1px #000;">
    Enter your password to retrieve your session
  </div>
  <div class="text-center">
    <a href="login.php">Or sign in as a different user</a>
  </div>
  <div class="lockscreen-footer text-center" style="color:#FFF;text-shadow: 1px 1px #000;">
    Copyright &copy; <?php echo date("Y");?> Group IT, MTD GROUP
  </div>
</div>
