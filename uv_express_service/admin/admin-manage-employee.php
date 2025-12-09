<?php
  session_start();
  include('assets/inc/config.php');
  include('assets/inc/checklogin.php');
  check_login();
  $aid=$_SESSION['admin_id'];
if(isset($_GET['del']))
{
      $id=intval($_GET['del']);
      $adn="delete from uv_driver where driver_id=?";
      $stmt= $mysqli->prepare($adn);
      $stmt->bind_param('i',$id);
      $stmt->execute();
      $stmt->close();	 

        if($stmt)
        {
          $succ = "Driver Details Removed";
        }
          else
          {
            $err = "Try Again Later";
          }
}
?>

<!DOCTYPE html>
<html lang="en">

  <?php include('assets/inc/head.php');?>

  <body>
    <div class="be-wrapper be-fixed-sidebar">

      <?php include('assets/inc/navbar.php');?>

      <?php include('assets/inc/sidebar.php');?>

      <div class="be-content">
      <div class="page-head">
          <h2 class="page-head-title">Manage Driver</h2>
          <nav aria-label="breadcrumb" role="navigation">
            <ol class="breadcrumb page-head-nav">
              <li class="breadcrumb-item"><a href="emp-dashboard.php">Dashboard</a></li>
              <li class="breadcrumb-item"><a href="#">Driver</a></li>
              <li class="breadcrumb-item active">Manage</li>
            </ol>
          </nav>
        </div>
        <?php if(isset($succ)) {?>
                <script>
                            setTimeout(function () 
                            { 
                                swal("Success!","<?php echo $succ;?>!","success");
                            },
                                100);
                </script>

        <?php } ?>
        <?php if(isset($err)) {?>
                <script>
                            setTimeout(function () 
                            { 
                                swal("Failed!","<?php echo $err;?>!","Failed");
                            },
                                100);
                </script>

        <?php } ?>

        <div class="main-content container-fluid mt-4">
          <div class="row">
            <div class="col-sm-12">
              <div class="card card-table">
                <div class="card-header">Driver</div>
                <div class="card-body">
                  <table class="table table-striped table-bordered table-hover table-fw-widget" id="table1">
                    <thead class="thead bg-success text-white">
                      <tr>
                        <th>Name</th>
                        <th>Driver License ID</th>
                        <th>Contact Number</th>
                        <th>Address</th>
                        <th>Gender</th>
                        <th>Assign Vehicle</th>
                        <th>Actions</th>
                      </tr> 
                    </thead>
                    <tbody>
                    <?php
                        $ret="SELECT * FROM uv_driver"; 
                        $stmt= $mysqli->prepare($ret) ;
                        $stmt->execute() ;
                        $res=$stmt->get_result();
                        $cnt=1;
                        while($row=$res->fetch_object())
                        {
                    ?>
                      <tr class="odd gradeX even gradeC odd gradeA even gradeA ">
                        <td><?php echo $row->driver_fname;?> <?php echo $row->driver_lname;?></td>
                        <td><?php echo $row->driver_license;?></td>
                        <td><?php echo $row->driver_phone;?></td>
                        <td><?php echo $row->driver_addr;?></td>
                        <td class="center"><?php echo $row->driver_gender;?></td>
                        <td><?php echo $row->van_assign;?></td>
                        <td class="center"><a class ="badge badge-success" href ="admin-update-employee.php?emp_id=<?php echo $row->driver_id;?>">Update</a> 
                            <a class ="badge badge-danger" href ="admin-manage-employee.php?del=<?php echo $row->driver_id;?>">Delete</a>
                            <a class ="badge badge-primary" href ="admin-view-employee.php?uv_driver=<?php echo $row->emp_id;?>">View</a>
                        </td>                      
                      </tr>
                        <?php }?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
     
    </div>
    <script src="assets/lib/jquery/jquery.min.js" type="text/javascript"></script>
    <script src="assets/lib/perfect-scrollbar/js/perfect-scrollbar.min.js" type="text/javascript"></script>
    <script src="assets/lib/bootstrap/dist/js/bootstrap.bundle.min.js" type="text/javascript"></script>
    <script src="assets/js/app.js" type="text/javascript"></script>
    <script src="assets/lib/datatables/datatables.net/js/jquery.dataTables.js" type="text/javascript"></script>
    <script src="assets/lib/datatables/datatables.net-bs4/js/dataTables.bootstrap4.js" type="text/javascript"></script>
    <script src="assets/lib/datatables/datatables.net-buttons/js/dataTables.buttons.min.js" type="text/javascript"></script>
    <script src="assets/lib/datatables/datatables.net-buttons/js/buttons.flash.min.js" type="text/javascript"></script>
    <script src="assets/lib/datatables/jszip/jszip.min.js" type="text/javascript"></script>
    <script src="assets/lib/datatables/pdfmake/pdfmake.min.js" type="text/javascript"></script>
    <script src="assets/lib/datatables/pdfmake/vfs_fonts.js" type="text/javascript"></script>
    <script src="assets/lib/datatables/datatables.net-buttons/js/buttons.colVis.min.js" type="text/javascript"></script>
    <script src="assets/lib/datatables/datatables.net-buttons/js/buttons.print.min.js" type="text/javascript"></script>
    <script src="assets/lib/datatables/datatables.net-buttons/js/buttons.html5.min.js" type="text/javascript"></script>
    <script src="assets/lib/datatables/datatables.net-buttons-bs4/js/buttons.bootstrap4.min.js" type="text/javascript"></script>
    <script src="assets/lib/datatables/datatables.net-responsive/js/dataTables.responsive.min.js" type="text/javascript"></script>
    <script src="assets/lib/datatables/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js" type="text/javascript"></script>
    <script type="text/javascript">
      $(document).ready(function(){
      	App.init();
      	App.dataTables();
      });
    </script>
  </body>

</html>