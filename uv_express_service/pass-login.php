<!-- Server side code for log in-->
<?php
    session_start();
    include('assets/inc/config.php');//get configuration file
    if(isset($_POST['pass_login']))
    {
      $pass_email=$_POST['pass_email'];
      $pass_pwd=sha1(md5($_POST['pass_pwd']));//double encrypt to increase security
      $stmt=$mysqli->prepare("SELECT pass_email ,pass_pwd , pass_id FROM uv_passenger WHERE pass_email=? and pass_pwd=? ");//sql to log in user
      $stmt->bind_param('ss',$pass_email,$pass_pwd);//bind fetched parameters
      $stmt->execute();//execute bind
      $stmt -> bind_result($pass_email,$pass_pwd,$pass_id);//bind result
      $rs=$stmt->fetch();
      $_SESSION['pass_id']=$pass_id;//assaign session to passenger id
      //$uip=$_SERVER['REMOTE_ADDR'];
      //$ldate=date('d/m/Y h:i:s', time());
      if($rs)
      {//if its sucessfull
        header("location:pass-dashboard.php");
      }

      else
      {
      #echo "<script>alert('Access Denied Please Check Your Credentials');</script>";
      $error = "Access Denied Please Check Your Credentials";
      }
  }
?>
<!DOCTYPE html>
<html lang="en">
  
<head>
<style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500&display=swap');
body{
    font-family: 'Poppins', sans-serif;
    background: #ececec;
}
/*------------ Login container ------------*/
.box-area{
    width: 930px;
}
/*------------ Right box ------------*/
.right-box{
    padding: 40px 30px 40px 40px;
}
/*------------ Custom Placeholder ------------*/
::placeholder{
    font-size: 16px;
}
.rounded-4{
    border-radius: 20px;
}
.rounded-5{
    border-radius: 30px;
}

/*------------ For small screens------------*/
@media only screen and (max-width: 768px){
     .box-area{
        margin: 0 10px;
     }
     .left-box{
        height: 100px;
        overflow: hidden;
     }
     .right-box{
        padding: 20px;
     }
     
}
    </style>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="shortcut icon" href="assets/img/favicon.ico">
    <title>Online UV Express Reservation System</title>
    <link rel="stylesheet" href="assets/css/style.css" type="text/css"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!--Trigger Sweet Alert-->
    <?php if(isset($error)) {?>
  <!--This code for injecting an alert-->
      <script>
            setTimeout(function () 
            { 
              swal("Failed!","<?php echo $error;?>!","error");
            },
              100);
      </script>
					
			<?php } ?>
  </head>
  <body style=" background-image: url('images/bg2.jpg');
    background-size: 100% 100%;">
  <div class="container d-flex justify-content-center align-items-center min-vh-100">

<!----------------------- Login Container -------------------------->

   <div class="row border rounded-5 p-3 bg-white shadow box-area" style="width: 930px;">

<!--------------------------- Left Box ----------------------------->

   <div class="col-md-6 rounded-4 d-flex justify-content-center align-items-center flex-column left-box" style=" background-image: url('images/img1.jpg');
        background-size: cover;">
     
       
   </div> 

<!-------------------- ------ Right Box ---------------------------->
    
   <div class="col-md-6 right-box">
      <div class="row align-items-center">
        <form method="post" class="w-100">
            <div class="row justify-content-center mb-4">
                <img src="\uv_express_service\assets\img\logo.png" alt="" class="image" style="width:200px">
            </div>
            <div class="d-flex align-items-start justify-content-center">
                <h4 class="fw-bold mb-4">Passenger Login</h4>
            </div>
            
            <div class="input-group mb-3">
              <input class="form-control form-control-lg bg-light fs-6" name="pass_email" type="text" placeholder="Email" autocomplete="off" required>
            </div>
            <div class="input-group mb-1">
              <input class="form-control form-control-lg bg-light fs-6" name="pass_pwd" type="password" placeholder="Password" required>
            </div>
            <div class="input-group mb-5 d-flex justify-content-between">
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="formCheck">
                    <label for="formCheck" class="form-check-label text-secondary"><small>Remember Me</small></label>
                </div>
                <div class="forgot">
                    <small><a href="forgot.html">Forgot Password?</a></small>
                </div>
            </div>
            <div class="input-group mb-3">                                      
            <input type = "submit" name ="pass_login" class="btn btn-success btn-lg w-100" value ="Log In">
            </div>
        </form>
            
            <div class="row text-center">
              <p>Don't have account yet? <a class="link-offset-2 link-underline link-underline-opacity-0" href="pass-signup.php">Register</a></p>
               
            </div>
            <div class="text-center"><a href = "index.php">Home</a></div>
      </div>
   </div> 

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
    <script src="assets/js/swal.js"></script>

    <script type="text/javascript">
      $(document).ready(function(){
      	//-initialize the javascript
      	App.init();
      });
      
    </script>
  </body>
