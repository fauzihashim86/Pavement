<?php if(isset($_GET['task'])){ ?>
  <div class="card card-primary card-outline">
    <div class="card-header">
      <h3 class="card-title"><i class="fas fa-road"></i> Treatment List</b></h3>
      <div class="card-tools">
        <button type="button" class="btn btn-sm btn-primary" data-card-widget="collapse">
          <i class="fas fa-minus"></i>
        </button>
      </div>
    </div>
    <div class="card-body" id="treat-list"><?php treatList($id,true);?></div>
    <div class="card-footer">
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
<?php } else {?>
<div class="card card-primary card-outline">
  <div class="card-header">
    <h3 class="card-title"><i class="fas fa-road"></i> New Treatment <?php if($id != 9){ echo "Plan";}?></b></h3>
    <div class="card-tools">
      <!-- <div class="btn-group">
        <button type="button" class="btn btn-sm btn-primary dropdown-toggle" data-toggle="dropdown" data-offset="-52">
          <i class="fas fa-bars"></i>
        </button>
        <div class="dropdown-menu" role="menu">
          <a style="cursor:pointer;" onclick="showModal('lg','new')" class="dropdown-item"><i class="fas fa-plus"></i> New Request</a>
        </div>
      </div> -->
      <button type="button" class="btn btn-sm btn-primary" data-card-widget="collapse">
        <i class="fas fa-minus"></i>
      </button>
    </div>
  </div>
  <div class="card-body" id="treat-form"><?php treatForm();?></div>
  <div class="card-footer text-right">
    <button class="btn btn-primary btn-sm" onclick="addForm()" id="addForm"><i class="fa fa-plus"></i> Add</button>
  </div>
</div>
<div class="card card-primary card-outline">
  <div class="card-header">
    <h3 class="card-title"><i class="fas fa-road"></i> New Treatment List</b></h3>
    <div class="card-tools">
      <button type="button" class="btn btn-sm btn-primary" data-card-widget="collapse">
        <i class="fas fa-minus"></i>
      </button>
    </div>
  </div>
  <div class="card-body" id="treat-list"><?php treatList($id);?></div>
  <div class="card-footer">
    <div class="row">
      <div class="col-12 text-right">
        <button class="btn btn-primary btn-sm" onclick="showModal('lg','form')"><i class="far fa-paper-plane"></i> Submit</button>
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
<?php }?>
