<?php $row = employee_detail($_SESSION["login"]["username"]);?>
<div class="row">
  <div class="col-md-3">
    <div class="card card-primary card-outline">
      <div class="card-body box-profile">
        <!-- <div class="text-center">
          <img class="profile-user-img img-fluid img-circle" src="../../dist/img/user4-128x128.jpg">
        </div> -->
        <h3 class="profile-username text-center"><?php echo $row['employee_name'];?></h3>
        <p class="text-muted text-center"><?php echo $row['employee_position'];?></p>
        <ul class="list-group list-group-unbordered mb-3">
          <li class="list-group-item">
            <b>Employee`s No:</b> <label class="float-right" style="color:blue;"><?php echo $row['employee_ic_no'];?></label>
          </li>
          <li class="list-group-item">
            <b>Email:</b> <label class="float-right" style="color:blue;"><?php echo $row['employee_email'];?></label>
          </li>
          <li class="list-group-item">
            <b>Job Grade:</b> <label class="float-right" style="color:blue;"><?php echo $row['grade'];?></label>
          </li>
          <li class="list-group-item">
            <b>Date Joined:</b> <label class="float-right" style="color:blue;"><?php echo displayDate($row['employee_datejoined'],"d M Y");?></label>
          </li>
        </ul>
      </div>
    </div>
  </div>
  <div class="col-md-9">
    <div class="card card-primary card-outline">
      <div class="card-header">
        <h3 class="card-title"><i class="far fa-user"></i> User Profile</h3>
      </div>
      <div class="card-body">
        <strong><i class="fas fa-cubes mr-1"></i> Department</strong>
        <p class="text-muted"><?php echo $row['description'];?></p>
        <hr>
        <strong><i class="fas fa-building mr-1"></i> Company</strong>
        <p class="text-muted"><?php echo $row['comp'];?></p>
        <hr>
        <strong><i class="fas fa-user-friends mr-1"></i> Immediate Superior</strong>
        <p class="text-muted"><?php echo $row['immediateName'];?></p>
        <hr>
        <strong><i class="fas fa-user-friends mr-1"></i> Superior</strong>
        <p class="text-muted"><?php echo $row['supervisorName'];?></p>
      </div>
    </div>
  </div>
</div>
