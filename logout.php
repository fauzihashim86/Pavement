<?php
if(session_id() == '') {
	session_start();
}
if($_SESSION['secure_app'] == "true") {
	session_unset();
  session_destroy();
  ?>
  <script>
    window.close();
  </script>
  <?php
	header("Location: ./");
} else {
  session_destroy();
  header("Location: ./");
}
?>
