<!--Server side code to handle passenger sign up-->
<?php
	session_start();
	include('assets/inc/config.php');
		if(isset($_POST['pass_register']))
		{
			$pass_fname=$_POST['pass_fname'];
			#$mname=$_POST['mname'];
			$pass_lname=$_POST['pass_lname'];
			$pass_phone=$_POST['pass_phone'];
			$pass_addr=$_POST['pass_addr'];
			$pass_uname=$_POST['pass_uname'];
			$pass_email=$_POST['pass_email'];
			$pass_pwd=sha1(md5($_POST['pass_pwd']));
      //sql to insert captured values
			$query="insert into uv_passenger (pass_fname, pass_lname, pass_phone, pass_addr, pass_uname, pass_email, pass_pwd) values(?,?,?,?,?,?,?)";
			$stmt = $mysqli->prepare($query);
			$rc=$stmt->bind_param('sssssss',$pass_fname, $pass_lname, $pass_phone, $pass_addr, $pass_uname, $pass_email, $pass_pwd);
			$stmt->execute();
			/*
			*Use Sweet Alerts Instead Of This Fucked Up Javascript Alerts
			*echo"<script>alert('Successfully Created Account Proceed To Log In ');</script>";
			*/ 
			//declare a varible which will be passed to alert function
			if($stmt)
			{
				$success = "Created Account Proceed To Log In";
			}
			else {
				$err = "Please Try Again Or Try Later";
			}
			
			
		}
?>
<!--End Server Side-->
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
    <title>Online VAN Reservation System</title>
    <link rel="stylesheet" type="text/css" href="assets/lib/perfect-scrollbar/css/perfect-scrollbar.css"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  </head>
  <body style=" background-image: url('images/logo.jpg');
    background-size: 100% 100%;">
              <div class="container d-flex justify-content-center align-items-center min-vh-100">

<!----------------------- Login Container -------------------------->

   <div class="row border rounded-5 p-3 bg-white shadow box-area" style="width: 850px; height: auto">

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
            <input class="form-control form-control-lg bg-light fs-6" name="pass_fname" type="text" placeholder="First Name" autocomplete="off" required>
            </div>
            <div class="input-group mb-3">
              <input class="form-control form-control-lg bg-light fs-6" name="pass_lname" type="text" placeholder="Last Name" autocomplete="off" required>
            </div>
            <div class="input-group mb-3">
             <input class="form-control form-control-lg bg-light fs-6" name="pass_phone" type="text" placeholder="Phone Number" autocomplete="off" required>
            </div>
            <div class="input-group mb-3">
             <input class="form-control form-control-lg bg-light fs-6" name="pass_addr" type="text" placeholder="Address" autocomplete="off" required>
            </div>
            <div class="input-group mb-3">
              <input class="form-control form-control-lg bg-light fs-6" name="pass_uname" type="text" placeholder="Username" autocomplete="off" required>
            </div>
            <div class="input-group mb-3">
              <input class="form-control form-control-lg bg-light fs-6" name="pass_email" type="email" placeholder="Email Address" autocomplete="off" required>
            </div>
            <div class="input-group mb-3">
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
            <div class="input-group mb-3" >                                      
            <input type = "submit" name ="pass_register" class="btn btn-danger btn-xl w-100" value ="Register">
            </div>
        </form>
            
            <div class="row text-center">
              <p>Already have an account? <a class="link-offset-2 link-underline link-underline-opacity-0" href="pass-login.php">Login</a></p>
               
            </div>
            <div class="text-center"><a href = "index.php">Home</a></div>
      </div>
   </div> 

  </div>
  
</div>            
              <?php if(isset($success)) {?>
							<!--This code for injecting an alert-->
									<script>
												setTimeout(function () 
												{ 
													swal("Success!","<?php echo $success;?>!","success");
												},
													100);
									</script>
					
							<?php } ?>
							<?php if(isset($err)) {?>
							<!--This code for injecting an alert-->
									<script>
												setTimeout(function () 
												{ 
													swal("Failed!","<?php echo $err;?>!","Failed");
												},
													100);
									</script>
					
							<?php } ?>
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

</html>