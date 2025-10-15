<?php
if(isset($_GET['i'])){
  require_once "security.php";
?>
<html>
  <head>
    <title><?php echo $_GET['h'];?> - Stripmap</title>
    <link rel="icon" href="src/images/<?php echo $sitelogo;?>" type="image/x-icon">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="src/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="src/css/adminlte.min.css">
    <link rel="stylesheet" href="src/css/custom.css">
    <style>
    @media print {
    canvas.chart-canvas {
        min-height: 100%;
        max-width: 100;
        max-height: 100%;
        height: auto!important;
        width: auto!important;
    }
}
</style>
  </head>
  <body>
    <input type="hidden" id="form-pic" value="<?php echo $_GET['i'];?>">
    <input type="hidden" id="form-toll" value="<?php echo $_GET['toll'];?>">
    <input type="hidden" id="form-treat" value="<?php echo $_GET['treat'];?>">
    <input type="hidden" id="form-year" value="<?php echo $_GET['y'];?>">
    <input type="hidden" id="form-fromKM" value="<?php echo $_GET['f'];?>">
    <input type="hidden" id="form-toKM" value="<?php echo $_GET['to'];?>">
    <div id="print-body">
      <table width="100%">
        <tr>
          <td colspan="2">
            <b>TERRATECH CONSULTANTS (M) SDN BHD<br>
            PAVEMENT REHABILITATION WORKS<br>
            <label id="highway"><?php echo $_GET['h'];?></label> - Stripmap</b>
            <img style="position: absolute;top: 0px;right: 10px;" height=60 src="src/images/terra.png">
          </td>
        </tr>
        <tr>
          <td style="vertical-align:top;"><canvas id="canvas" height="4000"></canvas></td>
          <td width="10%" style="vertical-align:top;">
            <div class="row">
              <p class="text-sm"><small>Treatment
              <?php
                $result = executeQuery("SELECT * FROM treatment WHERE treat_status_id=1");
                $counter = 1;
                $count = $result->rowCount();
                while($row = $result->fetch()){
                  echo "<br><i class='fas fa-square fa-2x' style='color:".$row['treat_color'].";'></i> : ".$row['treat_code'];
                }
              ?></small></p>
            </div>
            <div class="row">
              <p class="text-sm"><small>Year
                <table>
              <?php
                for($year=2020;$year<=date("Y",strtotime('+3 years'));$year++){
                  echo "<tr><td><canvas id='patterns_".$year."' height='20' width='20' style='border-top:solid black 1pt;border-bottom:solid black 1pt;border-left:solid black 1pt;border-right:solid black 1pt;'></canvas></td><td> ".$year."</td></tr>";
                }
              ?></table></small></p>
            </div>
          </td>
        </tr>
      </table>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.7.1/chart.js" integrity="sha512-Lii3WMtgA0C0qmmkdCpsG0Gjr6M0ajRyQRQSbTF6BsrVh/nhZdHpVZ76iMIPvQwz1eoXC3DmAg9K51qT5/dEVg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.0.0"></script>
    <script src="src/plugins/jquery/jquery.min.js"></script>
    <script src="src/plugins/select2/js/select2.full.min.js"></script>
    <script src="src/plugins/datatables/jquery.dataTables.min.js"></script>
    <script src="src/js/pavement.js"></script>
    <script>
    getReport(true);
    <?php for($year=2020;$year<=date("Y",strtotime('+3 years'));$year++){?>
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
    ?>
    context.fillStyle = pattern;
    context.fillRect(0, 0, 20, 20);
    <?php }?>
    setTimeout(printing, 1000);
    function printing(){
      window.print();
      window.close();
    }
    </script>
  </body>
</html>
<?php
}
if(isset($_POST['report'])) {
  $path_localhost="http://localhost/pavement";
  $_REAL_SCRIPT_DIR = realpath(dirname($_SERVER['SCRIPT_FILENAME']));
  // $wkhtmltopdf = "C:\Program Files\wkhtmltopdf\bin\wkhtmltopdf.exe";
  $wkhtmltopdf = "C:\Program Files\wkhtmltopdf-0.12.2.4\bin\wkhtmltopdf.exe";

	$id = $_POST['report'];
  $toll = $_POST['toll'];
  $treat = $_POST['treat'];
  $year = $_POST['year'];
	$datetime_code = date("YmdHis");
  $url = "/report/".$datetime_code.".pdf";
  if(file_exists($url)) {
    ?><iframe src='<?php echo $url; ?>' width='100%' height='600' allowfullscreen webkitallowfullscreen></iframe><?php
  } else {
    $myFile = "report\\$datetime_code.bat";
    $fh = fopen($myFile, 'w') or die("can't open file");
    $stringData = "@echo off \n \"$wkhtmltopdf\" -B 10 -L 15 -R 15 -T 10 --page-size A4 --orientation \"Portrait\" \"$path_localhost/print.php?id=$id&t=$toll&tr=$treat&y=$year\" \"$_REAL_SCRIPT_DIR\\report\\$datetime_code.pdf\" \n exit";
    if($id == 1){
      $stringData = "@echo off \n \"$wkhtmltopdf\" -B 10 -L 15 -R 15 -T 10 --page-size A4 --orientation \"Landscape\" \"$path_localhost/print.php?id=$id&t=$toll&tr=$treat&y=$year\" \"$_REAL_SCRIPT_DIR\\report\\$datetime_code.pdf\" \n exit";
    }
    // echo $stringData;
    fwrite($fh, $stringData);
    fclose($fh);
    exec("start report\\$datetime_code.bat");
    $getFile = "report\\$datetime_code.pdf";
    if(file_exists($getFile)) {
      ?><iframe src='<?php echo $getFile; ?>' width='100%' height='600' allowfullscreen webkitallowfullscreen></iframe><?php
    }
  }
}
?>
