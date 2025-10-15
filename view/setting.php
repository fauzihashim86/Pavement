<div class="row">
  <div class="col-md-12">
    <div class="card card-primary card-outline card-outline-tabs">
      <div class="card-header p-0 border-bottom-0">
        <ul class="nav nav-tabs">
          <li class="nav-item"><a class="nav-link active" href="#tabs-toll" data-toggle="tab">Section</a></li>
          <li class="nav-item"><a class="nav-link" href="#tabs-lane" data-toggle="tab">Lane</a></li>
          <li class="nav-item"><a class="nav-link" href="#tabs-treatment" data-toggle="tab">Treatment</a></li>
        </ul>
      </div>
      <div class="card-body">
        <div class="tab-content">
          <div class="tab-pane active" id="tabs-toll"><?php tableToll();?></div>
          <div class="tab-pane" id="tabs-lane"><?php tableLane();?></div>
          <div class="tab-pane" id="tabs-treatment"><?php tableTreat();?></div>
        </div>
      </div>
    </div>
  </div>
</div>
