


<!DOCTYPE html>
<html lang="vi" class="h-100">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Register</title>

    <link rel="stylesheet" href="assets/bootstrap4/css/bootstrap.min.css" type="text/css"> ;
    <link rel="stylesheet" href="assets/bootstrap4/font-awesome/css/font-awesome.min.css" type="text/css">
    <link rel="stylesheet" href="assets/css/Header.css"/>
    <link rel="stylesheet" href="assets/css/Footer.css" />
    <link rel="stylesheet" href="assets/css/preloader.css"/>
    <link rel="stylesheet" href="assets/css/Normalize.css" />
    <link rel="stylesheet" href="assets/css/LineIcons.3.0.css" />

</head>

    <body>
    <?php include 'Header.php' ;?>
    <?php 
    
    $email = $password = $fullName = $address = $phone = $day = $month = $year =  $city = ''  ;
    $email_error = $password_error = $error_fullName = $error_address = $error_phone = '';  
    $error= ''; 
   
   


    if(isset($_POST['Register']))
    {
        $email =  $_POST['email'];
        $password = $_POST['password']; 
        $fullName = $_POST['Name']; 
        $address = $_POST['Address'] ;
        $phone = $_POST['phone'] ; 
        $day = $_POST['day'] ; 
        $month = $_POST['month'] ;  
        $year  = $_POST['year'] ; 
        $city = $_POST['city'];
        foundError_user_pass($email,$password,$email_error,$password_error) ;

        if(empty($password)){
            $password_error =   '<p class ="text-danger"> Please enter your password </p>' ;
        }
        else if(!empty($password) && strlen($password) < 8){
            $password_error =   '<p class ="text-danger"> password have more 8 charater </p>' ;
        }
        else{
            $password_error= "" ;
        }
        if(empty($fullName)){
            $error_fullName = '<p class ="text-danger"> Please enter your full name </p>' ;
        }
        else{
            $error_fullName = '' ;
        }
        if(empty($phone)){
            $error_phone = '<p class ="text-danger"> Please enter your phone </p>' ;
        }
        else if(checkNumberPhone($phone) == 0){
            $error_phone = '<p class ="text-danger"> Invalid Phone Number</p>'  ;
        }
        else{
            $error_phone = "" ;
        }
        if(empty($address)){
            $error_address = '<p class ="text-danger"> Please enter address </p>' ;
        }
        else
        $error_address = '' ;
    
    }
      

    
 
    
