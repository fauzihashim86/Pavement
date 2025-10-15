<div class="card card-success card-outline">
  <div class="card-header">
    <h3 class="card-title"><i class="fas fa-book"></i> Report</h3>
    <div class="card-tools">
      <button type="button" class="btn btn-sm btn-success" data-card-widget="collapse">
        <i class="fas fa-minus"></i>
      </button>
    </div>
  </div>
  <div class="card-body">
    <div class="row">
      <div class="col-md-2 form-group">
        <label>Year From:</label>
        <div class="input-group">
          <select class="form-control" id="year_from">
            <option value="0">-- Select --</option>
            <?php for($year = $start_year;$year <= $end_year-1;$year++){?>
              <option value="<?php echo $year;?>"><?php echo $year;?></option>
            <?php }?>
          </select>
        </div>
      </div>
      <div class="col-md-2 form-group">
        <label>Year To:</label>
        <div class="input-group">
          <select class="form-control" id="year_to">
            <option value="0">-- Select --</option>
            <?php for($year = $start_year+1;$year <= $end_year;$year++){?>
              <option value="<?php echo $year;?>"><?php echo $year;?></option>
            <?php }?>
          </select>
        </div>
      </div>
      <div class="col-md-4 form-group">
        <label>Highway:</label>
        <div class="input-group">
          <select class="form-control" id="toll">
            <option value="0">-- Select --</option>
            <?php
              $result = executeQuery("SELECT * FROM toll");
              while($row = $result->fetch()){
            ?>
              <option value="<?php echo $row['toll_id'];?>"><?php echo $row['toll_name'];?></option>
            <?php }?>
          </select>
        </div>
      </div>
      <div class="col-md-4 form-group">
        <label>Treatment:</label>
        <div class="input-group">
          <select class="form-control" id="treatment">
            <option value="0">-- Select --</option>
            <?php
              $result = executeQuery("SELECT * FROM treatment");
              while($row = $result->fetch()){
            ?>
              <option value="<?php echo $row['treat_id'];?>"><?php echo $row['treat_code'];?></option>
            <?php }?>
          </select>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-12 text-right">
        <button class="btn btn-success btn-sm" onclick="submitForm('search')"><i class="fas fa-database"></i> Generate</button>
      </div>
    </div>
    <hr>
    <div class="row table-responsive" id="submit-body">
    </div>
  </div>
</div>
