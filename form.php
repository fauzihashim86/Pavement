<?php
include "security.php";
if(isset($_GET['r'])){
  $report = $_GET['r'];
	$toll= $_GET['t'];
	$treat= $_GET['tr'];
	// $year = $_GET['y'];
  $year = explode(",",$_GET['y']);
  $size = sizeof($year);
  $col = $size*3+3;
?>
<html>
  <head>
    <title>Pavement Management System - Summary</title>
    <link rel="icon" href="src/images/<?php echo $sitelogo;?>" type="image/x-icon">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="src/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="src/css/adminlte.min.css">
    <link rel="stylesheet" href="src/css/custom.css">
  </head>
  <body>
    <?php
    if($report == 1){?>
    <div class="row">
      <div class="col-12 text-center"><h5><b>PAVEMENT REHABILTATION WORKS - SUMMARY<b></h5></div>
    </div>
    <div class="row">
      <div class="col-12"><h5>SECTION : <b><?php echo getToll($toll);?></b></h5></div>
      <div class="col-12">
        <table class="table table-bordered">
          <thead>
            <tr class="text-center">
              <th colspan="<?php echo $col;?>"><?php echo getToll($toll);?></th>
            </tr>
            <tr class="text-center">
              <th rowspan="2" style="vertical-align:middle;">DESCRIPTION</th>
              <th rowspan="2" style="vertical-align:middle;">OVERALL LANE-KM</th>
              <?php
              foreach ($year as $key => $value) {
                $next = $value+1;
              ?>
                <th colspan="3"><?php echo $value."-".$next;?></th>
              <?php }?>
              <th rowspan="2" style="vertical-align:middle;">PERCENTAGE WORK DONE %</th>
            </tr>
            <tr class="text-center">
              <?php foreach($year as $key => $value) {?>
                <th width="200">IKRAM</th>
                <th width="200">TTC</th>
                <th width="200">WORK DONE</th>
              <?php }?>
            </tr>
          </thead>
          <tbody>
            <tr class="text-center">
              <td class="text-left">MAIN LINE</td>
              <td><?php echo $main = getTotalLane('main',$toll);?></td>
              <?php foreach($year as $key => $value) {?>
                <td><?php echo getLaneKM(7,'1,2,3',$value);?></td>
                <td><?php echo getLaneKM(8,'1,2,3',$value);?></td>
                <td><?php echo $mainPlus = getLaneKM(9,'1,2,3',$value);$mainDone += $mainPlus;?></td>
              <?php }?>
              <td><?php echo number_format($mainDone/$main*100,2);?></td>
            </tr>
            <tr class="text-center">
              <td class="text-left">RAMP INTERCHANGE</td>
              <td><?php echo $ramp = getTotalLane('ramp',$toll);?></td>
              <?php foreach($year as $key => $value) {?>
                <td><?php echo getLaneKM(7,4,$value);?></td>
                <td><?php echo getLaneKM(8,4,$value);?></td>
                <td><?php echo $rampPlus = getLaneKM(9,4,$value);$rampDone += $rampPlus;?></td>
              <?php }?>
              <td><?php echo number_format($rampDone/$ramp*100,2);?></td>
            </tr>
            <tr class="text-center">
              <td class="text-left">LAYBY / REST & SERVICE AREA (RSA)</td>
              <td><?php echo $rsa = getTotalLane('rsa',$toll);?></td>
              <?php foreach($year as $key => $value) {?>
                <td><?php echo getLaneKM(7,5,$value);?></td>
                <td><?php echo getLaneKM(8,5,$value);?></td>
                <td><?php echo $rsaPlus = getLaneKM(9,5,$value);$rsaDone += $rsaPlus;?></td>
              <?php }?>
              <td><?php echo number_format($rsaDone/$rsa*100,2);?></td>
            </tr>
            <tr class="text-center">
              <td class="text-left">TOTAL</td>
              <td><?php echo $total = getTotalLane('main',$toll)+getTotalLane('ramp',$toll)+getTotalLane('rsa',$toll);?></td>
              <?php foreach($year as $key => $value) {?>
                <td><?php echo getLaneKM(7,'1,2,3,4,5',$value);?></td>
                <td><?php echo getLaneKM(8,'1,2,3,4,5',$value);?></td>
                <td><?php echo $totalPlus = getLaneKM(9,'1,2,3,4,5',$value);$totalDone += $totalPlus;?></td>
              <?php }?>
              <td><?php echo number_format($totalDone/$total*100,2);?></td>
            </tr>
            <tr class="text-center">
              <td class="text-left">TOTAL COST (RM)</td>
              <td bgcolor="#D3D3D3"></td>
              <?php foreach($year as $key => $value) {?>
                <td><?php echo number_format(getLaneKM(7,'1,2,3,4,5',$value)*$ikram,2);?></td>
                <td><?php echo number_format(getLaneKM(8,'1,2,3,4,5',$value)*$ttc,2);?></td>
                <td><?php echo number_format(getLaneKM(9,'1,2,3,4,5',$value)*$done,2);?></td>
              <?php }?>
              <td bgcolor="#D3D3D3"></td>
            </tr>
            <tr class="text-center">
              <td class="text-left">COST/LANE-KM (RM)</td>
              <td bgcolor="#D3D3D3"></td>
              <?php foreach($year as $key => $value) {?>
                <td><?php echo number_format($ikram,2);?></td>
                <td><?php echo number_format($ttc,2);?></td>
                <td><?php echo number_format($done,2);?></td>
              <?php }?>
              <td bgcolor="#D3D3D3"></td>
            </tr>
          </tbody>
          <tfoot>
            <tr class="text-center">
              <th colspan="2">PERCENTAGE WORK DONE (%)</th>
              <?php
              $total = getTotalLane('main',$toll)+getTotalLane('ramp',$toll)+getTotalLane('rsa',$toll);
              foreach($year as $key => $value) {?>
                <th colspan="3"><?php echo number_format(getLaneKM(9,'1,2,3,4,5',$value)/$total*100,2);?></th>
              <?php }?>
              <th bgcolor="#D3D3D3"></th>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
    <?php } else if($report == 2){
      $count = 0;
      $reports = count($year);
      foreach ($year as $key => $value) {
        if($count>0){
      ?>
        <div class="row">
          <div class="col-12 text-center"><hr></div>
        </div>
      <?php }?>
      <div class="row">
        <div class="col-12 text-center"><h5><b><?php echo strtoupper("Pavement Rehabiltation Works - Treatment");?><b></h5></div>
      </div>
      <div class="row">
        <div class="col-12"><h5>SECTION : <b><?php echo getToll($toll);?></b></h5></div>
        <div class="col-12"><h5>YEAR : <b><?php echo $value;?></b></h5></div>
        <div class="col-12">
          <table class="table table-bordered">
            <thead>
              <tr class="text-center">
                <th>&nbsp;</th>
                <th>METHOD OF TREATMENT</th>
                <th>LANE-KM</th>
                <th>COST (RM)</th>
                <th>COST/LANE-KM (RM)</th>
                <th>REMARK</th>
              </tr>
            </thead>
            <tbody>
              <?php
                $counter = 1;
                $laneKM = 0;
                $costs = 0;
                if(!$_GET['tr']){
                  $query = "SELECT treat_id,treat_code,treat_cost FROM treatment";
                } else {
                  $query = "SELECT treat_id,treat_code,treat_cost FROM treatment WHERE treat_id IN($treat)";
                }
                $result = executeQuery($query);
                while ($row = $result->fetch()) {
              ?>
                <tr class="text-center">
                  <td><?php echo $counter++;?></td>
                  <td class="text-left"><?php echo $row['treat_code'];?></td>
                  <td>
                    <?php
                      $results = executeQuery("SELECT SUM(form_laneKM) AS lane FROM form WHERE form_company_id=9 AND form_status_id=1	AND form_toll_id='$toll' AND form_year='$value' AND form_treat_id=".$row['treat_id']);
                      $rows = $results->fetch();
                      if(!$rows['lane']){
                        $lanes = 0;
                      } else {
                        $lanes = $rows['lane'];
                      }
                      echo $lanes;
                      $laneKM += $lanes;
                    ?>
                  </td>
                  <td>
                    <?php
                      $cost = $lanes*$row['treat_cost'];
                      $costs += $cost;
                      echo number_format($cost,2);
                    ?>
                  </td>
                  <td><?php echo number_format($row['treat_cost'],2);?></td>
                  <td></td>
                </tr>
              <?php }?>
            </tbody>
            <tfoot>
              <tr class="text-center">
                <th colspan="2">TOTAL</th>
                <th><?php echo $laneKM;?></th>
                <th><?php echo number_format($costs,2);?></th>
                <th colspan="2" bgcolor="#D3D3D3"></th>
              </tr>
            </tfoot>
          </table>
        </div>
      </div><br>
      <?php
      $count++;}
    } else {
      $treats = explode(",",$treat);
      if(($key = array_search(0,$treats)) !== false) {
        unset($treats[$key]);
      }
      foreach ($treats as $key => $values) {
        $years = implode(",",$year);
        $result = executeQuery("SELECT * FROM form
          LEFT JOIN bound ON bound_id=form_bound_id
          LEFT JOIN treatment ON treat_id=form_treat_id
          WHERE form_company_id=9 AND form_treat_id=$values AND form_year IN($years) AND form_toll_id=$toll");
        if($result->rowCount()>0){
      ?>
      <div class="row">
        <div class="col-12 text-center"><hr></div>
      </div>
      <div class="row">
        <div class="col-12 text-center"><h5><b><?php echo strtoupper(getTreatment($values)." Works - Summary");?><b></h5><hr></div>
      </div>
      <div class="row">
        <div class="col-12"><h5>SECTION : <b><?php echo getToll($toll);?></b></h5></div>
        <div class="col-12"><h5>YEAR : <b><?php echo $years;?></b></h5></div>
        <div class="col-12">
          <table class="table table-bordered">
            <thead>
              <tr class="text-center">
                <th rowspan="2" style="vertical-align:middle;">NO.</th>
                <th colspan="2">LOCATION (KM)</th>
                <th rowspan="2" style="vertical-align:middle;">LENGTH (m)</th>
                <th rowspan="2" style="vertical-align:middle;">BOUND</th>
                <th rowspan="2" style="vertical-align:middle;">PROGRAM YEAR</th>
                <th rowspan="2" style="vertical-align:middle;">LANE-KM</th>
                <th rowspan="2" style="vertical-align:middle;">COST (RM)</th>
                <th rowspan="2" style="vertical-align:middle;">REMARK</th>
              </tr>
              <tr class="text-center">
                <th>FROM</th>
                <th>TO</th>
              </tr>
            </thead>
            <tbody>
              <?php
                $counter = 1;
                $laneKM = 0;
                $total = 0;
                foreach ($year as $key => $value) {
                  $next = $value+1;
                  $result = executeQuery("SELECT * FROM form
                    LEFT JOIN bound ON bound_id=form_bound_id
                    LEFT JOIN treatment ON treat_id=form_treat_id
                    WHERE form_company_id=9 AND form_treat_id=$values AND form_year=$value AND form_toll_id=$toll");
                  while($row = $result->fetch()){
                    $laneKM += $row['form_laneKM'];
                    $total += $row['form_laneKM']*$row['treat_cost'];
              ?>
                <tr class="text-center">
                  <td><?php echo $counter++;?></td>
                  <td><?php echo number_format($row['form_km_from'],3);?></td>
                  <td><?php echo number_format($row['form_km_to'],3);?></td>
                  <td><?php echo $row['form_length'];?></td>
                  <td><?php echo $row['bound_code'];?></td>
                  <td><?php echo $value." - ".$next;?></td>
                  <td><?php echo $row['form_laneKM'];?></td>
                  <td><?php echo $row['treat_cost'].number_format($row['form_laneKM']*$row['treat_cost'],2);?></td>
                  <td></td>
                </tr>
              <?php }}?>
            </tbody>
            <tfoot>
              <tr class="text-center">
                <th colspan="6">TOTAL</th>
                <th><?php echo $laneKM;?></th>
                <th><?php echo number_format($total,2);?></th>
                <th bgcolor="#D3D3D3"></th>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>
    <?php }}
    }
    ?>
  </body>
</html>
<?php }?>
