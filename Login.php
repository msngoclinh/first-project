

<!DOCTYPE html>
<html>

<head>
   <link rel="stylesheet" href="assets/css/login.css"> 
   <link href="//maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
   <script src="//maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
   <script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
   
   <link rel="stylesheet" href="assets/css/Header.css"/>
    <link rel="stylesheet" href="assets/css/Footer.css" />
    <link rel="stylesheet" href="assets/css/preloader.css"/>
    <link rel="stylesheet" href="assets/css/Normalize.css" />
    <link rel="stylesheet" href="assets/css/LineIcons.3.0.css" />
</head>



<body>

<?php include 'Header.php' ;?>
   <div class="main">
      <div class="col-md-6 col-sm-12">
         <div class="login-form">
            <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']) ?> " method="post">
               <div class="form-group">

                  <input name="username" type="text" class="form-control" id="inputEmail" placeholder="User Name"
                     value="<?php echo $emal ?>">
                  <?php
                  if ($email_error != "") {
                     echo $email_error;
                     echo ' <script type="text/javascript"> 
                     document.getElementById("inputEmail").classList.add("is-invalid")  ;
                     </script> ';
                  } else {
                     echo ' <script type="text/javascript"> 
                     document.getElementById("inputEmail").classList.remove("is-invalid")  ;
                     </script> ';
                  }
                  ?>
               </div>
               <div class="form-group">

                  <input type="password" id="inputpass" name="password" class="form-control" placeholder="Password">

                  <?php
                  if ($password_error != "") {
                     echo $password_error;

                     echo ' <script type="text/javascript"> 
                        document.getElementById("inputpass").classList.add("is-invalid")  ;
                        </script> ';


                  } else {

                     echo ' <script type="text/javascript"> 
                      document.getElementById("inputpass").classList.remove("is-invalid")  ;
                      </script> ';
                  }
                  ?>

               </div>
               <a  style="text-decoration: none;" href="ForgetPassword.php" class="forgetPassword" type="submit" name="forget_password" id="forget_password" onclick="" >Forget password ? </a> 
               <?php

               if ($error_login != "" && $password_error == "") {
                  echo ' <script type="text/javascript"> 
                        console.log("password_error")
                        </script> ';
                  echo $error_login;
                  echo ' <script type="text/javascript"> 
                      document.getElementById("inputpass").classList.add("is-invalid")  ;
                      </script> ';
               }


               //    ?>
             
               <button type="submit" name="login" class="btn btn-blue btn_login">Login</button>
               <a type="button" href="./register.php" name="Register"
                  class="btn btn-secondary btn_register">Register</a>
            </form>

         </div>
      </div>
   </div>
   <?php
    include './Footer.php';
    ?>
</body>
</html>
<?php
   
$emal = $password = '';
$email_error = $password_error = $error_login = '';
$connect = null;
if (isset($_POST["login"])) {

   $emal = $_POST['username'];
   $password = $_POST['password'];

   $emal = protect_data($emal);
   $password = protect_pass($password);

   foundError_user_pass($emal, $password, $email_error, $password_error);
   if (empty($emal)) {
      $email_error = '<p class ="text-danger">Please enter your email </p>'
      ;
   } else {
      $email_error = '';
   }
   if (!validateEMAIL($emal)) {

      $email_error = '<p class ="text-danger">  Please enter a valid email </p> ';
   } else
      $email_error = "";

   if (empty($password)) {

      $password_error = '<p class ="text-danger"> Please enter your password </p>';

   } else
      $password_error = "";


   $connect = connectDB();
   if ($connect == null) {
      echo ' <script type="text/javascript"> 
                     console.log("connected fallen")  ;
                     </script> ';
      ;
      die();
   }

   $sql = "SELECT email,password,customerID,trangthai FROM Account where email = '$emal' AND password = '$password' ";
   $tmts = $connect->prepare($sql);
   $tmts->execute();
   $result = $tmts->fetchAll();

   if (empty($result)) {
      $error_login = '<p class ="text-danger"> Email or password is not true </p>';
   } 
   else if($result[0]['trangthai'] != "unlocked")
   {
      echo '<script> alert("Account was locked") </script>'    ;
   }
   else
    {
      session_start() ;
      $_SESSION['emal'] = $emal; 
      $error_login = '';
      $_SESSION['customerID'] = $result['customerID'];
      echo '<script> window.location = "./Index.php" </script>'    ;
   }
}



?>