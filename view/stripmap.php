<div class="row">
  <div class="col-md-3 col-sm-6">
    <div class="form-group">
      <label>Treatment By:</label>
      <select id="form-pic" class="form-control" style="width: 100%;">
        <?php selectOption("pic");?>
      </select>
    </div>
  </div>
  <div class="col-md-4 col-sm-6">
    <div class="form-group">
      <label>Section:</label>
      <select id="form-toll" class="form-control" style="width: 100%;" onchange="addKM()">
        <?php selectOption("toll");?>
      </select>
    </div>
  </div>
  <div class="col-md-2 col-sm-6">
    <div class="form-group">
      <label>Program Year:</label>
      <select id="form-year" class="select2" multiple="multiple" data-placeholder="-- Select --" style="width: 100%;">
        <?php selectOption("year");?>
      </select>
    </div>
  </div>
  <div class="col-md-3" id="km" style="display:none;">
  </div>
</div>
<div class="row">
  <div class="col-12 text-right">
    <button class="btn btn-primary btn-sm" onclick="report()"><i class="fas fa-database"></i> Generate</button>
  </div>
</div>
<div class="row">
  <div class="col-12">&nbsp;</div>
</div>
<div id="report-body" class="row" style="display:none;">
	<div class="col-12">
		<div class="card card-primary card-outline">
  	   <div class="card-header">
				<h3 class="card-title"><i class="far fa-map"></i> Stripmap</h3>
		    <div class="card-tools">
		      <button type="button" class="btn btn-sm btn-primary" data-card-widget="collapse">
		        <i class="fas fa-minus"></i>
		      </button>
		    </div>
		  </div>
      <div class="card-body" id="print-body">
        <div class="row">
          <div class="col-md-12">
            <b>TERRATECT CONSULTANTS (M) SDN BHD<br>
            PAVEMENT REHABILITATION WORKS<br>
            <label id="highway"></label> - Stripmap</b>
            <img style="position: absolute;top: 0px;right: 10px;" height=60 src="src/images/terra.png">
          </div>
        </div>
        <div class="row">
          <div class="col-md-10">
            <canvas id="canvas" height="4000"></canvas>
          </div>
          <div class="col-md-2">
            <div class="row ml-2">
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
            <div class="row ml-2">
              <p class="text-sm"><small>Year</small></p>
            </div>
            <div class="row ml-2">
              <table>
              <?php
                for($year=2020;$year<=date("Y",strtotime('+3 years'));$year++){
                  echo "<tr><td><canvas id='patterns_".$year."' height='20' width='20' style='border-top:solid black 1pt;border-bottom:solid black 1pt;border-left:solid black 1pt;border-right:solid black 1pt;'></canvas></td><td> : <small>".$year."</small></td></tr>";
                }
              ?></table>
            </div>
          </div>
        </div>
      </div>
      <div class="card-footer text-right">
        <button class="btn btn-primary btn-sm" onclick="printCanvas()"><i class="fas fa-print"></i> Print</button>
       </div>
    </div>
  </div>
</div>