?>
    <main  role="main">
        <form style="margin-bottom: 30px;" name="frmdangky" id="frmdangky" method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']) ?> "  >
            <div class="container mt-4">
                <div class="row justify-content-center">
                    <div class="col-md-6">
                        <div class="card mx-4">
                            <div class="card-body p-4">
                                <h1>Register</h1>
                                <p class="text-muted">Create </p>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <i class="fa fa-user"></i>
                                        </span>
                                    </div>
                                    <input class="form-control" id="email" type="email" placeholder="Email" name="email" value = "<?php echo $email?>">
                                    <?php
                  if ($email_error != "") {
                     
                    echo $email_error ; 
                     echo ' <script type="text/javascript"> 
                     document.getElementById("email").classList.add("is-invalid")  ;
                     </script> ';
                  } else {
              
                     echo ' <script type="text/javascript"> 
                     document.getElementById("email").classList.remove("is-invalid")  ;
                     </script> ';
                  }
                
                  ?>
                                </div>
                            
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <i class="fa fa-user"></i>
                                        </span>
                                    </div>
                                    <input class="form-control" id= "password" type="password" placeholder="password"
                                        name="password">
                                        <?php
                  if ($password_error != "") {
                     echo $password_error;
                     echo ' <script type="text/javascript"> 
                     document.getElementById("password").classList.add("is-invalid")  ;
                     </script> ';
                  } else {
                     echo ' <script type="text/javascript"> 
                     document.getElementById("password").classList.remove("is-invalid")  ;
                     </script> ';
                  }
                  ?>
                                </div>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <i class="fa fa-user"></i>
                                        </span>
                                    </div>
                                    <input class="form-control"  id="name" type="text" placeholder="Full name" name="Name">
                                    <?php
                  if ($error_fullName != "") {
                     echo   $error_fullName;
                     echo ' <script type="text/javascript"> 
                     document.getElementById("name").classList.add("is-invalid")  ;
                     </script> ';
                  } else {
                     echo ' <script type="text/javascript"> 
                     document.getElementById("name").classList.remove("is-invalid")  ;
                     </script> ';
                  }
                  ?>
                                </div>
                            
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <i class="fa fa-user"></i>
                                        </span>
                                    </div>
                                    <input class="form-control" id="address" type="text" placeholder="address" name="Address">
                                    <?php
                  if ($error_address != "") {
                     echo  $error_address;
                     echo ' <script type="text/javascript"> 
                     document.getElementById("address").classList.add("is-invalid")  ;
                     </script> ';
                  } else {
                     echo ' <script type="text/javascript"> 
                     document.getElementById("address").classList.remove("is-invalid")  ;
                     </script> ';
                  }
                  ?>
                                </div>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <i class="fa fa-user"></i>
                                        </span>
                                    </div>
                                    <div>
                                    <label for="date">City :</label>
  <div class="row">
    <div class="col-sm-4">
      <select   style="width: 300px;" class="form-control" id="city" name="city" >
            <option value="An Giang">An Giang</option>
            <option value="Ba Ria - Vung Tau">Ba Ria - Vung Tau</option>
            <option value="Bac Lieu">Bac Lieu</option>
            <option value="Bac Kan">Bac Kan</option>
            <option value="Bac Giang">Bac Giang</option>
            <option value="Bac Ninh">Bac Ninh</option>
            <option value="Ben Tre">Ben Tre</option>
            <option value="Binh Duong">Binh Duong</option>
            <option value="Binh Dinh">Binh Dinh</option>
            <option value="Binh Phuoc">Binh Phuoc</option>
            <option value="Binh Thuat">Binh Thuat</option>
            <option value="Ca Mau">Ca Mau</option>
            <option value="Cao Bang">Cao Bang</option>
            <option value="Can Tho (City)">Can Tho (City)</option>
            <option value="Da Nang (City)">Da Nang (City)</option>
            <option value="Dak Lak">Dak Lak</option>
            <option value="Dak Nong">Dak Nong</option>
            <option value="Dien Bien">Dien Bien</option>
            <option value="Dong Nai">Dong Nai</option>
            <option value="Dong Thap">Dong Thap</option>
            <option value="Gia Lai">Gia Lai</option>
            <option value="Ha Giang">Ha Giang</option>
            <option value="Ha Nam">Ha Nam</option>
            <option value="Ha Noi (Capital)">Ha Noi (Capital)</option>
            <option value="Ha Tay">Ha Tay</option>
            <option value="Ha Tinh">Ha Tinh</option>
            <option value="Hai Duong">Hai Duong</option>
            <option value="Hai Phong (City)">Hai Phong (City)</option>
            <option value="Hoa Binh">Hoa Binh</option>
            <option value="Ho Chi Minh (City)">Ho Chi Minh (City)</option>
            <option value="Hau Giang">Hau Giang</option>
            <option value="Hung Yen">Hung Yen</option>
            <option value="Khanh Hoa">Khanh Hoa</option>
            <option value="Kien Giang">Kien Giang</option>
            <option value="Kon Tum">Kon Tum</option>
            <option value="Lai Chau">Lai Chau</option>
            <option value="Lao Cai">Lao Cai</option>
            <option value="Lang Son">Lang Son</option>
            <option value="Lam Dong">Lam Dong</option>
            <option value="Long An">Long An</option>
            <option value="Nam Dinh">Nam Dinh</option>
            <option value="Nghe An">Nghe An</option>
            <option value="Ninh Binh">Ninh Binh</option>
            <option value="Ninh Thuan">Ninh Thuan</option>
            <option value="Phú Tho">Phú Tho</option>
            <option value="Phú Yen">Phú Yen</option>
            <option value="Quang Binh">Quang Binh</option>
            <option value="Quang Nam">Quang Nam</option>
            <option value="Quang Ngai">Quang Ngai</option>
            <option value="Quang Ninh">Quang Ninh</option>
            <option value="Quang Tri">Quang Tri</option>
            <option value="Dong Hoi">Dong Hoi</option>
            <option value="Hai Duong">Hai Duong</option>
            <option value="Hung Yen">Hung Yen</option>
            <option value="Nam Dinh">Nam Dinh</option>
            <option value="Thai Nguyen">Thai Nguyen</option>
            <option value="Vinh">Vinh</option>
            <option value="Yen Bai">Yen Bai</option>
                </select>
    </div>
                                </div>
                                    </div>
                                </div>

                                
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <i class="fa fa-user"></i>
                                        </span>
                                    </div>
                                    <input class="form-control" id="phone" type="text" placeholder="phone"
                                        name="phone">
                     <?php
                   if ($error_phone != "") {
                    echo  $error_phone;
                    echo '<script type="text/javascript"> 
                    document.getElementById("phone").classList.add("is-invalid")  ;
                    </script> ';
                 } else {
                    echo ' <script type="text/javascript"> 
                    document.getElementById("phone").classList.remove("is-invalid")  ;
                    </script> ';
                 }
                  ?>
                                        
                                </div>
                            
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <i class="fa fa-user"></i>
                                        </span>
                                    </div>
                                    <div class="form-group">
  <label for="date">Date:</label>
  <div class="row">
    <div class="col-sm-4">
      <select   style="
    width: 95.777778px;
" class="form-control" id="day" name="day">
   
      </select>
      
    </div>
     <div class="col-sm-4">
      <select style="
    width: 95.777778px;
" class="form-control" id="month" name="month">
       
       
      </select>
    </div>
    <div class="col-sm-4">
      <select  style="
    width: 95.777778px;
" class="form-control" id="year" name="year">

      </select>
    </div>
  </div>
