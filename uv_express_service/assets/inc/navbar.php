<?php
    $aid=$_SESSION['pass_id'];
    $ret="select * from uv_passenger where pass_id=?";//fetch details of pasenger
    $stmt= $mysqli->prepare($ret) ;
    $stmt->bind_param('i',$aid);
    $stmt->execute() ;
    $res=$stmt->get_result();
   
    while($row=$res->fetch_object())
    {
?>
    <nav class="navbar navbar-expand fixed-top be-top-header">
        <div class="container-fluid bg-warning">
          <div class="be-navbar-header" style="padding: 10px"><img src="\uv_express_service\assets\img\logo.png" alt="" style="width: 180px"><a href="pass-dashboard.php"></a>
          </div>
          <div class="page-title"><span>
          
          <?php 
          date_default_timezone_set('Asia/Manila');

          $welcome_string="Hello"; 
          $numeric_date=date("G");
          if($numeric_date>=0&&$numeric_date<=11) 
          $welcome_string="Good Morning!"; 
          else if($numeric_date>=12&&$numeric_date<=17) 
          $welcome_string="Good Afternoon!"; 
          else if($numeric_date>=18&&$numeric_date<=23) 
          $welcome_string="Good Evening!"; 
          echo "$welcome_string"; 
          ?>
          
          <?php echo $row->pass_uname;?></span></div>
          <div class="be-right-navbar">
            <ul class="nav navbar-nav float-right be-user-nav">
              <li class="nav-item dropdown"><a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" role="button" aria-expanded="false"><img src="assets/img/profile/<?php echo $row->pass_dpic;?>" alt="Avatar"><span class="user-name">Túpac Amaru</span></a>
                <div class="dropdown-menu" role="menu">     
                  <a class="dropdown-item" href="pass-profile.php"><span class="icon mdi mdi-face"></span>Account</a><a class="dropdown-item" href="pass-logout.php"><span class="icon mdi mdi-power"></span>Logout</a>
                </div>
              </li>
            </ul>
          </div>
        </div>
      </nav>
<?php }?>