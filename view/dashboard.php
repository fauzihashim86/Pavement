<div class="card card-primary card-outline">
  <!-- <div class="card-header">
    <div class="card-tools text-right">
      <button type="button" class="btn btn-sm" data-card-widget="collapse">
        <i class="fas fa-minus"></i>
      </button>
    </div>
  </div> -->
  <div class="card-body">
    <div class="row">
      <div class="col-md-12">
        <p><h3>Welcome Back,</h3></p><p><h2 style="color:blue;font-weight:bold;"><?php echo $_SESSION["login"]["name"];?></h2></p>
      </div>
    </div>
  </div>
  <div class="card-footer text-center">
    <div class="row">
      <div class="col-sm-4 col-6">
        <div class="description-block border-right">
          <span class="description-percentage text-primary"><b><?php echo verified(7);?></b></span>
          <h5 class="description-header">IKRAM</h5>
          <span><a href="./?id=7&task=verified">More info <i class="fas fa-arrow-circle-right"></i></a></span>
        </div>
      </div>
      <div class="col-sm-4 col-6">
        <div class="description-block border-right">
          <span class="description-percentage text-primary"><b><?php echo verified(8);?></b></span>
          <h5 class="description-header">TERRATECH</h5>
          <span><a href="./?id=8&task=verified">More info <i class="fas fa-arrow-circle-right"></i></a></span>
        </div>
      </div>
      <div class="col-sm-4 col-6">
        <div class="description-block">
          <span class="description-percentage text-primary"><b><?php echo verified(9);?></b></span>
          <h5 class="description-header">WORK DONE</h5>
          <span><a href="./?id=9&task=verified">More info <i class="fas fa-arrow-circle-right"></i></a></span>
        </div>
      </div>
    </div>
  </div>
</div>