</div>
                                </div>
                                
                                <button class="btn btn-block btn-success" name="Register">Register</button>
                            </div>`
                            <div class="card-footer p-4">
                                <div class="row">
                                    <div class="col-12">
                                        <center>if you had a account</center>
                                        <a class= "btn btn-primary form-control"
                                            href="./Login.php">Login</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
        <!-- End block content -->
        <?php
    include './Footer.php';
    ?>
    </main>


    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="../bootstrap4/jquery/jquery.min.js"></script>
    <script src="../bootstrap4/popperjs/popper.min.js"></script>
    <script src="../bootstrap4/js/bootstrap.min.js"></script>
    <script src="https://kit.fontawesome.com/b0953ec760.js" crossorigin="anonymous"></script>

</body>
<script> 
        var Month = document.getElementById("month") ;
        var Year = document.getElementById("year") ;
        var city =document.getElementById("city") ;
        var dayValue = MonthValue = YearValue = "" ;
        function isBessextial( year) {
        if (year % 4 == 0)
            return 1;
        else
            return 0;
      }

      
        function showDayInMonth(month,year) {
        if (month == 2) {
            if (isBessextial(year) == 1)
                return 29;
            else
                return 28;
        } else {
            if (month == 1 || month == 3 || month == 5 || month == 7 || month == 8 || month == 10 || month == 12)
                return 31;
            else
                return 30;
        }
         }
            
              
           for(var i = 1 ; i <= 12; i++)
                {
                    if(i == 1 )
                    MonthValue += "<option selected value=" + i + ">" + i + " </option>" ;
                    else
                    {
                        MonthValue += "<option value=" + i + ">" + i + " </option>" ;
                    } 
                }
            for(var i = 1980 ; i <= 2050 ; i++)
            {
                if(i== 1080)
                YearValue += "<option selected value="+ i + ">" + i + " </option>" ; 
                else
                {
                    YearValue += "<option value="+ i + ">" + i + " </option>" ; 
                }
            }
            
            var d = showDayInMonth(Month.value,Year.value) ;
            dayValue = "" ;
         
            for(var i = 1 ; i <= d ; i++)
                {
                    dayValue += "<option value="+ i + ">" +  i +  " </option>" ; 
                }
            document.getElementById("day").innerHTML = dayValue ;
           
        
          
         Month.innerHTML = MonthValue ;
         Year.innerHTML = YearValue ;
 
        
        Month.addEventListener("change", function() {
            var d = showDayInMonth(Month.value,Year.value) ;
            dayValue = "" ;
         
            for(var i = 1 ; i <= d ; i++)
                {
                    dayValue += "<option value="+ i + ">" +  i +  " </option>" ; 
                }
        document.getElementById("day").innerHTML = dayValue ;
});
    Year.addEventListener("change", function() {
    dayValue = "" ;
    var d = showDayInMonth(Month.value,Year.value) ;
            for(var i = 1 ; i <= d ; i++)
                {
                    dayValue += "<option value="+ i + ">" +  i +  " </option>" ; 
                }
                document.getElementById("day") = dayValue ;
});
        </script>
</html>



<?php 
        foundError_user_pass($email,$password,$email_error,$password_error) ;
        if(isset($_POST['Register']) && empty($email_error) &&  empty($password_error) &&  empty($error_fullName) &&  empty($error_address) && empty($error_phone) && !empty($day) && !empty($month) && !empty($year)  )
          {
            
              $connect = connectDB() ;
              $sqlCustomer = "INSERT INTO customer (customerID, FullName, phone, address, city, bird_day, creadit, iconAdress) VALUES (?,?,?,?,?,?,?,?); "; 
              $sql =  "INSERT INTO Account(trangthai, email,password)
                                      VALUES(?, ?, ?); " ; 
              $sqlID = "select Max(customerID) as customerID from Account";   
              
                  try {
                      $state = "unlocked" ;
                    
                      $statement = $connect->prepare($sql);
                      $statement->bindParam(1, $state);
                      $statement->bindParam(2, $email);
                      $statement->bindParam(3, $password);
                      $statement->execute();


                      $statement = $connect->prepare($sqlID);
                       $statement->execute();
                       $result = $statement->fetchAll() ;
                      $id = $result[0]['customerID'];
                      
                      $addressIconUser = '/assets/images/iconUser/user.jpg' ;
                      $credit = null ;
                      $bird_day = $year ."-". $month ."-". $day ; 
                      $statement = $connect->prepare($sqlCustomer);
                      $statement->bindParam(1, $id);
                      $statement->bindParam(2, $fullName);
                      $statement->bindParam(3, $phone);
                      $statement->bindParam(4, $address);
                      $statement->bindParam(5, $city);
                      $statement->bindParam(6, $bird_day) ;
                      $statement->bindParam(7, $credit) ;
                      $statement->bindParam(8, $addressIconUser);
                      $statement->execute();
         
                     echo '<script type="text/javascript"> window.location = "' ."./Login.php" . '"</script>';
                  }catch(PDOException $e) {
                      echo "Cannot insert feedback into database"
                              .$e->getMessage();
                  }
              }
              
?>
