<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <a href="./" class="brand-link">
    <table>
      <tr>
        <td rowspan="2"><img src="src/images/<?php echo $sitelogo;?>" height="60px"></td>
        <td class="brand-text" style="font-size:18px;">Pavement</td>
      </tr>
      <tr>
        <td class="brand-text" style="font-size:18px;">Management System</td>
      </tr>
    </table>
  </a>
  <div class="sidebar">
    <div class="user-panel mt-3 pb-3 mb-3 d-flex">
      <div class="info">
        <a href="./?id=profile" class="d-block"><?php echo $_SESSION["login"]["name"];?></a>
      </div>
    </div>
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
        <?php
          $id = 1;
          if(isset($_GET['id'])){
            $id = $_GET['id'];
          }
          $result = executeQuery("SELECT * FROM menu WHERE menu_sub=0 AND menu_status_id=1 ORDER BY menu_sort");
          while($row = $result->fetch()){
            $sub = $row['menu_id'];
            $results = executeQuery("SELECT menu_id,menu_file,menu_access,menu_icon,menu_desc FROM menu WHERE menu_sub=$sub AND menu_status_id=1 ORDER BY menu_sort");
            if($results->rowCount()>0){
              $access = explode(",",$row['menu_access']);
              if(in_array($_SESSION["login"]["admin"],$access)){
                $style = "nav-link";
                $style2 = "nav-item";
                if($sub == getSub($id)){
                  $style = "nav-link active";
                  $style2 = "nav-item menu-open";
                }
                ?>
                <li class="<?php echo $style2;?>">
                  <a href="#" class="<?php echo $style;?>">
                    <i class="nav-icon <?php echo $row['menu_icon'];?>"></i>
                    <p><?php echo $row['menu_desc'];?><i class="fas fa-angle-left right"></i></p>
                  </a>
                  <ul class="nav nav-treeview">
                    <?php
                      while($rows = $results->fetch()){
                        $style = "nav-link";
                        if($id == $rows['menu_id']){
                          $style = "nav-link active";
                        }
                        ?>
                        <li class="nav-item">
                          <a href="./?id=<?php echo $rows['menu_id'];?>" class="<?php echo $style;?>">
                            <i class="nav-icon <?php echo $rows['menu_icon'];?>"></i>
                            <p><?php echo $rows['menu_desc'];?></p>
                          </a>
                        </li>
                        <?php
                      }
                    ?>
                  </ul>
                </li>
                <?php
              }
            } else {
              $style = "nav-link";
              if($id == $row['menu_id']){
                $style = "nav-link active";
              }
              ?>
              <li class="nav-item">
                <a href="./?id=<?php echo $row['menu_id'];?>" class="<?php echo $style;?>">
                  <i class="nav-icon <?php echo $row['menu_icon'];?>"></i>
                  <p><?php echo $row['menu_desc'];?></p>
                </a>
              </li>
              <?php
            }
          }
        ?>
      </ul>
    </nav>
  </div>
</aside>
