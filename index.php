<?php include "security.php";?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo $sitename." | ".$title;?></title>
  <link rel="icon" href="src/images/<?php echo $sitelogo;?>" type="image/x-icon">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="src/plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="src/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <link rel="stylesheet" href="src/plugins/toastr/toastr.min.css">
  <link rel="stylesheet" href="src/plugins/daterangepicker/daterangepicker.css">
  <link rel="stylesheet" href="src/plugins/datepicker/datepicker3.css">
  <link rel="stylesheet" href="src/plugins/select2/css/select2.min.css">
  <link rel="stylesheet" href="src/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <link rel="stylesheet" href="src/plugins/vegas/vegas.min.css">
  <link rel="stylesheet" href="src/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="src/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
  <link rel="stylesheet" href="src/plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
  <link rel="stylesheet" href="src/plugins/bootstrap-colorpicker/css/bootstrap-colorpicker.min.css">
  <link rel="stylesheet" href="src/css/adminlte.min.css">
  <link rel="stylesheet" href="src/css/custom.css">
</head>
<?php
  if(isset($_SESSION['login']) && !isset($_SESSION['lock'])) {
    ?>
    <body class="hold-transition sidebar-mini">
      <div class="wrapper">
        <!-- <div class="pre-loader">
          <div class="pre-loader-box">
            <div class="loader-logo"><img src="src/images/<?php //echo $sitelogo2;?>"></div>
            <div class='loader-progress' id="progress_div">
              <div class='bar' id='bar1'></div>
            </div>
            <div class='percent' id='percent1'>0%</div>
            <div class="loading-text">
              Loading...
            </div>
          </div>
        </div> -->
        <?php
          include "header.php";
          include "left-menu.php";
        ?>
        <div class="content-wrapper">
          <?php include "breadcrumb.php";?>
          <section class="content">
            <div class="container-fluid">
              <?php
              if(isset($_GET['id'])) {
                if($_GET['id'] == "profile"){
                  require "view/profile.php";
                } else {
                  $id = get_numerics($_GET['id']);
                  $result = executeQuery("SELECT menu_id,menu_file,menu_access FROM menu WHERE menu_id='$id'");
                  if($result->rowCount() > 0){
                    $row = $result->fetch();
                    $access = explode(",",$row['menu_access']);
                    if(in_array($_SESSION["login"]["admin"],$access)){
                      echo "<input id=\"page\" type=\"hidden\" value=\"$id\">";
                      require "view/".$row['menu_file'];
                    } else {
                      require "view/403.php";
                    }
                  } else {
                    require "view/404.php";
                  }
                }
              } else {
                require "view/dashboard.php";
              }
              //   $id = $_GET['id'];
              //   if($id == "profile"){
              //     require "view/profile.php";
              //   } else {
              //     $id = get_numerics($id);
              //     $result = executeQuery("SELECT menu_id,menu_file,menu_access FROM menu WHERE menu_id='$id'");
              //     if($result->rowCount() > 0){
              //       $row = $result->fetch();
              //       $access = explode(",",$row['menu_access']);
              //       if(in_array($_SESSION["login"]["admin"],$access)){
              //     //     echo "<input id=\"page\" type=\"hidden\" value=\"$id\">";
              //     //     require "view/".$row['menu_file'];
              //     //   } else {
              //     //     echo print_r($access;
              //     //     require "view/403.php";
              //     //   }
              //     // } else {
              //     //   $url = "view/".$id.".php";
              //     //   if(file_exists($url)){
              //     //     require $url;
              //     //   } else {
              //     //     require "view/404.php";
              //     //   }
              //     // }
              //   }
              // } else {
              //   require "view/dashboard.php";
              // }
              ?>
            </div>
          </section>
          <button type="button" class="btn btn-danger btn-sm btn-floating btn-lg" id="btn-back-to-top" title="Back to Top"><i class="fas fa-arrow-up"></i></button>
        </div>
        <?php
          include "modal.php";
          include "footer.php";
        ?>
      </div>
    <?php
  } else if(isset($_SESSION['lock'])) {
    echo "<body class=\"hold-transition lockscreen\">";
    include "view/lock.php";
  } else {
    echo "<body class=\"hold-transition login-page\">";
    include "view/login.php";
  }
 ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.7.1/chart.js" integrity="sha512-Lii3WMtgA0C0qmmkdCpsG0Gjr6M0ajRyQRQSbTF6BsrVh/nhZdHpVZ76iMIPvQwz1eoXC3DmAg9K51qT5/dEVg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="src/plugins/jquery/jquery.min.js"></script>
