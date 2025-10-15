<div class="row">
  <div class="col-md-5">
    <div class="form-group">
      <select class="form-control select2" id="userlist">
        <option value="0">-- Please Select --</option>
        <?php
          $result = executeQuery("SELECT user_id,employee_name FROM eleave_v4.employee_info
                    WHERE dept_desc='OPERATION DIVISION' AND status='Active'
                    ORDER BY employee_name");
          while($row = $result->fetch()){
        ?>
          <option value="<?php echo $row['user_id'];?>"><?php echo $row['employee_name'];?></option>
        <?php }?>
      </select>
    </div>
  </div>
  <div class="col-md-2">
    <button class="btn btn-primary btn-sm" onclick="addUser()"><i class="fas fa-plus"></i> Add to List</button>
  </div>
</div>
<div class="row">
  <div class="col-md-12">
    <div class="card card-primary card-outline">
      <div class="card-body box-profile" id="user"><?php tableUser();?></div>
    </div>
  </div>
</div>
