<?php
if(isset($_GET['r'])){
include "security.php";
$report = $_GET['r'];
$toll= $_GET['t'];
$treat= $_GET['tr'];
$y = $_GET['y'];
if(!$y){
  $y = date("Y");
}
$year = explode(",",$y);
$size = sizeof($year);
$col = $size*3+3;
require 'tcpdf/tcpdf.php';
$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
$pdf->SetCreator(PDF_CREATOR);
$pdf->setPrintHeader(false);
$pdf->setPrintFooter(false);
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
if (@file_exists(dirname(__FILE__).'/lang/eng.php')) {
  require_once(dirname(__FILE__).'/lang/eng.php');
  $pdf->setLanguageArray($l);
}
$pdf->SetFont('helvetica', '', 8);
if($report == 1){
  $pdf->AddPage('L');
  $txt = '<h2 align="center"><b>PAVEMENT REHABILTATION WORKS - SUMMARY</b></h2>
    <h5>SECTION : <b>'.getToll($toll).'</b></h5>
      <table border="1" cellpadding="5">
        <thead>
          <tr>
            <th colspan="'.$col.'" align="center">'.getToll($toll).'</th>
          </tr>
          <tr>
            <th rowspan="2" valign="middle">DESCRIPTION</th>
            <th rowspan="2" valign="middle" align="center">OVERALL LANE-KM</th>';
            foreach ($year as $key => $value) {
              $next = $value+1;
              $txt .= '<th colspan="3" align="center">'.$value."-".$next.'</th>';
            }
            $txt .= '<th rowspan="2" valign="middle" align="center">PERCENTAGE WORK DONE %</th>
          </tr>
          <tr>';
            foreach($year as $key => $value){
              $txt .= '<th align="center">IKRAM</th>
              <th align="center">TTC</th>
              <th align="center">WORK DONE</th>';
            }
          $txt .= '</tr>
        </thead>
        <tbody>
          <tr>
            <td>MAIN LINE</td>
            <td align="center">'.$main = getTotalLane('main',$toll).'</td>';
            foreach($year as $key => $value) {
              $mainPlus = getLaneKM(9,'1,2,3',$value,$toll);
              $mainDone += $mainPlus;
              $txt .= '<td align="center">'.getLaneKM(7,'1,2,3',$value,$toll).'</td>';
              $txt .= '<td align="center">'.getLaneKM(8,'1,2,3',$value,$toll).'</td>';
              $txt .= '<td align="center">'.$mainPlus.'</td>';
            }
            $txt .= '<td align="center">'.number_format($mainDone/$main*100,2).'</td>
          </tr>
          <tr>
            <td>RAMP INTERCHANGE</td>
            <td align="center">'.$ramp = getTotalLane('ramp',$toll).'</td>';
            foreach($year as $key => $value) {
              $rampPlus = getLaneKM(9,4,$value,$toll);
              $rampDone += $rampPlus;
              $txt .= '<td align="center">'.getLaneKM(7,4,$value,$toll).'</td>';
              $txt .= '<td align="center">'.getLaneKM(8,4,$value,$toll).'</td>';
              $txt .= '<td align="center">'.$rampPlus.'</td>';
            }
            $txt .= '<td align="center">'.number_format($rampDone/$ramp*100,2).'</td>
          </tr>
          <tr>
            <td>LAYBY / REST & SERVICE AREA (RSA)</td>
            <td align="center">'.$rsa = getTotalLane('rsa',$toll).'</td>';
            foreach($year as $key => $value) {
              $rsaPlus = getLaneKM(9,5,$value,$toll);
              $rsaDone += $rsaPlus;
              $txt .= '<td align="center">'.getLaneKM(7,5,$value,$toll).'</td>';
              $txt .= '<td align="center">'.getLaneKM(8,5,$value,$toll).'</td>';
              $txt .= '<td align="center">'.$rsaPlus.'</td>';
            }
            $txt .= '<td align="center">'.number_format($rsaDone/$rsa*100,2).'</td>
          </tr>
          <tr>
            <td>TOTAL</td>
            <td align="center">'.$total = getTotalLane('main',$toll)+getTotalLane('ramp',$toll)+getTotalLane('rsa',$toll).'</td>';
            foreach($year as $key => $value) {
              $totalPlus = getLaneKM(9,'1,2,3,4,5',$value,$toll);
              $totalDone += $totalPlus;
              $txt .= '<td align="center">'.getLaneKM(7,'1,2,3,4,5',$value,$toll).'</td>';
              $txt .= '<td align="center">'.getLaneKM(8,'1,2,3,4,5',$value,$toll).'</td>';
              $txt .= '<td align="center">'.$totalPlus.'</td>';
            }
            $txt .= '<td align="center">'.number_format($totalDone/$total*100,2).'</td>
          </tr>
          <tr>
            <td>TOTAL COST (RM)</td>
            <td bgcolor="#D3D3D3"></td>';
            foreach($year as $key => $value) {
              $txt .= '<td align="center">'.number_format(totalCost($value,$toll,7),2).'</td>';
              $txt .= '<td align="center">'.number_format(totalCost($value,$toll,8),2).'</td>';
              $txt .= '<td align="center">'.number_format(totalCost($value,$toll),2).'</td>';
            }
            $txt .= '<td bgcolor="#D3D3D3"></td>
          </tr>
          <tr>
            <td>COST/LANE-KM (RM)</td>
            <td bgcolor="#D3D3D3"></td>';
            foreach($year as $key => $value) {
              $cost1 = totalCost($value,$toll,7)/getLaneKM(7,'1,2,3,4,5',$value,$toll);
              $cost2 = totalCost($value,$toll,8)/getLaneKM(8,'1,2,3,4,5',$value,$toll);
              $cost3 = totalCost($value,$toll)/getLaneKM(9,'1,2,3,4,5',$value,$toll);
              $txt .= '<td align="center">'.number_format($cost1,2).'</td>';
              $txt .= '<td align="center">'.number_format($cost2,2).'</td>';
              $txt .= '<td align="center">'.number_format($cost3,2).'</td>';
            }
            $txt .= '<td bgcolor="#D3D3D3"></td>
          </tr>
        </tbody>
        <tfoot>
          <tr>
            <th colspan="2" align="center">PERCENTAGE WORK DONE (%)</th>';
            $total = getTotalLane('main',$toll)+getTotalLane('ramp',$toll)+getTotalLane('rsa',$toll);
            foreach($year as $key => $value) {
              $txt .= '<th colspan="3" align="center">'.number_format(getLaneKM(9,'1,2,3,4,5',$value,$toll)/$total*100,2).'</th>';
            }
            $txt .= '<th bgcolor="#D3D3D3"></th>
          </tr>
        </tfoot>
      </table>';
  $pdf->writeHTML($txt, true, 0, true, 0);
  $pdf->lastPage();
  $pdf->IncludeJS("print();");
  $pdf->Output('PAVEMENT REHABILTATION WORKS - SUMMARY.pdf', 'I');
} else if($report == 2){
  $reports = count($year);
  foreach ($year as $key => $value) {
    $total = 0;
    $txt = '';
    $pdf->AddPage();
    $txt .= '<h2 align="center"><b>PAVEMENT REHABILTATION WORKS - TREATMENT</b></h2>
    <h5>SECTION : <b>'.getToll($toll).'</b></h5>
    <h5>YEAR : <b>'.$value.'</b></h5>
    <table border="1" cellpadding="5">
      <thead>
        <tr class="text-center">
          <th width="5%" align="center">&nbsp;</th>
          <th width="25%" align="center">METHOD OF TREATMENT</th>
          <th width="20%" align="center">LANE-KM</th>
          <th width="15%" align="center">COST (RM)</th>
          <th width="20%" align="center">COST/LANE-KM (RM)</th>
          <th width="15%" align="center">REMARK</th>
        </tr>
      </thead>
      <tbody>';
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
            $costs = getCost($row['treat_id'],$toll,$value);
            $results = executeQuery("SELECT SUM(form_laneKM) AS lane FROM form WHERE form_company_id=9 AND form_status_id=1	AND form_toll_id='$toll' AND form_year='$value' AND form_treat_id=".$row['treat_id']);
            $rows = $results->fetch();
            if(!$rows['lane']){
              $lanes = 0;
            } else {
              $lanes = $rows['lane'];
            }
            $lanes = number_format($lanes,3);
            $laneKM += $lanes;
            $cost = $lanes*$costs;
            $total += $cost;
          $txt .= '<tr class="text-center">
            <td width="5%" align="center">'.$counter++.'</td>
            <td width="25%">'.$row['treat_code'].'</td>
            <td width="20%" align="center">'.$lanes.'</td>
            <td width="15%" align="center">'.number_format($cost,2).'</td>
            <td width="20%" align="center">'.number_format($costs,2).'</td>
            <td width="15%" align="center"></td>
          </tr>';
        }
      $txt .= '</tbody>
      <tfoot>
        <tr class="text-center">
          <th colspan="2" align="center">TOTAL</th>
          <th align="center">'.$laneKM.'</th>
          <th align="center">'.number_format($total,2).'</th>
          <th colspan="2" bgcolor="#D3D3D3"></th>
        </tr>
      </tfoot>
    </table><br>';
    $pdf->writeHTML($txt, true, 0, true, 0);
  }
  $pdf->lastPage();
  $pdf->IncludeJS("print();");
  $pdf->Output('PAVEMENT REHABILTATION WORKS - TREATMENT.pdf', 'I');
} else {
  $treats = explode(",",$treat);
  if(($key = array_search(0,$treats)) !== false) {
    unset($treats[$key]);
  }
  foreach ($treats as $key => $values) {
    $treat = getTreatment($values);
    if($treat == "MICRO"){
      $title = "MICRO SURFACING WORKS";
    } else {
      $title = $treat." Treatment";
    }
    $txt = '';
    $pdf->AddPage();
    $txt .= '<h2 align="center"><b>'.strtoupper($title."  - Summary").'</b></h2>
    <h5>SECTION : <b>'.getToll($toll).'</b></h5>
    <h5>YEAR : <b>'.$y.'</b></h5>
    <table border="1" cellpadding="5">
      <thead>
        <tr class="text-center">
          <th width="5%" rowspan="2" valign="middle" align="center">NO.</th>
          <th width="20%" colspan="2" align="center">LOCATION (KM)</th>
          <th width="10%" rowspan="2" align="center" valign="middle">LENGTH (m)</th>
          <th width="10%" rowspan="2" align="center" valign="middle">BOUND</th>
          <th width="15%" rowspan="2" align="center" valign="middle">PROGRAM YEAR</th>
          <th width="10%" rowspan="2" align="center" valign="middle">LANE-KM</th>
          <th width="10%" rowspan="2" align="center" valign="middle">COST (RM)</th>
          <th width="20%" rowspan="2" align="center" valign="middle">REMARK</th>
        </tr>
        <tr>
          <th align="center">FROM</th>
          <th align="center">TO</th>
        </tr>
      </thead>
      <tbody>';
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
          $cost = getCost($row['form_treat_id'],$row['form_toll_id'],$value);
          $total += $row['form_laneKM']*$cost;
          $txt .= '<tr>
            <td width="5%" align="center">'.$counter++.'</td>
            <td width="10%" align="center">'.number_format($row['form_km_from'],3).'</td>
            <td width="10%" align="center">'.number_format($row['form_km_to'],3).'</td>
            <td width="10%" align="center">'.$row['form_length'].'</td>
            <td width="10%" align="center">'.$row['bound_code'].'</td>
            <td width="15%" align="center">'.$value." - ".$next.'</td>
            <td width="10%" align="center">'.number_format($row['form_laneKM'],3).'</td>
            <td width="10%" align="center">'.number_format($row['form_laneKM']*$cost,2).'</td>
            <td width="20%" align="center"></td>
          </tr>';
        }
      }
    $txt .= '</tbody>
    <tfoot>
      <tr>
        <th colspan="6" align="center">TOTAL</th>
        <th align="center">'.number_format($laneKM,3).'</th>
        <th align="center">'.number_format($total,2).'</th>
        <th bgcolor="#D3D3D3"></th>
      </tr>
    </tfoot>
    </table></br>';
    $pdf->writeHTML($txt, true, 0, true, 0);
  }
  $pdf->lastPage();
  $pdf->IncludeJS("print();");
  $pdf->Output('WORKS TREATMENT SUMMARY.pdf', 'I');
}
}
?>