<script src="src/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="src/plugins/toastr/toastr.min.js"></script>
<script src="src/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="src/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="src/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="src/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="src/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="src/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="src/plugins/jszip/jszip.min.js"></script>
<script src="src/plugins/pdfmake/pdfmake.min.js"></script>
<script src="src/plugins/pdfmake/vfs_fonts.js"></script>
<script src="src/plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="src/plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="src/plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
<script src="src/plugins/moment/moment.min.js"></script>
<script src="src/plugins/daterangepicker/daterangepicker.js"></script>
<script src="src/plugins/datepicker/bootstrap-datepicker.js"></script>
<script src="src/plugins/select2/js/select2.full.min.js"></script>
<script src="src/plugins/jquery-validation/jquery.validate.min.js"></script>
<script src="src/plugins/bootstrap-switch/js/bootstrap-switch.min.js"></script>
<script src="src/plugins/vegas/vegas.min.js"></script>
<script src="src/plugins/bootstrap-colorpicker/js/bootstrap-colorpicker.min.js"></script>
<script src="src/js/adminlte.min.js"></script>
<script src="src/js/pavement.js"></script>
<!-- <script src="src/plugins/chart.js/chartjs-plugin-datalabels.js"></script> -->
<?php if(isset($_SESSION['login']) && !isset($_SESSION['lock'])) {?>
  <script src="src/js/demo.js"></script>
  <script src="src/js/process.js"></script>
  <script src="src/js/printThis.js"></script>
<?php }
if(isset($_SESSION["error"])){
  if($_SESSION["error"] == "true") {
    echo "<script>fail('Wrong User ID or Password')</script>";
  } else if($_SESSION["error"] == "access") {
    echo "<script>fail('Permission denied, Please contact sytem admin')</script>";
  }
  unset($_SESSION["error"]);
}
?>
<script>
<?php
if(isset($_GET['id']) && isset($_GET['task'])){
  ?>
  $("#tableComplete").DataTable({
    "responsive": true, "lengthChange": false, "autoWidth": false,
    "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
  }).buttons().container().appendTo('#tableComplete_wrapper .col-md-6:eq(0)');
<?php
}
if($_GET['id'] == 10){
  for($year=2020;$year<=date("Y",strtotime('+3 years'));$year++){
?>
canvas = document.getElementById('patterns_<?php echo $year;?>');
context = canvas.getContext('2d');
  <?php
  if($year == 2020){
    echo "pattern = context.createPattern(plus(), 'repeat');";
  } else if($year == 2021){
    echo "pattern = context.createPattern(zigzag(), 'repeat');";
  } else if($year == 2022){
    echo "pattern = context.createPattern(diagonal(), 'repeat');";
  } else if($year == 2023){
    echo "pattern = context.createPattern(ring(), 'repeat');";
  } else if($year == 2024){
    echo "pattern = context.createPattern(triangleVertical(), 'repeat');";
  } else {
    echo "pattern = context.createPattern(square(), 'repeat');";
  }
  echo "context.fillStyle = pattern;";
  echo "context.fillRect(0, 0, 20, 20);";
}}
?>
$("input[data-bootstrap-switch]").each(function(){
    $(this).bootstrapSwitch('state', $(this).prop('checked'));
  })
$(".login-page,.lockscreen").vegas({
  delay: 7000,
      timer: false,
      shuffle: true,
      firstTransition: 'fade',
      firstTransitionDuration: 5000,
      transition: [ 'fade', 'zoomOut', 'blur', 'fade2', 'zoomOut2' ],
    animation: [ 'kenburnsUp', 'kenburnsDown', 'kenburnsLeft', 'kenburnsRight' ],
      transitionDuration: 5000,
      slides: [
          { src: "src/images/slides/1.jpg" },
          { src: "src/images/slides/2.jpg" },
          { src: "src/images/slides/3.jpg" },
          { src: "src/images/slides/4.jpg" },
          { src: "src/images/slides/5.jpg" },
          { src: "src/images/slides/6.jpg" },
          { src: "src/images/slides/7.jpg" },
          { src: "src/images/slides/8.jpg" },
          { src: "src/images/slides/9.jpg" },
          { src: "src/images/slides/10.jpg" },
          { src: "src/images/slides/11.jpg" }
      ]
  });
</script>
</body>
</html>
