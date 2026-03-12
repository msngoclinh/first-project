<?php 
function runQuery($query, $conn)
{
    // $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // echo "Connected successfully<br>";    
    $stmt = $conn->prepare($query);
    $stmt->setFetchMode(PDO::FETCH_ASSOC);
    $stmt->execute();
    return $stmt;
}
  function update_img_products($upload,&$array,$tag)
  {

     $message= $files = $destination_path = $file_tmp_name = '' ;
     if (isset($_POST['submit'])) {
        $files = array_filter($_FILES[$upload]['name']) ;
        $total_count = count($_FILES[$upload]['name']);
        for( $i=0 ; $i < $total_count ; $i++ ) {
       
        $permitted_extensions = ['png', 'jpg', 'jpeg', 'gif'];
        $file_name = $_FILES[$upload]['name'][$i];
        if (!empty($file_name)) { 
            $file_size = $_FILES[$upload]['size'][$i];
            $file_tmp_name = $_FILES[$upload]['tmp_name'][$i];
            $generated_file_name = /*time().'-'. */$file_name;
            $destination_path = "./assets/images/products/$tag/$generated_file_name";
            $file_extension = explode('.', $file_name);
           
            $array[] = $destination_path ;
           
    
            $file_extension = strtolower(end($file_extension));
            if (in_array($file_extension, $permitted_extensions)) {
                if ($file_size <= 1000000000) {
                    $message = '<p style="color:green;">
                            File is uploaded</p>';
                } else {
                    return  $message = '<p style="color:red;">
                            File is too big</p>';
                }
            } else {
                return $message = '<p style="color:red;">
                            Invalid file type</p>';
            }
        } 
        else {
          return  $message = '<p style="color:red;">
                    No file selected, please try again</p>';
        }
        if (file_exists($destination_path))
            unlink($destination_path);
             move_uploaded_file($file_tmp_name, $destination_path);
    }
    
    }
        return $message ;
    
    }
    function update_img_product($upload,$tag,&$addressfile)
  {
     $message= $files = $destination_path = $file_tmp_name = '' ;
     if (isset($_POST['submit'])) {
       
       
        $permitted_extensions = ['png', 'jpg', 'jpeg', 'gif'];
        $file_name = $_FILES[$upload]['name'];
        if (!empty($file_name)) {
            //print_r($_FILES);
            $file_size = $_FILES[$upload]['size'];
            $file_tmp_name = $_FILES[$upload]['tmp_name'];
            $generated_file_name = /*time().'-'. */$file_name;
            $destination_path = "./assets/images/products/$tag/$generated_file_name";
            $file_extension = explode('.', $file_name);
           
            $addressfile = $destination_path ;
            $file_extension = strtolower(end($file_extension));
            if (in_array($file_extension, $permitted_extensions)) {
                if ($file_size <= 1000000000) {
                    return $message = '<p style="color:green;">
                            File is uploaded</p>';
                } else {
                    return $message = '<p style="color:red;">
                            File is too big</p>';
                }
            } else {
                return $message = '<p style="color:red;">
                            Invalid file type</p>';
            }
        } else {
            return $message = '<p style="color:red;">
                    No file selected, please try again</p>';
        }
        if (file_exists($destination_path))
            unlink($destination_path);
            move_uploaded_file($file_tmp_name, $destination_path);
 
    }
        return $message ;
    
    }
   

    function validateEMAIL($EMAIL) {
        if (!filter_var($EMAIL, FILTER_VALIDATE_EMAIL)) {
           return false;
         }
         return true; 
    }
    function checkNumberPhone($phone)
    {
      if(preg_match('/^[0-9]{10}+$/', $phone)) {
        return 1 ; 
         } else {
         return 0 ;
         }
    }
    function protect_data($Email)
    {
        $Email = trim($Email); 
        $Email = htmlspecialchars($Email) ;
        return $Email; 
    }
    function protect_pass($pass)
    {
        $pass = trim($pass); 
        $pass = htmlspecialchars($pass) ;
        return $pass ;
    }
     function connectDB()
    {




        
    $servername = "localhost";
    $username = "root";
    $password = "";
    $database = "mydatabase";
    try {
        // MySQL
        $conn = new PDO("mysql:host=$servername;dbname=$database;TrustServerCertificate=true", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $conn;

    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
        return null;
    }
}
     function getMaxID($nameTable,$NameColumnID)
     {
        $conn = connectDB() ; 
        $sql = "SELECT MAX(".$NameColumnID.") as " .$NameColumnID. " FROM ".$nameTable ;
       
        try{
            $tmts = $conn->prepare( $sql );
            $tmts->execute();
            $result = $tmts->fetchAll();
            // print_r($result ) ;
            if (empty($result)) 
            return $ID = 1 ;
            else
            {
             return $ID = (int)$result[0][$NameColumnID] ;
         }  
     
        }
        catch (PDOException $e)
        {
            echo "Error: ".$e->getMessage() ;
        }
     }
     function foundError_user_pass(
        $emal, $password, &$email_error, $password_error )
     {

        if(empty($emal))
        {
            $email_error =   '<p class ="text-danger">Please enter your email </p>'
             ;
        }
        else if(!validateEMAIL($emal))
        {

           $email_error =   '<p class ="text-danger">  Please enter a valid email </p> ';
        }
        else if(find_email($emal))
        {
            $email_error =   '<p class ="text-danger">  Email already exist </p> ';
        }
        else
        $email_error =  "" ;


    if(empty($password))
      {
         $password_error =   '<p class ="text-danger"> Please enter your password </p>' ;
      }
      else if(!empty($password) && strlen($password) < 8)
      {
          $password_error =   '<p class ="text-danger"> password have more 8 charater </p>' ;
      }
      else 
      $password_error= "" ;
     }
     function find_email($email)
     {
      $conn = null ;
      $conn = connectDB() ;
      try {
         $sql  = "SELECT email FROM Account where email='" .$email. "'"   ; 
         $sttm = $conn->prepare($sql);
         $sttm->execute(); 
         $rs = $sttm->fetchAll();
         if(count($rs) > 0 ) 
         return true ;
         else
         return false ;  
      } catch (PDOException $th) {
         return false ;      ; 
      }
      


     }
   

     
     
?>