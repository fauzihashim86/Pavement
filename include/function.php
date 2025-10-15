<?php
if(session_id() == '') {
	session_start();
}
function executeQuery($query,$db=null) {
	$username = "root";
	$servername = "172.17.0.34";
	$password = "c!P@pK4u";
	// $servername = "localhost";
	// $password = "nopassword";
	$dbname = "pavement";
  if($db != null) {
    $dbname = $db;
  }
  try {
		$pdo = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8",$username,$password);
    $result = $pdo->query($query);
    $pdo = null;
    return $result;
  } catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
  }
}
function escapeString($string) {
	$username = "root";
	$servername = "172.17.0.34";
	$password = "c!P@pK4u";
	// $servername = "localhost";
	// $password = "nopassword";
	$dbname = "pavement";
  $pdo = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
	$string = $pdo->quote($string);
	$pdo = null;
  return $string;
}
function displayDate($date,$format=null) {
  if(!$date || $date == "0000-00-00 00:00:00") {
    return "";
  } else {
    if($format == null) {
      return date("d-m-y H:i:s",strtotime($date));
    } else {
      return date($format,strtotime($date));
    }
  }
}
function isEmpty($str) {
	if(!$str) {
		echo "N/A";
	} else {
		echo $str;
	}
}
function getExtension($name) {
  $ext = pathinfo($name, PATHINFO_EXTENSION);
  return $ext;
}
function overwrite($name) {
  $ext = getExtension($name);
  date_default_timezone_set("asia/kuala_lumpur");
  $datetime = date("dmYhis");
  return $datetime.".".$ext;
}
function getSub($id=null){
	if($id != "profile"){
		$result = executeQuery("SELECT menu_sub FROM menu WHERE menu_id='$id'");
		if($result->rowCount()>0){
			$row = $result->fetch();
			return $row['menu_sub'];
		}
	}
}
function employee_detail($id,$type=null) {
  $query = "SELECT *,(SELECT supervisor_name FROM eleave_v4.supervisor WHERE supervisor.supervisor_id=employee.supervisor_id) AS supervisorName,
          (SELECT supervisor_name FROM eleave_v4.supervisor WHERE supervisor.supervisor_id=employee.immediate_supid) AS immediateName,
			    (SELECT grp_name FROM eleave_v4.group_comp where id=employee_grpcompany)AS comp,
          (SELECT s.job_grade FROM eleave_v4.status s INNER JOIN eleave_v4.entitlement e ON s.entitle_id=e.id WHERE s.employee_id=employee.employee_id) AS grade FROM eleave_v4.user
          INNER JOIN eleave_v4.employee ON user.id=employee.user_id
					INNER JOIN eleave_v4.company ON employee.employee_company=company.id
					WHERE";
	if($type <> null) {
		if($type == "login"){
			$query .= " user.username='$id'";
		} else {
			$query .= " user.id=$id";
		}
	} else {
		$query .= " user.username='$id'";
	}
  $result = executeQuery($query);
  return $result->fetch();
}
function selectOption($task=null,$id=null){
	if($task == "toll"){
		$query = "SELECT toll_id AS id,toll_name AS txt FROM toll";
	} else if($task == "treat"){
		$query = "SELECT treat_id AS id,treat_code AS txt FROM treatment";
	} else if($task == "bound"){
		$query = "SELECT bound_id AS id,bound_desc AS txt FROM bound";
	} else if($task == "lane"){
		$query = "SELECT lane_id AS id,lane_desc AS txt FROM lane";
	} else if($task == "report"){
		$query = "SELECT report_id AS id,report_desc AS txt FROM report";
	} else if($task == "pic"){
		$query = "SELECT menu_id AS id,menu_desc AS txt FROM menu WHERE menu_sub=6";
	}
	$str = "<option value='0'>-- Select --</option>";
	if($task != null){
		if($task == "year"){
			for($year=2020;$year<=2027;$year++){
				if($id == $year){
					$str .= "<option value='".$year."' selected>".$year."</option>";
				} else {
					$str .= "<option value='".$year."'>".$year."</option>";
				}
			}
		} else {
			$result = executeQuery($query);
			while($row = $result->fetch()){
				if($task == "lane"){
					$array = explode(",",$id);
					if(in_array($row['id'],$array)){
						$str .= "<option value='".$row['id']."' selected>".$row['txt']."</option>";
					} else {
						$str .= "<option value='".$row['id']."'>".$row['txt']."</option>";
					}
				} else {
					if($row['id'] == $id){
						$str .= "<option value='".$row['id']."' selected>".$row['txt']."</option>";
					} else {
						$str .= "<option value='".$row['id']."'>".$row['txt']."</option>";
					}
				}
			}
		}
	}
	echo $str;
}
function hexToRGB($color,$year=null){
	$color = str_replace('#','',$color);
	$split = str_split($color,2);
	$r = hexdec($split[0]);
	$g = hexdec($split[1]);
	$b = hexdec($split[2]);
	return "rgb(".$r.",".$g.",".$b.",0.9)";
}
function treatForm($id=null){
	$toll = null;
	$treat = null;
	$year = null;
	$bound = null;
	$lane = null;
	$fromKM = null;
	$toKM = null;
	$length = null;
	$area = null;
	$laneKM = null;
	if($id != null){
		$result = executeQuery("SELECT * FROM form WHERE form_id=".$id);
		$row = $result->fetch();
		$toll = $row['form_toll_id'];
	  $treat = $row['form_treat_id'];
		$year = $row['form_year'];
	  $bound = $row['form_bound_id'];
		$lane = $row['form_lane_id'];
	  $fromKM = $row['form_km_from'];
		$toKM = $row['form_km_to'];
	  $length = $row['form_length'];
		$area = $row['form_area'];
	  $laneKM = $row['form_laneKM'];
	}
	?>
	<input type="hidden" id="form_id" value="<?php echo $id;?>">
	<div class="row">
		<div class="col-lg-7 col-md-12">
			<div class="row">
				<div class="col-lg-8 col-md-12">
					<div class="form-group">
						<label>Section<sup class="text-danger"><b>*</b></sup>:</label>
						<select id="form-toll" class="form-control" style="width: 100%;" onchange="checkExist('toll')">
							<?php selectOption("toll",$toll);?>
						</select>
					</div>
				</div>
				<div class="col-lg-4 col-md-12">
					<div class="form-group">
						<label>Treatment<sup class="text-danger"><b>*</b></sup>:</label>
						<select id="form-treatment" class="form-control" style="width: 100%;" onchange="checkExist()">
							<?php selectOption("treat",$treat);?>
						</select>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-lg-3 col-md-12">
					<div class="form-group">
						<label>Program Year<sup class="text-danger"><b>*</b></sup>:</label>
						<select id="form-year" class="form-control" style="width: 100%;" onchange="checkExist()">
							<?php selectOption("year",$year);?>
						</select>
					</div>
				</div>
				<div class="col-lg-3 col-md-12">
					<div class="form-group">
						<label>Bound<sup class="text-danger"><b>*</b></sup>:</label>
						<select id="form-bound" class="form-control" style="width: 100%;" onchange="checkExist()">
							<?php selectOption("bound",$bound);?>
						</select>
					</div>
				</div>
				<div class="col-lg-6 col-md-12">
					<div class="form-group">
						<label>Lane<sup class="text-danger"><b>*</b></sup>:</label>
							<select id="form-lane" class="select2" multiple="multiple" data-placeholder="-- Select --" style="width: 100%;" onchange="updForm('lane')">
							<?php selectOption("lane",$lane);?>
						</select>
					</div>
				</div>
			</div>
			<div class="row" id="km">
				<input type="hidden" id="min">
				<input type="hidden" id="max">
				<div class="col-lg-3 col-md-12">
					<div class="form-group">
						<label>KM (From)<sup class="text-danger"><b>*</b></sup>:</label>
						<input id="form-fromKM" class="form-control" type="number" placeholder="<?php echo number_format(0,3);?>" value="<?php echo number_format($fromKM,3);?>" onchange="updForm()">
					</div>
				</div>
				<div class="col-lg-3 col-md-12">
					<div class="form-group">
						<label>KM (To)<sup class="text-danger"><b>*</b></sup>:</label>
						<input id="form-toKM" class="form-control" type="number" placeholder="<?php echo number_format(0,3);?>" value="<?php echo number_format($toKM,3);?>" onchange="updForm()">
					</div>
				</div>
			</div>
		</div>
		<div class="col-lg-1 col-md-12">&nbsp;</div>
		<div class="col-lg-4 col-md-12">
			<div class="row">
				<div class="col-lg-4 col-md-6">
					<div class="form-group">
						<label>Length:</label>
						<input id="form-length" class="form-control" type="number" placeholder="Length" value="<?php echo $length;?>" readonly onkeyup="updForm()">
					</div>
				</div>
				<div class="col-lg-4 col-md-6">
					<div class="form-group">
						<label>Area:</label>
						<input id="form-area" class="form-control" type="number" placeholder="Area" value="<?php echo $area;?>" readonly>
					</div>
				</div>
				<div class="col-lg-4 col-md-6">
					<div class="form-group">
						<label>Lane.KM:</label>
						<input id="form-laneKM"  class="form-control" type="number" placeholder="Lane.KM" value="<?php echo $laneKM;?>" readonly>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="row">
		<div class="col-12">
			<sup class="text-danger"><b>*</b></sup> required field.
		</div>
	</div>
	<?php
}
function showLane($id){
	$counter = 0;
	$str = "";
	$result = executeQuery("SELECT lane_code FROM lane WHERE lane_id IN($id)");
	while($row = $result->fetch()){
		if($counter > 0){
			$str .= ",".$row['lane_code'];
		} else {
			$str .= $row['lane_code'];
		}
		$counter++;
	}
	return $str;
}
function treatList($id=null,$display=null){
	$count = 1;
	$user = $_SESSION["login"]["id"];
	$query = "SELECT * FROM form
						LEFT JOIN bound ON form_bound_id=bound_id
						LEFT JOIN treatment ON form_treat_id=treat_id
						WHERE form_company_id=$id AND form_status_id=3";
	if($display == true){
		$query = "SELECT * FROM form
							LEFT JOIN toll ON toll_id=form_toll_id
							LEFT JOIN bound ON form_bound_id=bound_id
							LEFT JOIN treatment ON form_treat_id=treat_id
							WHERE form_company_id=$id AND form_status_id=1";
	}
	$result = executeQuery($query);
	$counter = $result->rowCount();
	?>
	<input type="hidden" id="counter" value="<?php echo $counter;?>">
	<div class="row">
		<div class="col-12">
			<table class="table tableExport">
				<thead>
					<tr class="text-center">
						<th>&nbsp;</th>
						<?php if($display == true){?>
							<th>&nbsp;</th>
						<?php }?>
						<th colspan="2">KM</th>
						<th colspan="7">&nbsp;</th>
					</tr>
					<tr class="text-center">
						<th>#</th>
						<?php if($display == true){?>
							<th>Year</td>
							<th>Section</td>
						<?php }?>
						<th>From (KM)</th>
						<th>To (KM)</th>
						<th>Length (m)</th>
						<th>Bound</th>
						<th>Lane</th>
						<th>Treatment</th>
						<th>Area (m<sup>2</sup>)</th>
						<th>Lane.KM</th>
						<?php if($display <> true){?>
							<th width="10%">&nbsp;</td>
						<?php }?>
					</tr>
				</thead>
				<tbody>
					<?php while($row = $result->fetch()){?>
						<tr class="text-center">
							<td><?php echo $count++;?></td>
							<?php if($display == true){?>
								<td><?php echo $row['form_year'];?></td>
								<td class="text-left"><?php echo $row['toll_name'];?></td>
							<?php }?>
							<td><?php echo number_format($row['form_km_from'],3);?></td>
							<td><?php echo number_format($row['form_km_to'],3);?></td>
							<td><?php echo $row['form_length'];?></td>
							<td><?php echo $row['bound_code'];?></td>
							<td><?php echo showLane($row['form_lane_id']);?></td>
							<td><?php echo $row['treat_code'];?></td>
							<td><?php echo $row['form_area'];?></td>
							<td><?php echo $row['form_laneKM'];?></td>
							<?php if($display <> true){?>
								<td class="text-left">
		              <button type="button" class="btn btn-primary btn-sm mb-1" onclick="editForm(<?php echo $row['form_id'];?>)"><i class="far fa-edit"></i> Edit</button>
		              <button type="button" class="btn btn-danger btn-sm" onclick="deleteForm(<?php echo $row['form_id'];?>)"><i class="fa fa-trash"></i> Remove</button>
		            </td>
							<?php }?>
						</tr>
					<?php }?>
				</tbody>
				<tfoot>
					<tr class="text-center">
						<th>#</th>
						<?php if($display == true){?>
							<th>Year</td>
							<th>Section</td>
						<?php }?>
						<th>From (KM)</th>
						<th>To (KM)</th>
						<th>Length (m)</th>
						<th>Bound</th>
						<th>Lane</th>
						<th>Treatment</th>
						<th>Area (m<sup>2</sup>)</th>
						<th>Lane.KM</th>
						<?php if($display <> true){?>
							<th width="10%">&nbsp;</td>
						<?php }?>
					</tr>
				</tfoot>
			</table>
		</div>
	</div>
	<?php
}
function tableToll(){
	?>
	<div class="row">
		<div class="col-12 text-right">
			<button class="btn btn-primary btn-sm" onclick="showModal('lg','toll')"><i class="fas fa-plus"></i> New</button><hr>
		</div>
	</div>
	<div class="row">
		<div class="col-12">
			<table class="table tableExport" id="table-toll">
				<thead>
					<tr class="text-center">
						<th>#</th>
						<th>Name</th>
						<th>Code</th>
						<th>Start (KM)</th>
						<th>End (KM)</th>
						<th>Status</th>
						<th>&nbsp;</th>
					</tr>
				</thead>
				<tbody>
					<?php
						$count = 1;
						$result = executeQuery("SELECT * FROM toll ORDER BY toll_name");
						if($result->rowCount() > 0) {
							while($row = $result->fetch()){
					?>
						<tr class="text-center">
							<td><?php echo $count++;?></td>
							<td class="text-left"><?php echo $row['toll_name'];?></td>
							<td><?php echo $row['toll_code'];?></td>
							<td><?php echo number_format($row['toll_start'],3);?></td>
							<td><?php echo number_format($row['toll_end'],3);?></td>
							<td>
								<div class="icheck-primary d-inline">
									<input type="checkbox" id="toll_<?php echo $row['toll_id'];?>" onchange="updStatus(<?php echo $row['toll_id'];?>,'toll')" <?php if($row['toll_status_id'] == 1) { echo "checked";}?>>
									<label for="toll_<?php echo $row['toll_id'];?>"></label>
								</div>
							</td>
							<td><button class="btn btn-primary btn-sm" onclick="showModal('lg','toll',<?php echo $row['toll_id'];?>)"><i class="far fa-edit"></i> Edit</button></td>
						</tr>
					<?php }}?>
				</tbody>
				<tfoot>
					<tr class="text-center">
						<th>#</th>
						<th>Toll Name</th>
						<th>Toll Code</th>
						<th>Start (KM)</th>
						<th>End (KM)</th>
						<th>Status</th>
						<th>&nbsp;</th>
					</tr>
				</tfoot>
			</table>
		</div>
	</div>
	<?php
}
function tableLane(){
	?>
	<div class="row">
		<div class="col-12 text-right">
			<button class="btn btn-primary btn-sm" onclick="showModal('md','lane')"><i class="fas fa-plus"></i> New</button><hr>
		</div>
	</div>
	<div class="row">
		<div class="col-12">
			<table class="table tableExport" id="table-lane">
				<thead>
					<tr class="text-center">
						<th>#</th>
						<th>Lane</th>
						<th>Lane Code</th>
						<th>Status</th>
						<th>&nbsp;</th>
					</tr>
				</thead>
				<tbody>
					<?php
						$count = 1;
						$result = executeQuery("SELECT * FROM lane ORDER BY lane_desc");
						if($result->rowCount() > 0) {
							while($row = $result->fetch()){
					?>
						<tr class="text-center">
							<td><?php echo $count++;?></td>
							<td class="text-left"><?php echo $row['lane_desc'];?></td>
							<td><?php echo $row['lane_code'];?></td>
							<td>
								<div class="icheck-primary d-inline">
									<input type="checkbox" id="lane_<?php echo $row['lane_id'];?>" onchange="updStatus(<?php echo $row['lane_id'];?>,'lane')" <?php if($row['lane_status_id'] == 1) { echo "checked";}?>>
									<label for="lane_<?php echo $row['lane_id'];?>"></label>
								</div>
							</td>
							<td><button class="btn btn-primary btn-sm" onclick="showModal('md','lane',<?php echo $row['lane_id'];?>)"><i class="far fa-edit"></i> Edit</button></td>
						</tr>
					<?php }}?>
				</tbody>
				<tfoot>
					<tr class="text-center">
						<th>#</th>
						<th>Lane</th>
						<th>Lane Code</th>
						<th>Status</th>
						<th>&nbsp;</th>
					</tr>
				</tfoot>
			</table>
		</div>
	</div>
	<?php
}
function tableTreat(){
	?>
	<div class="row">
		<div class="col-12 text-right">
			<button class="btn btn-primary btn-sm" onclick="showModal('md','treatment')"><i class="fas fa-plus"></i> New</button><hr>
		</div>
	</div>
	<div class="row">
		<div class="col-12">
			<table class="table tableExport" id="table-treatment">
				<thead>
					<tr class="text-center">
						<th>#</th>
						<th>Description</th>
						<th>Code</th>
						<th>Cost/Lane-KM</th>
						<th>Colour</th>
						<th>Status</th>
						<th>&nbsp;</th>
					</tr>
				</thead>
				<tbody>
					<?php
						$count = 1;
						$result = executeQuery("SELECT * FROM treatment ORDER BY treat_code");
						if($result->rowCount() > 0) {
							while($row = $result->fetch()){
					?>
						<tr class="text-center">
							<td><?php echo $count++;?></td>
							<td class="text-left"><?php echo $row['treat_desc'];?></td>
							<td><?php echo $row['treat_code'];?></td>
							<td class="text-left"><?php getCost($row['treat_id']);?></td>
							<td><i class="fas fa-palette" style="color:<?php echo $row['treat_color'];?>"></i></td>
							<td>
								<div class="icheck-primary d-inline">
									<input type="checkbox" id="treatment_<?php echo $row['treat_id'];?>" onchange="updStatus(<?php echo $row['treat_id'];?>,'treatment')" <?php if($row['treat_status_id'] == 1) { echo "checked";}?>>
									<label for="treatment_<?php echo $row['treat_id'];?>"></label>
								</div>
							</td>
							<td class="text-left">
								<button class="btn btn-primary btn-sm" onclick="showModal('lg','treatment',<?php echo $row['treat_id'];?>)"><i class="far fa-edit"></i> Edit</button>
								<button class="btn btn-danger btn-sm mt-2" onclick="deleteTreat(<?php echo $row['treat_id'];?>)"><i class="fa fa-trash"></i> Remove</button>
							</td>
						</tr>
					<?php }}?>
				</tbody>
				<tfoot>
					<tr class="text-center">
						<th>#</th>
						<th>Description</th>
						<th>Code</th>
						<th>Cost/Lane-KM</th>
						<th>Colour</th>
						<th>Status</th>
						<th>&nbsp;</th>
					</tr>
				</tfoot>
			</table>
		</div>
	</div>
	<?php
}
function tableUser(){
	?>
	<table class="table tableExport table-striped">
		<thead>
			<tr class="text-center">
				<th>#</th>
				<th>Name</th>
				<th>Data Entry</th>
				<th>Administrator</th>
				<th width="10%">&nbsp;</th>
			</tr>
		</thead>
		<tbody>
			<?php
				$count = 1;
				$query = "SELECT access_id,user_id,employee_name,access_level FROM access
									LEFT JOIN eleave_v4.employee_info ON access_user_id=user_id";
				$result = executeQuery($query);
				while($row = $result->fetch()){

			?>
				<tr class="text-center">
					<td><?php echo $count++;?></td>
					<td class="text-left"><?php echo $row['employee_name'];?></td>
					<?php if($row['access_level'] == 0){?>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
					<?php } else {?>
						<td>
							<div class="icheck-primary d-inline">
								<input type="checkbox" id="entry_<?php echo $row['user_id'];?>" onchange="setAdmin(<?php echo $row['user_id'];?>)" <?php if($row['access_level'] == 2 || $row['access_level'] == 3){ echo "checked";}?>>
								<label for="entry_<?php echo $row['user_id'];?>"></label>
							</div>
						</td>
						<td>
							<div class="icheck-primary d-inline">
								<input type="checkbox" id="admin_<?php echo $row['user_id'];?>" onchange="setAdmin(<?php echo $row['user_id'];?>)" <?php if($row['access_level'] == 1 || $row['access_level'] == 2){ echo "checked";}?>>
								<label for="admin_<?php echo $row['user_id'];?>"></label>
							</div>
						</td>
						<td><button class="btn btn-danger btn-sm" onclick="removeAccess(<?php echo $row['user_id'];?>)"><i class="far fa-trash-alt"></i> Remove</button></td>
					<?php }?>
				</tr>
			<?php }?>
		</tbody>
		<tfoot>
			<tr class="text-center">
				<tr class="text-center">
					<th>#</th>
					<th>Name</th>
					<th>Administrator</th>
					<th width="10%">&nbsp;</th>
				</tr>
			</tr>
		</tfoot>
	</table>
	<?php
}
function tableCost($id=null){
	?>
	<table class="table table-bordered table-striped">
		<thead>
			<tr class="text-center">
				<th>Section</th>
				<th>Year</th>
				<th>Cost/Lane-KM (RM)</th>
				<th>&nbsp;</th>
			</tr>
		</thead>
		<tbody>
			<?php
			$result = executeQuery("SELECT cost_id,cost_year,cost_value,toll_name FROM cost LEFT JOIN toll ON toll_id=cost_toll_id WHERE cost_treat_id=$id ORDER BY cost_year");
			while($row = $result->fetch()){
			?>
			<tr class="text-center">
				<td class="text-left"><?php echo $row['toll_name'];?></td>
				<td><?php echo $row['cost_year'];?></td>
				<td><?php echo number_format($row['cost_value'],2);?></td>
				<td><button class="btn btn-primary btn-sm" onclick="showModal('md','cost',<?php echo $row['cost_id'];?>)"><i class="fa fa-edit"></i> Edit</button></td>
			</tr>
			<?php }?>
		</tbody>
	</table>
	<?php
}
function getToll($id){
	$result = executeQuery("SELECT toll_name FROM toll WHERE toll_id=".$id);
	$row = $result->fetch();
	return $row['toll_name'];
}
function getTreatment($id){
	$result = executeQuery("SELECT treat_code FROM treatment WHERE treat_id=".$id);
	$row = $result->fetch();
	return $row['treat_code'];
}
function verified($id){
	$result = executeQuery("SELECT form_id FROM form WHERE form_company_id=$id AND form_status_id=1");
	return $result->rowCount();
}
function showStrip($x=null,$by=null,$toll=null,$bound=null,$lane=null,$year=null,$count=null){
	$result = executeQuery("SELECT lane_id FROM lane WHERE lane_code='$lane'");
	$row = $result->fetch();
	$lane = $row['lane_id'];
	$y = $x+0.2;
	$str = "";
	$query = "SELECT treat_color,treat_code,form_km_from,form_km_to FROM form
				LEFT JOIN treatment ON treat_id=form_treat_id
				LEFT JOIN bound ON bound_id=form_bound_id
				WHERE form_year='$year' AND bound_code='$bound' AND form_lane_id LIKE '%$lane%'
				AND form_company_id=$by AND form_toll_id=$toll
				AND ((form_km_from>=$x AND form_km_to<=$y) OR (form_km_from<=$x AND form_km_to>=$y))";
	$result = executeQuery($query);
	if($result->rowCount() > 0){
		// $str .= $query;
		$row = $result->fetch();
		$title = "Treatment: ".$row['treat_code']."\nFrom: ".number_format($row['form_km_from'],3)."\nTo: ".number_format($row['form_km_to'],3);
		$str = "bgcolor='".$row['treat_color']."' data-toggle=\"offcanvas\" role=\"button\" data-tooltip=\"tooltip\" title=\"".$title."\" class='bg_".$count."'";
	}
	return $str;
}
function getLaneKM($by=null,$lane=null,$year=null,$toll){
	// return "SELECT TOTAL(form_laneKM) AS total FROM form WHERE form_status_id=1 AND form_company_id=$by AND form_lane_id IN($lane) AND form_year=".$year;
	$result = executeQuery("SELECT SUM(form_laneKM) AS total FROM form WHERE form_status_id=1 AND form_company_id=$by AND form_toll_id=$toll AND form_lane_id IN($lane) AND form_year=".$year);
	$row = $result->fetch();
	if(!$row['total']){
		return 0;
	} else {
		return number_format($row['total'],3);
	}
}
function getTotalLane($type=null,$toll=null){
	$result = executeQuery("SELECT toll_".$type." AS total FROM toll WHERE toll_id=".$toll);
	$row = $result->fetch();
	return $row['total'];
}
function administrator($user){
	$result = executeQuery("SELECT dept_desc FROM eleave_v4.employee_info WHERE user_id=$user");
	$row = $result->fetch();
	if($row['dept_desc'] == "OPERATION DIVISION"){
		return "ATM";
	} else {
		return "IT";
	}
}
function getCost($treat=null,$toll=null,$year=null){
	if($toll == null){
		// echo "SELECT toll_id,toll_code FROM toll WHERE toll_status_id=1";
		$result = executeQuery("SELECT toll_id,toll_code FROM toll WHERE toll_status_id=1");
		while($row = $result->fetch()){
			echo $row['toll_code'].": RM".number_format(getCost($treat,$row['toll_id'],date("Y")),2)."<br>";
		}
	} else {
		if($treat != null){
			// $result = executeQuery("SELECT cost_value FROM cost WHERE cost_toll_id=$toll AND cost_treat_id=$treat AND cost_treat_year=$year");
			// if($result->rowCount() == 0){
			// 	return 0;
			// } else {
			// 	$row = $result->fetch();
			// 	return $row['cost_value'];
			// }
			return costValue($toll,$treat,$year);
		} else {
			return 0;
		}
	}
}
function costValue($toll=null,$treat=null,$year=null){
	$years = 2020;
	while($years<=$year){
		$result = executeQuery("SELECT cost_value FROM cost WHERE cost_toll_id=$toll AND cost_treat_id=$treat AND cost_year=$year");
		if($result->rowCount() == 0){
			if($year == 2020){
				return 0;
				break;
			} else {
				costValue($toll,$treat,$year-1);
			}
		} else {
			$row = $result->fetch();
			return $row['cost_value'];
			break;
		}
		$year--;
	}
}
function totalCost($year=null,$toll=null,$company=9){
	$result = executeQuery("SELECT form_treat_id,form_laneKM FROM form WHERE form_year='$year' AND form_toll_id=$toll AND form_company_id=$company AND form_status_id=1");
	$total = 0;
	while($row = $result->fetch()){
		$treat = $row['form_treat_id'];
		$results = executeQuery("SELECT cost_value FROM cost WHERE cost_treat_id='$treat' AND cost_toll_id=$toll");
		$rows = $results->fetch();
		$total += $rows['cost_value']*$row['form_laneKM'];
	}
	return $total;
}
function get_numerics($str) {
	return preg_replace("/[^0-9]/","",$str);
}
// if(isset($_GET['toll'])){
// 	$toll = $_GET['toll'];
// 	$result = executeQuery("SELECT toll_lane FROM toll WHERE toll_id=$toll");
// 	$row = $result->fetch();
// 	$lane = explode(",",$row['toll_lane']);
// 	if(count($lane) == 2){
// 		echo 1;
// 	} else {
// 		echo 0;
// 	}
// }
if(isset($_POST['func'])){
  $function = $_POST['func'];
  if($function == "lock"){
    $_SESSION['lock'] = true;
  } else if($function == "modal"){
		$task = $_POST['task'];
    $id = $_POST['id'];
		if($task == "form"){
			$id = $_POST['form'];
			$user = $_SESSION["login"]["id"];
			$count = 0;
			$results = executeQuery("SELECT DISTINCT form_toll_id,form_year
								FROM form
								WHERE form_company_id=$id AND form_update_by=$user AND form_status_id=3");
			while($rows = $results->fetch()){
				$toll = $rows['form_toll_id'];
				$year = $rows['form_year'];
				if($count > 0){
					echo "<hr>";
				}
			?>
			<div class="row">
				<table>
					<tr>
						<td>Treatment By</td>
						<td> : </td>
						<td><b>
							<?php
								if($id == 7){
									echo "IKRAM";
								} else if($id == 8){
									echo "TERRATECT";
								} else {
									echo "AS-BUILD";
								}
							?>
						</b></td>
					</tr>
					<tr>
						<td>Highway</td>
						<td> : </td>
						<td><b><?php echo getToll($toll);?></b></td>
					</tr>
					<tr>
						<td>Year</td>
						<td> : </td>
						<td><b><?php echo $year;?></b></td>
					</tr>
				</table>
			</div><div class="row">&nbsp;</div>
			<div class="row">
				<table class="table table-striped">
					<thead>
						<tr class="text-center">
							<th colspan="2">KM</th>
							<th>Length (m)</th>
							<th>Bound</th>
							<th>Lane</th>
							<th>Treatment Method</th>
							<th>Area (m<sup>2</sup>)</th>
							<th>Lane KM</th>
						</tr>
					</thead>
					<tbody>
						<?php
						$total = 0;
						$result = executeQuery("SELECT DISTINCT(treat_code) AS treat FROM form
											LEFT JOIN treatment ON form_treat_id=treat_id
											WHERE form_toll_id=$toll AND form_year='$year' AND form_company_id=$id AND form_update_by=$user AND form_status_id=3");
						$treatment = array();
						while($row = $result->fetch()){
							array_push($treatment,$row['treat']);
							$treat[$row['treat']] = 0;
						}
						$result = executeQuery("SELECT * FROM form
											LEFT JOIN bound ON form_bound_id=bound_id
											LEFT JOIN treatment ON form_treat_id=treat_id
											WHERE form_toll_id=$toll AND form_year='$year' AND form_company_id=$id AND form_update_by=$user AND form_status_id=3");
						while($row = $result->fetch()){
							$total += $row['form_laneKM'];
							$treat[$row['treat_code']] = $treat[$row['treat_code']]+$row['form_laneKM'];
						?>
							<tr class="text-center">
								<td><?php echo number_format($row['form_km_from'],3);?></td>
								<td><?php echo number_format($row['form_km_to'],3);?></td>
								<td><?php echo $row['form_length'];?></td>
								<td><?php echo $row['bound_code'];?></td>
								<td><?php echo showLane($row['form_lane_id']);?></td>
								<td><?php echo $row['treat_code'];?></td>
								<td width="100"><?php echo $row['form_area'];?></td>
								<td width="100"><?php echo $row['form_laneKM'];?></td>
							</tr>
						<?php }?>
					</tbody>
					<tfoot>
						<tr class="text-center">
							<th colspan="7" class="text-right">Total Lane-KM:</th>
							<th><?php echo $total;?></th>
						</tr>
					</tfoot>
				</table>
			</div>
			<div class="row text-right">
				<div class="col-9">&nbsp;</div>
				<div class="col-3">
					<table class="table table-bordered" width="200">
						<?php foreach ($treatment as $key => $value) {?>
							<tr class="text-center">
								<td><?php echo $value;?></td>
								<td><?php echo $treat[$value];?></td>
							</tr>
						<?php }?>
					</table>
				</div>
			</div>
		<?php
			$count++;}
    } else if($task == "toll"){
			if($id == "null"){
        $name = "";
        $code = "";
        $start = "";
				$end = "";
				$main = "";
        $ramp = "";
				$rsa = "";
				$lane = array();
      } else {
        $result = executeQuery("SELECT * FROM toll WHERE toll_id=".$id);
        $row = $result->fetch();
				$name = $row['toll_name'];
        $code = $row['toll_code'];
        $start = $row['toll_start'];
				$end = $row['toll_end'];
				$main = $row['toll_main'];
        $ramp = $row['toll_ramp'];
				$rsa = $row['toll_rsa'];
				$lane = explode(",",$row['toll_lane']);
      }
			?>
			<div class="row">
				<input type="hidden" id="id" value="<?php echo $id;?>">
				<input type="hidden" id="task" value="<?php echo $task;?>">
				<div class="col-12">
					<div class="form-group">
			      <label for="exampleInputEmail1">Name <span class="text-danger">*</span></label>
						<div class="input-group">
	            <div class="input-group-prepend">
	              <span class="input-group-text"><i class="fas fa-keyboard"></i></span>
	            </div>
	            <input type="text" id="toll_name" class="form-control" placeholder="Name" value="<?php echo $name;?>">
	          </div>
			    </div>
				</div>
			</div>
			<div class="row">
				<div class="col-4">
					<div class="form-group">
			      <label for="exampleInputEmail1">Code <span class="text-danger">*</span></label>
						<div class="input-group">
	            <div class="input-group-prepend">
	              <span class="input-group-text"><i class="fas fa-keyboard"></i></span>
	            </div>
	            <input type="text" id="toll_code" class="form-control" placeholder="Code" value="<?php echo $code;?>">
	          </div>
			    </div>
				</div>
				<div class="col-4">
					<div class="form-group">
			      <label for="exampleInputEmail1">Start (KM) <span class="text-danger">*</span></label>
						<div class="input-group">
	            <div class="input-group-prepend">
	              <span class="input-group-text"><i class="fas fa-ruler-vertical"></i></span>
	            </div>
	            <input type="number" id="toll_start" class="form-control" placeholder="Start (KM)" value="<?php echo number_format($start,3);?>">
	          </div>
			    </div>
				</div>
				<div class="col-4">
					<div class="form-group">
			      <label for="exampleInputEmail1">End (KM) <span class="text-danger">*</span></label>
						<div class="input-group">
	            <div class="input-group-prepend">
	              <span class="input-group-text"><i class="fas fa-ruler-vertical"></i></span>
	            </div>
	            <input type="number" id="toll_end" class="form-control" placeholder="End (KM)" value="<?php echo number_format($end,3);?>">
	          </div>
			    </div>
				</div>
				<div class="col-6">
					<div class="form-group">
						<label for="exampleInputEmail1">Main Lane <span class="text-danger">*</span></label>
						<div class="form-check">
							<input class="form-check-input" value="1" <?php if(in_array(1,$lane)) { echo "checked";}?> type="checkbox" name="lane">
							<label class="form-check-label">Slow Lane</label>
						</div>
						<div class="form-check">
							<input class="form-check-input" value="2" <?php if(in_array(2,$lane)) { echo "checked";}?> type="checkbox" name="lane">
							<label class="form-check-label">Middle Lane</label>
						</div>
						<div class="form-check">
							<input class="form-check-input" value="3" <?php if(in_array(3,$lane)) { echo "checked";}?> type="checkbox" name="lane">
							<label class="form-check-label">Fast Lane</label>
						</div>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-12"><hr></div>
				<div class="col-12 text-center">
	         <label>Total Lane-KM</label>
				</div>
				<div class="col-4">
					<div class="form-group">
			      <label for="exampleInputEmail1">Main Line <span class="text-danger">*</span></label>
						<div class="input-group">
	            <div class="input-group-prepend">
	              <span class="input-group-text"><i class="fas fa-ruler-vertical"></i></span>
	            </div>
	            <input type="number" id="toll_main" class="form-control" placeholder="Total Lane-KM" value="<?php echo number_format($main,3);?>">
	          </div>
			    </div>
				</div>
				<div class="col-4">
					<div class="form-group">
			      <label for="exampleInputEmail1">RAMP INTERCHANGE <span class="text-danger">*</span></label>
						<div class="input-group">
	            <div class="input-group-prepend">
	              <span class="input-group-text"><i class="fas fa-ruler-vertical"></i></span>
	            </div>
	            <input type="number" id="toll_ramp" class="form-control" placeholder="Total Lane-KM" value="<?php echo number_format($ramp,3);?>">
	          </div>
			    </div>
				</div>
				<div class="col-4">
					<div class="form-group">
			      <label for="exampleInputEmail1">LAYBY / REST & SERVICE AREA <span class="text-danger">*</span></label>
						<div class="input-group">
	            <div class="input-group-prepend">
	              <span class="input-group-text"><i class="fas fa-ruler-vertical"></i></span>
	            </div>
	            <input type="number" id="toll_rsa" class="form-control" placeholder="Total Lane-KM" value="<?php echo number_format($rsa,3);?>">
	          </div>
			    </div>
				</div>
			</div>
			<div class="row">
				<div class="col-12">
					<span class="text-danger">*</span> require field.
				</div>
			</div>
			<?php
    } else if($task == "lane"){
      if($id == "null"){
        $desc = "";
        $code = "";
      } else {
        $result = executeQuery("SELECT * FROM lane WHERE lane_id=".$id);
        $row = $result->fetch();
        $desc = $row['lane_desc'];
        $code = $row['lane_code'];
      }
    ?>
    <div class="row">
			<input type="hidden" id="id" value="<?php echo $id;?>">
			<input type="hidden" id="task" value="<?php echo $task;?>">
			<div class="col-8">
				<div class="form-group">
		      <label for="exampleInputEmail1">Description <span class="text-danger">*</span></label>
					<div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text"><i class="fas fa-keyboard"></i></span>
            </div>
            <input type="text" id="lane_desc" class="form-control" placeholder="Code" value="<?php echo $desc;?>">
          </div>
		    </div>
			</div>
			<div class="col-4">
				<div class="form-group">
		      <label for="exampleInputEmail1">Code <span class="text-danger">*</span></label>
					<div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text"><i class="fas fa-keyboard"></i></span>
            </div>
            <input type="text" id="lane_code" class="form-control" placeholder="Code" value="<?php echo $code;?>">
          </div>
		    </div>
			</div>
		</div>
		<div class="row">
			<div class="col-12">
				<span class="text-danger">*</span> require field.
			</div>
		</div>
    <?php
		} else if($task == "treatment"){
      if($id == "null"){
        $desc = "";
        $code = "";
        $color = "#000";
				$cost = "";
      } else {
        $result = executeQuery("SELECT * FROM treatment WHERE treat_id=".$id);
        $row = $result->fetch();
        $desc = $row['treat_desc'];
        $code = $row['treat_code'];
        $color = $row['treat_color'];
				$cost = $row['treat_cost'];
      }
    ?>
    <div class="row">
			<input type="hidden" id="id" value="<?php echo $id;?>">
			<input type="hidden" id="task" value="<?php echo $task;?>">
			<div class="col-12">
				<div class="form-group">
		      <label for="exampleInputEmail1">Description <span class="text-danger">*</span></label>
					<div class="input-group">
            <textarea rows="3" id="treat_desc" class="form-control" placeholder="Description"><?php echo $desc;?></textarea>
          </div>
		    </div>
			</div>
		</div>
    <div class="row">
			<div class="col-6">
				<div class="form-group">
		      <label for="exampleInputEmail1">Code <span class="text-danger">*</span></label>
					<div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text"><i class="fas fa-keyboard"></i></span>
            </div>
            <input type="text" id="treat_code" class="form-control" placeholder="Code" value="<?php echo $code;?>">
          </div>
		    </div>
			</div>
      <div class="col-6">
				<div class="form-group">
		      <label for="exampleInputEmail1">Colour <span class="text-danger">*</span></label>
					<div class="input-group my-colorpicker2">
            <div class="input-group-prepend">
              <span class="input-group-text"><i class="fas fa-square" style="color:<?php echo $color;?>;"></i></span>
            </div>
            <input type="text" id="treat_color" class="form-control" placeholder="Colour" value="<?php echo $color;?>">
          </div>
		    </div>
			</div>
		</div>
		<div class="row">
			<div class="col-12 text-right"><button class="btn btn-primary btn-sm" onclick="showModal('md','New Cost',<?php echo $id;?>)"><i class="fa fa-plus"></i> Add New</button><br><br></div>
		</div>
		<div class="row" id="cost">
			<?php tableCost($id);?>
		</div>
		<div class="row">
			<div class="col-12">
				<span class="text-danger">*</span> require field.
			</div>
		</div>
    <?php
		} else if($task == "cost"){
			$id =  $_POST['id'];
			$result = executeQuery("SELECT * FROM cost LEFT JOIN toll ON toll_id=cost_toll_id WHERE cost_id=".$id);
			$row = $result->fetch();
		?>
			<input type="hidden" id="ids" value="<?php echo $id;?>">
			<input type="hidden" id="tasks" value="<?php echo $task;?>">
			<div class="row">
	      <div class="col-12">
					<div class="form-group">
			      <label for="exampleInputEmail1">Section <span class="text-danger">*</span></label>
						<select id="cost_toll" class="form-control">
							<?php selectOption("toll",$row['cost_toll_id']);?>
						</select>
			    </div>
				</div>
			</div>
			<div class="row">
				<div class="col-6">
					<div class="form-group">
						<label for="exampleInputEmail1">Year <span class="text-danger">*</span></label>
						<select id="cost_year" class="form-control">
							<?php
								$future_year = date('Y', strtotime('+5 years'));
								for($start_year=2020;$start_year<=$future_year;$start_year++){
									if($start_year == $row['cost_year']){
										echo "<option value=".$start_year." selected>".$start_year."</option>";
									} else {
										echo "<option value=".$start_year.">".$start_year."</option>";
									}
								}
							?>
						</select>
					</div>
				</div>
				<div class="col-6">
					<div class="form-group">
						<label for="exampleInputEmail1">Cost/Lane-KM (RM) <span class="text-danger">*</span></label>
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text"><i class="fas fa-dollar-sign"></i></span>
							</div>
							<input type="number" id="cost_value" class="form-control" placeholder="Cost/Lane-KM (RM)" value="<?php echo number_format($row['cost_value'],2);?>">
						</div>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-12">
					<span class="text-danger">*</span> require field.
				</div>
			</div>
			<?php
		} else if($task == "New Cost"){
			$id =  $_POST['id'];
			?>
			<input type="hidden" id="ids" value="<?php echo $id;?>">
			<input type="hidden" id="tasks" value="<?php echo $task;?>">
			<div class="row">
	      <div class="col-12">
					<div class="form-group">
			      <label for="exampleInputEmail1">Section <span class="text-danger">*</span></label>
						<select id="cost_toll" class="form-control">
							<?php selectOption("toll");?>
						</select>
			    </div>
				</div>
			</div>
			<div class="row">
				<div class="col-6">
					<div class="form-group">
						<label for="exampleInputEmail1">Year <span class="text-danger">*</span></label>
						<select id="cost_year" class="form-control">
							<?php
								$future_year = date('Y', strtotime('+5 years'));
								for($start_year=2020;$start_year<=$future_year;$start_year++){
									echo "<option value=".$start_year.">".$start_year."</option>";
								}
							?>
						</select>
					</div>
				</div>
				<div class="col-6">
					<div class="form-group">
						<label for="exampleInputEmail1">Cost/Lane-KM (RM) <span class="text-danger">*</span></label>
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text"><i class="fas fa-dollar-sign"></i></span>
							</div>
							<input type="number" id="cost_value" class="form-control" placeholder="Cost/Lane-KM (RM)">
						</div>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-12">
					<span class="text-danger">*</span> require field.
				</div>
			</div>
			<?php
		}
  } else if($function == "submit"){
    $task = $_POST['task'];
    if($task == "search"){
      $from = $_POST['from'];
      $to = $_POST['to'];
      $toll = $_POST['toll'];
      $treat = $_POST['treat'];
      include "frame.php";
      ?>
      <div class="col-12">
        <iframe src="form.php?from=<?php echo $from;?>&to=<?php echo $to;?>&toll=<?php echo $toll;?>&treat=<?php echo $treat;?>" width="100%" height="800" style="border: none;" allowFullScreen></iframe>
      </div>
      <?php
    }
  } else if($function == "addForm"){
		$user = $_SESSION["login"]["id"];
		$id = $_POST['id'];
		$form = $_POST['form'];
		$toll = $_POST['toll'];
	  $treat = $_POST['treat'];
		$year = $_POST['year'];
	  $bound = $_POST['bound'];
		$lane = escapeString($_POST['lane']);
	  $fromKM = escapeString($_POST['fromKM']);
		$toKM = escapeString($_POST['toKM']);
	  $length = $_POST['length'];
		$area = $_POST['area'];
	  $laneKM = $_POST['laneKM'];
		if($form == ""){
			$query = "INSERT INTO form(form_company_id,form_toll_id,form_treat_id,form_year,form_bound_id,form_lane_id,
								form_km_from,form_km_to,form_length,form_area,form_laneKM,form_update_by,form_update_date)VALUES($id,$toll,$treat,
								$year,$bound,$lane,$fromKM,$toKM,$length,$area,$laneKM,$user,now())";
		} else {
			$query = "UPDATE form SET form_toll_id=$toll,form_treat_id=$treat,form_year=$year,form_bound_id=$bound,form_lane_id=$lane,form_km_from=$fromKM,
								form_km_to=$toKM,form_length=$length,form_area=$area,form_laneKM=$laneKM,form_update_by=$user,form_update_date=now()
								WHERE form_id=$form";
		}
		executeQuery($query);
		treatList($id);
	} else if($function == "editForm"){
		$id = $_POST['id'];
		treatForm($id);
	} else if($function == "deleteForm"){
		$id = $_POST['id'];
		executeQuery("DELETE FROM form WHERE form_id=".$id);
	} else if($function == "deleteTreat"){
		$id = $_POST['id'];
		executeQuery("DELETE FROM treatment WHERE treat_id=".$id);
		tableTreat();
	} else if($function == "saved"){
		$task = $_POST['task'];
		$id = $_POST['id'];
		if($task == "toll"){
			$name = escapeString($_POST['name']);
			$code = escapeString($_POST['code']);
			$start = escapeString($_POST['start']);
			$end = escapeString($_POST['end']);
			$main = escapeString($_POST['main']);
			$ramp = escapeString($_POST['ramp']);
			$rsa = escapeString($_POST['rsa']);
			$lane = $_POST['lane'];
			if($id == "null"){
				executeQuery("INSERT INTO toll(toll_name,toll_code,toll_start,toll_end,toll_main,toll_ramp,toll_rsa,toll_lane)VALUES($name,$code,$start,$end,$main,$ramp,$rsa,'$lane')");
			} else {
				executeQuery("UPDATE toll SET toll_name=$name,toll_code=$code,toll_start=$start,toll_end=$end,toll_main=$main,toll_ramp=$ramp,toll_rsa=$rsa,toll_lane='$lane' WHERE toll_id=".$id);
			}
			tableToll();
		} else if($task == "lane"){
			$desc = escapeString($_POST['desc']);
			$code = escapeString($_POST['code']);
			if($id == "null"){
				executeQuery("INSERT INTO lane(lane_desc,lane_code)VALUES($desc,$code)");
			} else {
				executeQuery("UPDATE lane SET lane_desc=$desc,lane_code=$code WHERE lane_id=".$id);
			}
			tableLane();
		} else if($task == "treatment"){
			if(isset($_POST['ids'])){
				$ids = $_POST['ids'];
				$tasks = $_POST['tasks'];
				$cost_toll = $_POST['cost_toll'];
				$cost_year = $_POST['cost_year'];
				$cost_value = $_POST['cost_value'];
				if($tasks == "cost"){
					executeQuery("UPDATE cost SET cost_toll_id=$cost_toll,cost_year=$cost_year,cost_value='$cost_value' WHERE cost_id=$ids");
					$result = executeQuery("SELECT cost_treat_id FROM cost WHERE cost_id=$ids");
					$row = $result->fetch();
					$ids = $row['cost_treat_id'];
				} else {
					executeQuery("INSERT INTO cost(cost_toll_id,cost_year,cost_value,cost_treat_id)VALUES($cost_toll,$cost_year,'$cost_value',$ids)");
				}
				tableCost($ids);
			} else {
				$desc = escapeString($_POST['desc']);
				$code = escapeString($_POST['code']);
				$color = escapeString($_POST['color']);
				if($id == "null"){
					executeQuery("INSERT INTO treatment(treat_desc,treat_code,treat_color)VALUES($desc,$code,$color)");
				} else {
					executeQuery("UPDATE treatment SET treat_desc=$desc,treat_code=$code,treat_color=$color WHERE treat_id=".$id);
				}
				tableTreat();
			}
		}
	} else if($function == "verify"){
		$id = $_POST['id'];
		$user = $_SESSION["login"]["id"];
		executeQuery("UPDATE form SET form_status_id=1 WHERE form_update_by=$user AND form_company_id=$id");
	} else if($function == "report"){
		$id = $_POST['id'];
		$from = $_POST['from'];
		$to = $_POST['to'];
		if($id == 10){
			$title = "<i class=\"far fa-map\"></i> Stripmap";
			$pic = $_POST['pic'];
		} else {
			$title = "<i class=\"fas fa-equals\"></i> Summary";
			$report = $_POST['report'];

		}
		$toll = $_POST['toll'];
		$treat = $_POST['treat'];
		if(!$_POST['year']){
			$year = array(date("Y"));
		} else {
			$year = explode(",",$_POST['year']);
		}
		if(($key = array_search(0,$year)) !== false) {
		  unset($year[$key]);
		}
		$col = sizeof($year);
		if($toll != 2){
			$cols = $col*3;
		} else {
			$cols = $col*2;
		}
		?>
		<div class="row">
			<div class="col-12">&nbsp;</div>
		</div>
		<div class="row">
			<div class="col-12">
				<div class="card card-primary card-outline">
  				<div class="card-header">
    				<h3 class="card-title"><?php echo $title;?></h3>
				    <div class="card-tools">
				      <button type="button" class="btn btn-sm btn-primary" data-card-widget="collapse">
				        <i class="fas fa-minus"></i>
				      </button>
				    </div>
				  </div>
  			<div class="card-body" id="report" style="overflow-y: auto;overflow-xs: hidden;">
					<?php if($id == 10){?>
						<table width="100%" border=0 cellspacing=0 cellpadding=5>
				     <tr>
				       <td><p>TERRATECT CONSULTANTS (M) SDN BHD<br>PAVEMENT REHABILITATION WORKS<br><?php echo getToll($toll);?> - Stripmap</p></td>
				       <td width="15%"><img height=60 src="src/images/terra.png"></td>
				     </tr>
				     <tr>
				       <td>
				         <table width="100%" cellspacing=0 cellpadding=0 align=center>
				           <tr>
				             <td colspan="<?php echo $cols;?>" style="text-align: center;border-left:solid black 1.0pt;border-bottom:solid black 1.0pt;border-top:solid black 1.0pt;height:5pt">WB</td>
				             <td style="text-align: center;border-left:solid black 1.0pt;border-top:solid black 1.0pt;height:5pt;" valign="middle">KM</td>
				             <td colspan="<?php echo $cols;?>" style="text-align: center;border-left:solid black 1.0pt;border-right:solid black 1.0pt;border-bottom:solid black 1.0pt;border-top:solid black 1.0pt;height:5pt">EB</td>
				           </tr>
				           <tr>
				             <td style="text-align: center;border-left:solid black 1.0pt;border-bottom:solid black 1.0pt;height:5pt" colspan="<?php echo $col;?>">Slow Lane</td>
										 <?php if($toll != 2){?>
					             <td style="text-align: center;border-left:solid black 1.0pt;border-bottom:solid black 1.0pt;height:5pt" colspan="<?php echo $col;?>">Middle Lane</td>
										 <?php }?>
										 <td style="text-align: center;border-left:solid black 1.0pt;border-bottom:solid black 1.0pt;height:5pt" colspan="<?php echo $col;?>">Fast Lane</td>
				             <td style="text-align: center;border-left:solid black 1.0pt;border-bottom:solid black 1.0pt;height:5pt">&nbsp;</td>
				             <td style="text-align: center;border-left:solid black 1.0pt;border-bottom:solid black 1.0pt;height:5pt" colspan="<?php echo $col;?>">Slow Lane</td>
										 <?php if($toll != 2){?>
										 	<td style="text-align: center;border-left:solid black 1.0pt;border-bottom:solid black 1.0pt;height:5pt" colspan="<?php echo $col;?>">Middle Lane</td>
										 <?php }?>
										 <td style="text-align: center;border-left:solid black 1.0pt;border-right:solid black 1.0pt;border-bottom:solid black 1.0pt;height:5pt" colspan="<?php echo $col;?>">Fast Lane</td>
				           </tr>
				           <?php for($x=$from;$x<=$to;$x+=0.2){?>
				             <tr>
											 <?php $count=1;foreach ($year as $key => $value) {?>
					               <td style="text-align: center;border-left:solid black 1.0pt;<?php if($x === $to){?>border-bottom:solid black 1.0pt;height:5pt;<?php }?>" <?php showStrip($x,$pic,$toll,"WB","SL",$value,$count++);?>>&nbsp;</td>
											 <?php } $count=1;if($toll != 2){ foreach ($year as $key => $value) {?>
				               	<td style="text-align: center;border-left:solid black 1.0pt;<?php if($x == $to){?>border-bottom:solid black 1.0pt;height:5pt;<?php }?>height:5pt;" <?php echo showStrip($x,$pic,$toll,"WB","ML",$value,$count++);?>>&nbsp;</td>
											<?php } $count=1;}foreach ($year as $key => $value) {?>
												 <td style="text-align: center;border-left:solid black 1.0pt;<?php if($x == $to){?>border-bottom:solid black 1.0pt;height:5pt;<?php }?>height:5pt;" <?php echo showStrip($x,$pic,$toll,"WB","FL",$value,$count++);?>>&nbsp;</td>
											 <?php }?>
											 <td style="text-align: center;border-left:solid black 1.0pt;border-bottom:solid black 1.0pt;height:5pt;"><?php echo number_format($x,2);?></td>
											 <?php $count=1;foreach ($year as $key => $value) {?>
											 	<td style="text-align: center;border-left:solid black 1.0pt;<?php if($x == $to){?>border-bottom:solid black 1.0pt;height:5pt;<?php }?>height:5pt;" <?php echo showStrip($x,$pic,$toll,"EB","SL",$value,$count++);?>>&nbsp;</td>
											 <?php } $count=1;if($toll != 2){ foreach ($year as $key => $value) {?>
												 <td style="text-align: center;border-left:solid black 1.0pt;<?php if($x == $to){?>border-bottom:solid black 1.0pt;height:5pt;<?php }?>height:5pt;" <?php echo showStrip($x,$pic,$toll,"EB","ML",$value,$count++);?>>&nbsp;</td>
											 <?php } $count=1;}foreach ($year as $key => $value) {?>
												 <td style="text-align: center;border-left:solid black 1.0pt;border-right:solid black 1.0pt;<?php if($x == $to){?>border-bottom:solid black 1.0pt;height:5pt;<?php }?>height:5pt;" <?php echo showStrip($x,$pic,$toll,"EB","FL",$value,$count++);?>>&nbsp;</td>
											 <?php }?>
										 </tr>
				           <?php }?>
				         </table><br>
				       </td>
				       <td valign="top">
				         <table width="100%" cellspacing=0 cellpadding=0 align=right>
				           <tr>
				             <td colspan="2" style="text-align:center;border-top:solid black 1.0pt;border-bottom:solid black 1.0pt;border-left:solid black 1.0pt;border-right:solid black 1.0pt;">LEGEND (Year)</td>
				           </tr>
				           <?php
									 $count = 1;
				           foreach ($year as $key => $value) {
				           	$next = $value+1;
				           ?>
				             <tr>
				               <td colspan="2" style="border-right:solid black 1.0pt;height:4pt"></td>
				             </tr>
				             <tr>
				               <td style="text-align:center;border-top:solid black 1.0pt;border-bottom:solid black 1.0pt;border-left:solid black 1.0pt;" width="15%" class="bg_<?php echo $count++;?>">&nbsp;</td>
				               <td style="text-align:center;border-top:solid black 1.0pt;border-bottom:solid black 1.0pt;border-left:solid black 1.0pt;border-right:solid black 1.0pt;"><?php echo $value."/".$next;?></td>
				             </tr>
				           <?php }?>
				           <tr>
				             <td colspan="2">&nbsp;</td>
				           </tr>
				           <tr>
				             <td colspan="2" style="text-align:center;border-top:solid black 1.0pt;border-bottom:solid black 1.0pt;border-left:solid black 1.0pt;border-right:solid black 1.0pt;">LEGEND (Treatment)</td>
				           </tr>
				           <?php
									 if(!$treat){
										 $query = "SELECT * FROM treatment";
									 } else {
										 $query = "SELECT * FROM treatment WHERE treat_id IN($treat)";
									 }
				           $result = executeQuery($query);
				           while($row = $result->fetch()){
				           ?>
				             <tr>
				               <td colspan="2" style="border-right:solid black 1.0pt;height:4pt"></td>
				             </tr>
				             <tr>
				               <td style="text-align:center;border-top:solid black 1.0pt;border-bottom:solid black 1.0pt;border-left:solid black 1.0pt;background-color:<?php echo $row['treat_color'];?>" width="15%">&nbsp;</td>
				               <td style="text-align:center;border-top:solid black 1.0pt;border-bottom:solid black 1.0pt;border-left:solid black 1.0pt;border-right:solid black 1.0pt;"><?php echo $row['treat_code'];?></td>
				             </tr>
				           <?php }?>
				         </table>
				       </td>
				     </tr>
				    </table>
					<?php
						} else {
							if($report == 1){
								$size = sizeof($year);
								$col = $size*3+3;
								$mainDone = 0;
								$rampDone = 0;
								$rsaDone = 0;
								$totalDone = 0;
								$ikram = 0;
								$ttc = 0;
								$done = 0;
								?>
								<div class="row">
									<div class="col-12 text-center"><h5><b><?php echo strtoupper("Pavement Rehabiltation Works - Summary");?></b></h5></div>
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
														<td><?php echo getLaneKM(7,'1,2,3',$value,$toll);?></td>
														<td><?php echo getLaneKM(8,'1,2,3',$value,$toll);?></td>
														<td><?php echo $mainPlus = getLaneKM(9,'1,2,3',$value,$toll);$mainDone += $mainPlus;?></td>
													<?php }?>
													<td><?php echo number_format($mainDone/$main*100,2);?></td>
												</tr>
												<tr class="text-center">
													<td class="text-left">RAMP INTERCHANGE</td>
													<td><?php echo $ramp = getTotalLane('ramp',$toll);?></td>
													<?php foreach($year as $key => $value) {?>
														<td><?php echo getLaneKM(7,4,$value,$toll);?></td>
														<td><?php echo getLaneKM(8,4,$value,$toll);?></td>
														<td><?php echo $rampPlus = getLaneKM(9,4,$value,$toll);$rampDone += $rampPlus;?></td>
													<?php }?>
													<td><?php echo number_format($rampDone/$ramp*100,2);?></td>
												</tr>
												<tr class="text-center">
													<td class="text-left">LAYBY / REST & SERVICE AREA (RSA)</td>
													<td><?php echo $rsa = getTotalLane('rsa',$toll);?></td>
													<?php foreach($year as $key => $value) {?>
														<td><?php echo getLaneKM(7,5,$value,$toll);?></td>
														<td><?php echo getLaneKM(8,5,$value,$toll);?></td>
														<td><?php echo $rsaPlus = getLaneKM(9,5,$value,$toll);$rsaDone += $rsaPlus;?></td>
													<?php }?>
													<td><?php echo number_format($rsaDone/$rsa*100,2);?></td>
												</tr>
												<tr class="text-center">
													<td class="text-left">TOTAL</td>
													<td><?php echo $total = getTotalLane('main',$toll)+getTotalLane('ramp',$toll)+getTotalLane('rsa',$toll);?></td>
													<?php foreach($year as $key => $value) {?>
														<td><?php echo getLaneKM(7,'1,2,3,4,5',$value,$toll);?></td>
														<td><?php echo getLaneKM(8,'1,2,3,4,5',$value,$toll);?></td>
														<td><?php echo $totalPlus = getLaneKM(9,'1,2,3,4,5',$value,$toll);$totalDone += $totalPlus;?></td>
													<?php }?>
													<td><?php echo number_format($totalDone/$total*100,2);?></td>
												</tr>
												<tr class="text-center">
													<td class="text-left">TOTAL COST (RM)</td>
													<td bgcolor="#D3D3D3"></td>
													<?php foreach($year as $key => $value) {?>
														<td><?php echo number_format(totalCost($value,$toll,7),2);//number_format(getLaneKM(7,'1,2,3,4,5',$value)*$ikram,2);?></td>
														<td><?php echo number_format(totalCost($value,$toll,8),2);//number_format(getLaneKM(8,'1,2,3,4,5',$value)*$ttc,2);?></td>
														<td><?php echo number_format(totalCost($value,$toll),2);?></td>
													<?php }?>
													<td bgcolor="#D3D3D3"></td>
												</tr>
												<tr class="text-center">
													<td class="text-left">COST/LANE-KM (RM)</td>
													<td bgcolor="#D3D3D3"></td>
													<?php foreach($year as $key => $value) {?>
														<td><?php echo number_format($ikram,2);?></td>
														<td><?php echo number_format($ttc,2);?></td>
														<td>
															<?php
															$cal1 = totalCost($value,$toll);
															$cal2 = getLaneKM(9,'1,2,3,4,5',$value,$toll);
															echo number_format($cal1/$cal2,2);
															?>
														</td>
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
														<th colspan="3"><?php echo number_format(getLaneKM(9,'1,2,3,4,5',$value,$toll)/$total*100,2);?></th>
													<?php }?>
													<th bgcolor="#D3D3D3"></th>
												</tr>
											</tfoot>
										</table>
									</div>
								</div>
								<?php
							} else if($report == 2){
								$count = 0;
								$reports = count($year);
								foreach ($year as $key => $value) {
									$total = 0;
									if($count>0){
								?>
									<div class="row">
										<div class="col-12 text-center"><hr></div>
									</div>
								<?php }?>
								<div class="row">
									<div class="col-12 text-center"><h5><b><?php echo strtoupper("Pavement Rehabiltation Works - Treatment");?></b></h5></div>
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
													if(!$_POST['treat']){
														$query = "SELECT treat_id,treat_code,treat_cost FROM treatment";
													} else {
														$query = "SELECT treat_id,treat_code,treat_cost FROM treatment WHERE treat_id IN($treat)";
													}
													$result = executeQuery($query);
													while ($row = $result->fetch()) {
														$costs = getCost($row['treat_id'],$toll,$value);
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
																echo $lanes = number_format($lanes,3);
																$laneKM += $lanes;
															?>
														</td>
														<td>
															<?php
																$cost = $lanes*$costs;//number_format(,2);
																echo number_format($cost,2);
																$total+=$cost;
															?>
														</td>
														<td><?php echo $costs;?></td>
														<td></td>
													</tr>
												<?php }?>
											</tbody>
											<tfoot>
												<tr class="text-center">
													<th colspan="2">TOTAL</th>
													<th><?php echo $laneKM;?></th>
													<th><?php echo number_format($total,2);?></th>
													<th colspan="2" bgcolor="#D3D3D3"></th>
												</tr>
											</tfoot>
										</table>
									</div>
								</div>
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
										$treat = getTreatment($values);
								    if($treat == "MICRO"){
								      $title = "MICRO SURFACING WORKS";
								    } else {
								      $title = $treat." Treatment";
								    }
								?>
								<div class="row">
									<div class="col-12 text-center"><hr></div>
								</div>
								<div class="row">
									<div class="col-12 text-center"><h5><b><?php echo strtoupper($title." - Summary");?></b></h5><hr></div>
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
															$total += $row['form_laneKM']*getCost($row['form_treat_id'],$row['form_toll_id'],$value);
												?>
													<tr class="text-center">
														<td><?php echo $counter++;?></td>
														<td><?php echo number_format($row['form_km_from'],3);?></td>
														<td><?php echo number_format($row['form_km_to'],3);?></td>
														<td><?php echo $row['form_length'];?></td>
														<td><?php echo $row['bound_code'];?></td>
														<td><?php echo $value." - ".$next;?></td>
														<td><?php echo number_format($row['form_laneKM'],3);?></td>
														<td><?php echo number_format($row['form_laneKM']*getCost($row['form_treat_id'],$row['form_toll_id'],$value),2);?></td>
														<td></td>
													</tr>
												<?php }}?>
											</tbody>
											<tfoot>
												<tr class="text-center">
													<th colspan="6">TOTAL</th>
													<th><?php echo number_format($laneKM,3);?></th>
													<th><?php echo number_format($total,2);?></th>
													<th bgcolor="#D3D3D3"></th>
												</tr>
											</tfoot>
										</table>
									</div>
								</div>
							<?php }}}}?>
				</div>
			  <div class="card-footer">
					<div class="row">
			      <div class="col-12 text-right">
							<?php if($id == 10){?>
								<button class="btn btn-primary btn-sm" onclick="showModal('lg','stripmap')"><i class="fas fa-print"></i> Print</button>
							<?php } else {?>
								<button class="btn btn-primary btn-sm" onclick="printReport()"><i class="fas fa-print"></i> Print</button>
							<?php }?>
			      </div>
			    </div>
			    <div class="row">
			      <div class="col-md-12">
			        <p class="text-sm"><small>Bound [
			          <?php
			            $result = executeQuery("SELECT bound_desc,bound_code FROM bound WHERE bound_status_id=1");
			            $counter = 1;
			            $count = $result->rowCount();
			            while($row = $result->fetch()){
			              if($count == $counter){
			                echo "<b>".$row['bound_code']."</b> : ".$row['bound_desc']." ";
			              } else {
			                echo "<b>".$row['bound_code']."</b> : ".$row['bound_desc']." | ";
			              }
			              $counter++;
			            }
			          ?>
			        ]</small></p>
			        <p class="text-sm"><small>Lane [
			          <?php
			            $result = executeQuery("SELECT lane_desc,lane_code FROM lane WHERE lane_status_id=1");
			            $counter = 1;
			            $count = $result->rowCount();
			            while($row = $result->fetch()){
			              if($count == $counter){
			                echo "<b>".$row['lane_code']."</b> : ".$row['lane_desc']." ";
			              } else {
			                echo "<b>".$row['lane_code']."</b> : ".$row['lane_desc']." | ";
			              }
			              $counter++;
			            }
			          ?>
			        ]</small></p>
			      </div>
			    </div>
			  </div>
			</div>
		</div>
	</div>
		<?php
	} else if($function == "exist"){
		$page = $_POST['page'];
		$toll = $_POST['toll'];
		$year = $_POST['year'];
		$treat = $_POST['treat'];
		$bound = $_POST['bound'];
		$lane = explode(",",$_POST['lane']);
		foreach ($lane as $key => $value) {
			$result = executeQuery("SELECT form_id,form_km_to,form_km_from,form_length,form_laneKM FROM form WHERE form_company_id=$page AND form_toll_id=$toll AND form_year=$year AND form_treat_id=$treat AND form_bound_id=$bound AND form_lane_id LIKE '%$value%'");
			if($result->rowCount()>0){
				break;
			}
		}
	} else if($function == "user"){
		$id = $_POST['id'];
		$result = executeQuery("SELECT access_id FROM access WHERE access_user_id=".$id);
		if($result->rowCount() == 0){
			executeQuery("INSERT INTO access(access_user_id)VALUES($id)");
		}
		tableUser();
	} else if($function == "remove"){
		$id = $_POST['id'];
		executeQuery("DELETE FROM access WHERE access_user_id=$id");
		tableUser();
	} else if($function == "admin"){
		$id = $_POST['id'];
		$status = $_POST['status'];
		executeQuery("UPDATE access SET access_admin=$status WHERE access_user_id=$id");
	} else if($function == "km"){
		$toll = $_POST['toll'];
		$result = executeQuery("SELECT toll_start,toll_end FROM toll WHERE toll_id=$toll");
		$row = $result->fetch();
		$min = $row['toll_start'];
		$max = $row['toll_end'];
		?>
		<input type="hidden" id="min" value="<?php echo $min;?>">
		<input type="hidden" id="max" value="<?php echo $max;?>">
		<div class="row">
			<div class="col-lg-6 col-md-6">
		    <div class="form-group">
		      <label>KM (From):</label>
		      <input id="form-fromKM" class="form-control" type="number" min="<?php echo $min;?>" max="<?php echo $max;?>" value="<?php echo $min;?>">
		    </div>
		  </div>
		  <div class="col-lg-6 col-md-6">
		    <div class="form-group">
		      <label>KM (To):</label>
		      <input id="form-toKM" class="form-control" type="number" min="<?php echo $min;?>" max="<?php echo $max;?>" value="<?php echo $max;?>">
		    </div>
		  </div>
		</div>
		<?php
	} else if($function == "minmax"){
		$toll = $_POST['toll'];
		$result = executeQuery("SELECT toll_start,toll_end FROM toll WHERE toll_id=$toll");
		$row = $result->fetch();
		$min = $row['toll_start'];
		$max = $row['toll_end'];
		?>
		<input type="hidden" id="min" value="<?php echo $min;?>">
		<input type="hidden" id="max" value="<?php echo $max;?>">
		<div class="col-lg-3 col-md-12">
			<div class="form-group">
				<label>KM (From)<sup class="text-danger"><b>*</b></sup>:</label>
				<input id="form-fromKM" class="form-control" type="number" placeholder="<?php echo number_format(0,3);?>" min="<?php echo $min;?>" max="<?php echo $max;?>" value="<?php echo $min;?>" onchange="updForm()">
			</div>
		</div>
		<div class="col-lg-3 col-md-12">
			<div class="form-group">
				<label>KM (To)<sup class="text-danger"><b>*</b></sup>:</label>
				<input id="form-toKM" class="form-control" type="number" placeholder="<?php echo number_format(0,3);?>" min="<?php echo $min;?>" max="<?php echo $max;?>" value="<?php echo $max;?>" onchange="updForm()">
			</div>
		</div>
		<?php
	} else if($function == "pdf"){
		$pic = $_POST['pic'];
		$toll = $_POST['toll'];
		$treat = $_POST['treat'];
		$from = $_POST['from'];
		$to = $_POST['to'];

		if(!$_POST['year']){
		  $year = array(date("Y"));
		} else {
		  $year = $_POST['year'];
		}
		$path_localhost="http://localhost/pavement/";
		$_REAL_SCRIPT_DIR = realpath(dirname($_SERVER['SCRIPT_FILENAME']));
		$wkhtmltopdf = "C:\Program Files\wkhtmltopdf\bin\wkhtmltopdf.exe";
		$datetime_code = date("YmdHis");
		$url = "../pdf/".$datetime_code.".pdf";
		$getFile = "pdf\\$datetime_code.pdf";
		if(!file_exists($getFile)) {
			$myFile = "..\\pdf\\$datetime_code.bat";
			$fh = fopen($myFile, 'w') or die("can't open file");
			$stringData = "@echo off \n \"$wkhtmltopdf\" -B 10 -L 15 -R 15 -T 10 --page-size A4 --orientation \"Landscape\" \"$path_localhost/form.php?pic=$pic&toll=$toll&treat=$treat&year=$year&from=$from&to=$to\" \"$_REAL_SCRIPT_DIR\\..\\pdf\\$datetime_code.pdf\" \n exit";
		  fwrite($fh, $stringData);
		  fclose($fh);
		  exec("start ..\\pdf\\$datetime_code.bat");
		  $getFile = "pdf\\$datetime_code.pdf";
		}
		?><embed src="<?php echo $getFile; ?>" width="100%" height="1000px" /><?php
	} else if($function == "stripmap"){
		if(!$_POST['pic']) {
			$pic = 9;
		} else {
			$pic = $_POST['pic'];
		}
		$toll = $_POST['toll'];
		$treat = $_POST['treat'];
		$years = explode(",",$_POST['years']);
		$from = $_POST['from'];
		$to = $_POST['to'];
		$result = executeQuery("SELECT toll_lane FROM toll WHERE toll_id=".$toll);
		$row = $result->fetch();
		$lane = explode(",",$row['toll_lane']);
		$count = count($lane);
		if($count == 2) {
			$label = array("Slow Lane (EB)","Fast Lane (EB)","Slow Lane (WB)","Fast Lane (WB)");
		} else {
			$label = array("Slow Lane (EB)","Middle Lane (EB)","Fast Lane (EB)","Slow Lane (WB)","Middle Lane (WB)","Fast Lane (WB)");
		}

		$data = array();
		$txt = array(null);
		$query = "SELECT form_year,bound_code,form_lane_id,form_km_from,form_km_to,
		form_length,form_area,form_laneKM,treat_code,treat_color FROM form
		LEFT JOIN treatment ON treat_id=form_treat_id
		LEFT JOIN bound ON bound_id=form_bound_id
		WHERE form_status_id=1 AND form_company_id=$pic AND form_toll_id=$toll AND bound_code='EB' AND form_lane_id LIKE '%1%'";
		if(!$_POST['years']){
			$query .= "";
		} else {
		  $year = $_POST['years'];
			$query .= " AND form_year IN($year)";
		}
		$result = executeQuery($query);
		while($row = $result->fetch()){
			$str = array();
			$lab = array();
			array_push($lab,$row['treat_code']);
			array_push($lab,"Year: ".$row['form_year']);
			array_push($lab,"Length: ".$row['form_length']);
			array_push($lab,"LaneKM: ".$row['form_laneKM']);
			array_push($lab,$row['form_km_from']." - ".$row['form_km_to']);
			array_push($str,array($row['form_km_from'],$row['form_km_to']));
			array_push($data,array('label'=>$lab,'data'=>$str,'year'=>$row['form_year'],'backgroundColor'=>hexToRGB($row["treat_color"],$row['form_year']),'borderColor'=>hexToRGB($row["treat_color"]),'borderWidth'=>2));
		}
		if($toll <> 2){
			$query = "SELECT form_year,bound_code,form_lane_id,form_km_from,form_km_to,
			form_length,form_area,form_laneKM,treat_code,treat_color FROM form
			LEFT JOIN treatment ON treat_id=form_treat_id
			LEFT JOIN bound ON bound_id=form_bound_id
			WHERE form_status_id=1 AND form_company_id=$pic AND form_toll_id=$toll AND bound_code='EB' AND form_lane_id LIKE '%2%'";
			if(!$_POST['years']){
				$query .= "";
			} else {
			  $year = $_POST['years'];
				$query .= " AND form_year IN($year)";
			}
			$result = executeQuery($query);
			while($row = $result->fetch()){
				$str = array();
				$lab = array();
				array_push($lab,$row['treat_code']);
				array_push($lab,"Year: ".$row['form_year']);
				array_push($lab,"Length: ".$row['form_length']);
				array_push($lab,"LaneKM: ".$row['form_laneKM']);
				array_push($lab,$row['form_km_from']." - ".$row['form_km_to']);
				array_push($str,$txt,array($row['form_km_from'],$row['form_km_to']));
				array_push($data,array('label'=>$lab,'data'=>$str,'year'=>$row['form_year'],'backgroundColor'=>hexToRGB($row["treat_color"],$row['form_year']),'borderColor'=>hexToRGB($row["treat_color"]),'borderWidth'=>2));
			}
		}
		$query = "SELECT form_year,bound_code,form_lane_id,form_km_from,form_km_to,
		form_length,form_area,form_laneKM,treat_code,treat_color FROM form
		LEFT JOIN treatment ON treat_id=form_treat_id
		LEFT JOIN bound ON bound_id=form_bound_id
		WHERE form_status_id=1 AND form_company_id=$pic AND form_toll_id=$toll AND bound_code='EB' AND form_lane_id LIKE '%3%'";
		if(!$_POST['years']){
			$query .= "";
		} else {
			$year = $_POST['years'];
			$query .= " AND form_year IN($year)";
		}
		$result = executeQuery($query);
		while($row = $result->fetch()){
			$str = array();
			$lab = array();
			array_push($lab,$row['treat_code']);
			array_push($lab,"Year: ".$row['form_year']);
			array_push($lab,"Length: ".$row['form_length']);
			array_push($lab,"LaneKM: ".$row['form_laneKM']);
			array_push($lab,$row['form_km_from']." - ".$row['form_km_to']);
			if($toll <> 2){
				array_push($str,$txt,$txt,array($row['form_km_from'],$row['form_km_to']));
			} else {
				array_push($str,$txt,array($row['form_km_from'],$row['form_km_to']));
			}
			array_push($data,array('label'=>$lab,'data'=>$str,'year'=>$row['form_year'],'backgroundColor'=>hexToRGB($row["treat_color"],$row['form_year']),'borderColor'=>hexToRGB($row["treat_color"]),'borderWidth'=>2));
		}
		$query = "SELECT form_year,bound_code,form_lane_id,form_km_from,form_km_to,
		form_length,form_area,form_laneKM,treat_code,treat_color FROM form
		LEFT JOIN treatment ON treat_id=form_treat_id
		LEFT JOIN bound ON bound_id=form_bound_id
		WHERE form_status_id=1 AND form_company_id=$pic AND form_toll_id=$toll AND bound_code='WB' AND form_lane_id LIKE '%1%'";
		if(!$_POST['years']){
			$query .= "";
		} else {
			$year = $_POST['years'];
			$query .= " AND form_year IN($year)";
		}
		$result = executeQuery($query);
		while($row = $result->fetch()){
			$str = array();
			$lab = array();
			array_push($lab,$row['treat_code']);
			array_push($lab,"Year: ".$row['form_year']);
			array_push($lab,"Length: ".$row['form_length']);
			array_push($lab,"LaneKM: ".$row['form_laneKM']);
			array_push($lab,$row['form_km_from']." - ".$row['form_km_to']);
			if($toll <> 2){
				array_push($str,$txt,$txt,$txt,array($row['form_km_from'],$row['form_km_to']));
			} else {
				array_push($str,$txt,$txt,array($row['form_km_from'],$row['form_km_to']));
			}
			array_push($data,array('label'=>$lab,'data'=>$str,'year'=>$row['form_year'],'backgroundColor'=>hexToRGB($row["treat_color"],$row['form_year']),'borderColor'=>hexToRGB($row["treat_color"]),'borderWidth'=>2));
		}
		if($toll <> 2){
			$query = "SELECT form_year,bound_code,form_lane_id,form_km_from,form_km_to,
			form_length,form_area,form_laneKM,treat_code,treat_color FROM form
			LEFT JOIN treatment ON treat_id=form_treat_id
			LEFT JOIN bound ON bound_id=form_bound_id
			WHERE form_status_id=1 AND form_company_id=$pic AND form_toll_id=$toll AND bound_code='WB' AND form_lane_id LIKE '%2%'";
			if(!$_POST['years']){
				$query .= "";
			} else {
				$year = $_POST['years'];
				$query .= " AND form_year IN($year)";
			}
			$result = executeQuery($query);
			while($row = $result->fetch()){
				$str = array();
				$lab = array();
				array_push($lab,$row['treat_code']);
				array_push($lab,"Year: ".$row['form_year']);
				array_push($lab,"Length: ".$row['form_length']);
				array_push($lab,"LaneKM: ".$row['form_laneKM']);
				array_push($lab,$row['form_km_from']." - ".$row['form_km_to']);
				array_push($str,$txt,$txt,$txt,$txt,array($row['form_km_from'],$row['form_km_to']));
				array_push($data,array('label'=>$lab,'data'=>$str,'year'=>$row['form_year'],'backgroundColor'=>hexToRGB($row["treat_color"],$row['form_year']),'borderColor'=>hexToRGB($row["treat_color"]),'borderWidth'=>2));
			}
		}
		$query = "SELECT form_year,bound_code,form_lane_id,form_km_from,form_km_to,
		form_length,form_area,form_laneKM,treat_code,treat_color FROM form
		LEFT JOIN treatment ON treat_id=form_treat_id
		LEFT JOIN bound ON bound_id=form_bound_id
		WHERE form_status_id=1 AND form_company_id=$pic AND form_toll_id=$toll AND bound_code='WB' AND form_lane_id LIKE '%3%'";
		if(!$_POST['years']){
			$query .= "";
		} else {
			$year = $_POST['years'];
			$query .= " AND form_year IN($year)";
		}
		$result = executeQuery($query);
		while($row = $result->fetch()){
			$str = array();
			$lab = array();
			array_push($lab,$row['treat_code']);
			array_push($lab,"Year: ".$row['form_year']);
			array_push($lab,"Length: ".$row['form_length']);
			array_push($lab,"LaneKM: ".$row['form_laneKM']);
			array_push($lab,$row['form_km_from']." - ".$row['form_km_to']);
			if($toll <> 2){
				array_push($str,$txt,$txt,$txt,$txt,$txt,array($row['form_km_from'],$row['form_km_to']));
			} else {
				array_push($str,$txt,$txt,$txt,array($row['form_km_from'],$row['form_km_to']));
			}
			array_push($data,array('label'=>$lab,'data'=>$str,'year'=>$row['form_year'],'backgroundColor'=>hexToRGB($row["treat_color"],$row['form_year']),'borderColor'=>hexToRGB($row["treat_color"]),'borderWidth'=>2));
		}
		$datas = array('label'=>$label,'dataset'=>$data);
		$string = json_encode($datas);
		echo $string;
	} else if($function == "setAdmin"){
		$id = $_POST['id'];
		$admin = $_POST['admin'];
		$entry = $_POST['entry'];
		if($admin == 0 && $entry == 0){
			$upd = "UPDATE access SET access_level=4 WHERE access_user_id=$id";
		} else if($admin == 0 && $entry == 1){
			$upd = "UPDATE access SET access_level=3 WHERE access_user_id=$id";
		} else if($admin == 1 && $entry == 1){
			$upd = "UPDATE access SET access_level=2 WHERE access_user_id=$id";
		} else {
			$upd = "UPDATE access SET access_level=1 WHERE access_user_id=$id";
		}
		echo $upd;
		executeQuery($upd);
	} else if($function == "status"){
		$id = $_POST['id'];
		$state = $_POST['state'];
		$task = $_POST['task'];
		$status = 1;
		if($state == "false"){
			$status = 0;
		}
		if($task == "toll"){
			$upd = "UPDATE toll SET toll_status_id=$status WHERE toll_id=$id";
		} else if($task == "lane"){
			$upd = "UPDATE lane SET lane_status_id=$status WHERE lane_id=$id";
		} else if($task == "treatment"){
			$upd = "UPDATE treatment SET treat_status_id=$status WHERE treat_id=$id";
		}
		echo $upd;
		executeQuery($upd);
	}
}
if(isset($_GET['tolls'])){
	$toll = $_GET['tolls'];
	$result = executeQuery("SELECT toll_lane FROM toll WHERE toll_id=$toll");
	$row = $result->fetch();
	$lane = explode(",",$row['toll_lane']);
	if(count($lane) == 2){
		echo 1;
	} else {
		echo 0;
	}
}
if(isset($_GET['div'])){
	$toll = $_GET['div'];
	$result = executeQuery("SELECT toll_laneKM FROM toll WHERE toll_id=$toll");
	$row = $result->fetch();
	echo $row['toll_laneKM'];
}
?>
