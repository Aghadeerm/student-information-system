<?php
include 'config.php';
$conn = Connect();

 $id ="";
 $full_name ="";
 $email ="";
 $grade ="";
 $page_title = "";
 
 if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $page_title = "Edit Student Data ";

    $stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
    $stmt->bind_param("i",$id);
    $stmt->execute();
    $result = $stmt->get_result();
    $student = $result->fetch_assoc();

    
    if($student){
      $full_name =$student['full_name'];
      $email =$student['email'];
      $grade =$student['grade'];
    }}


if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $full_name =$_POST['full_name'];
    $email =$_POST['email'];
    $grade =$_POST['grade'];
    $student_id = $_POST['id'];
    // Validation 
    if(empty($full_name) || empty($email) || $grade===""){
        $error_msg = "Please fill in all fields.";
    }
    elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $error_msg = "Invalid email format."; 
    }
    elseif(!is_numeric($grade) || $grade < 0 || $grade > 100){
        $error_msg = "Grade must be number between 0 and 100.";
    }
    else {
        if(!empty($student_id)){
        // في حالة ال Update
        $stmt = $conn->prepare("UPDATE students SET full_name=?, email=?, grade=? WHERE id=?");
        $stmt->bind_param("ssdi", $full_name, $email, $grade, $student_id);
        $msg = "Student data updated successfully.";
        } else {
          $stmt = $conn->prepare("INSERT INTO students (full_name, email, grade) VALUES (?, ?, ?)");
          $stmt->bind_param("ssd", $full_name, $email, $grade);
          $msg = "The new student added successfully.";
        }

       if($stmt->execute()){
        header("Location: index.php?msg=" . urlencode($msg));
        exit();
       } else {
          if($conn->errno == 1062){ // بفحص إذا الإيميل موجود من قبل عن طريق رقم الخطأ الخاص في هاي العملية 
            $error_msg = "Sorry! This is email already exists. Please try another one.";
          }else {
        echo "Error: " . $stmt->error;
        exit();
          }
       }
  }  
}    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Manage Page</title>
</head>
<body>
    <div class="navbar">Student Information System (SIS)</div>
    <div class="form_container">
        <h2><?php echo $id ? "Edit Student Data" : "Add New Student"; ?></h2> 
        <?php 
         $error_msg = !empty($error_msg) ? $error_msg : (isset($_GET['error']) ? $_GET['error'] : '');
         if ($error_msg) {
            echo '<div class="error">' .$error_msg .'</div>';}
        ?>

      <form method="POST" novalidate>
        <input type="hidden" name="id" value="<?php echo $id; ?>">
      
        <label for="full_name">👤 Full Name:</label>
        <input type="text" id="full_name" name="full_name" 
               value="<?php echo isset($_POST['full_name']) ? $_POST['full_name'] : $full_name; ?>" required><br><br>
      
        <label for="email">✉️ Email:</label>
        <input type="email" id="email" name="email"
               value="<?php echo isset($_POST['email']) ? $_POST['email'] : $email; ?>" required><br><br>
      
        <label for="grade">📊 Grade:</label>
        <input type="text" id="grade" name="grade" 
               value="<?php echo isset($_POST['grade']) ? $_POST['grade'] : $grade; ?>" required><br><br>
        <input type="submit" value="<?php echo $page_title ? "Update Student" : "Add Student"; ?>">
        <div class="form_footer">
            <a href="index.php">← Back to Students List</a>
        </div>
      </form>
    </div> 
</body>
</html>