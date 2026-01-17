<!DOCTYPE html>
  <html>
    <head>
        <title>test</title>        
        <link rel="stylesheet" href="styles.css"> 
        <script src="javascript.js"> </script>       
    </head>
  <body>
  <h1>        
       <p class="hype">CONTACT US </p>        

     </h1>
     <?php

      $servername = "localhost";
      $username = "root";
      $password = "";
      $dbname = "test";

      // Create connection
      $conn = new mysqli($servername, $username, $password,$dbname);

      // Check connection
      if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
      }
      //echo "Connected successfully";

     class A{
        function __construct(){
          
        }
        static function age($age){
          echo $age."age is just a number";
        }
     }

     //A::age(20);

     class B extends A{
      function gender(){
        echo "gender revealed";
      }
     }

     $person_age = new A();
     //echo $person_age->age(20);
     //echo $person_age->age(30);

     if(isset($_POST['submit'])){
      $name = $_POST['name'];
      $email = $_POST['email'];
      $sql = "INSERT INTO sample (name, email)
VALUES ('.$name.', '.$email.')";
      if (!mysqli_query($conn,$sql))
      {
      die('Error: ' . mysqli_error($con));
      }
    echo "1 record added";
      //echo $name;
      //echo $email;
     }
     ?>
 <section class="form">    
<form name="contact" class="form_class" method="post" action="" enctype="multipart/form-data">
  Name:<input type="text" class="name" placeholder="name" name="name" required></br>
  Email ID:<input type="email" class="email" name="email" placeholder="email" required></br>
  Gender:<input type="radio" class="gender" name="m">Male<input type="radio" class="gender" name="f" >Female</br>
  Mobile: <input type="number" class="number" name="" placeholder="mobile" required></br>
  <input type="submit" name="submit" value="submit">
</form>
</section>
  </body>
  </html>

  

  


