<div class="row">
  <div class="col-12">
    <div class="row">
      <div class="col-4">
        <div class="form-group">
          <label>Report:</label>
          <select id="form-report" class="form-control" style="width: 100%;">
            <?php selectOption("report");?>
          </select>
        </div>
      </div>
      <div class="col-3">
        <div class="form-group">
          <label>Section:</label>
          <select id="form-toll" class="form-control" style="width: 100%;">
            <?php selectOption("toll");?>
          </select>
        </div>
      </div>
      <div class="col-3">
        <div class="form-group">
          <label>Treatment:</label>
          <select id="form-treat" class="select2" multiple="multiple" data-placeholder="-- Select --" style="width: 100%;">
            <?php selectOption("treat");?>
          </select>
        </div>
      </div>
      <div class="col-2">
        <div class="form-group">
          <label>Program Year:</label>
          <select id="form-year" class="select2" multiple="multiple" data-placeholder="-- Select --" style="width: 100%;">
            <?php selectOption("year");?>
          </select>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="row">
  <div class="col-12 text-right">
    <button class="btn btn-primary btn-sm" onclick="report()"><i class="fas fa-database"></i> Generate</button>
  </div>
</div>
<div class="row">
  <div class="col-12" id="report-body"></div>
</div>
