<?php

include '../components/connect.php';

if(isset($_POST['submit'])){

   $id = unique_id();
   $name = $_POST['name'];
   $name = filter_var($name, FILTER_SANITIZE_STRING);
   $profession = $_POST['profession'];
   $profession = filter_var($profession, FILTER_SANITIZE_STRING);
   $email = $_POST['email'];
   $email = filter_var($email, FILTER_SANITIZE_STRING);
   $contact = $_POST['contact'];
   $contact = filter_var($contact, FILTER_SANITIZE_STRING);
   $pass = sha1($_POST['pass']);
   $pass = filter_var($pass, FILTER_SANITIZE_STRING);
   $cpass = sha1($_POST['cpass']);
   $cpass = filter_var($cpass, FILTER_SANITIZE_STRING);

   $image = $_FILES['image']['name'];
   $image = filter_var($image, FILTER_SANITIZE_STRING);
   $ext = pathinfo($image, PATHINFO_EXTENSION);
   $rename = unique_id().'.'.$ext;
   $image_size = $_FILES['image']['size'];
   $image_tmp_name = $_FILES['image']['tmp_name'];
   $image_folder = '../uploaded_files/'.$rename;

   $select_tutor = $conn->prepare("SELECT * FROM `tutors` WHERE email = ?");
   $select_tutor->execute([$email]);
   
   if($select_tutor->rowCount() > 0){
      $message[] = 'email already taken!';
   }else{
      if($pass != $cpass){
         $message[] = 'confirm passowrd not matched!';
      }else{
         $insert_tutor = $conn->prepare("INSERT INTO `tutors`(id, name, profession, email, password, image) VALUES(?,?,?,?,?,?,?)");
         $insert_tutor->execute([$id, $name, $profession, $email, $contact, $cpass, $rename]);
         move_uploaded_file($image_tmp_name, $image_folder);
         $message[] = 'new tutor registered! please login now';
      }
   }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>register</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="../css/admin_style.css">

</head>
<body style="padding-left: 0;">

<?php
if(isset($message)){
   foreach($message as $message){
      echo '
      <div class="message form">
         <span>'.$message.'</span>
         <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
      </div>
      ';
   }
}
?>

<!-- register section starts  -->

<section class="form-container">

   <form class="register" action="" method="post" enctype="multipart/form-data">
      <h3>NEW REGISTRATION</h3>
      <div class="flex">
         <div class="col">
            <p>User Name <span>*</span></p>
            <input type="text" name="name" placeholder="Enter your name" maxlength="50" required class="box">

            <p>Enter your Email <span>*</span></p>
            <input type="email" name="email" placeholder="Enter your Email" maxlength="50" required class="box">

            <p>Enter address of class <span>*</span></p>
            <input type="address" name="address" placeholder="Enter Address"  maxlength="100" required class="box">

            <p>Create Password <span>*</span></p>
            <input type="password" name="pass" placeholder="Enter Minimum 8 digit Password" minlength="8" maxlength="20" required class="box">

         </div>
         <div class="col">
         <p>Select your Profession <span>*</span></p>
            <select name="profession" class="box" required>
               <option value="" disabled selected>-- select your profession</option>
               <option value="Computer Science">Computer Science</option>
               <option value="Ethical Hacker">Ethical Hacker</option>
               <option value="Mechanical">Mechanical</option>
               <option value="Electrical">Electrical</option>
               <option value="Electronics and Telecommunication">Electronics and Telecommunication</option>
               <option value="Civil">Civil</option>
               <option value="Biotechnology">Biotechnology</option>
               <option value="Envournmental">Envournmental</option>
               <option value="Artificial Intelligence">Artificial Intelligence</option>
               <option value="Data Science">Data Science</option>
               <option value="MBA">MBA</option>
            </select>

            <p>Enter Contact No. <span>*</span></p>
            <input type="tel" id="contact" name="contact" placeholder="Enter Contact No." pattern="[0-9]{10}" title="Phone number must be exactly 10 digits" minlength="10" maxlength="10" required class="box">
            <script>
               const contactInput = document.getElementById('contact');
               contactInput.addEventListener('input', () => {
                  // Remove any non-numeric characters
                  contactInput.value = contactInput.value.replace(/[^0-9]/g, '');
               });
            </script>
            
            <p>Select your photo <span>*</span></p>
            <input type="file" name="image" accept="image/*" required class="box">

            <p>Please! Confirm your password <span>*</span></p>
            <input type="password" name="cpass" placeholder="Confirm your Password" maxlength="20" required class="box">
            
         </div>
      </div>
      <p class="link">Already have an account? <a href="login.php">login now</a></p>
      <input type="submit" name="submit" value="register now" class="btn">
   </form>

</section>

<!-- registe section ends -->












<script>

let darkMode = localStorage.getItem('dark-mode');
let body = document.body;

const enabelDarkMode = () =>{
   body.classList.add('dark');
   localStorage.setItem('dark-mode', 'enabled');
}

const disableDarkMode = () =>{
   body.classList.remove('dark');
   localStorage.setItem('dark-mode', 'disabled');
}

if(darkMode === 'enabled'){
   enabelDarkMode();
}else{
   disableDarkMode();
}

</script>
   
</body>
</html>