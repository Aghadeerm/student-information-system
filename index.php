<?php
include 'config.php';
$conn = Connect();


$sql = "SELECT * FROM students";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <title>Main Page</title>
</head>
<body>
    <div class="navbar">Student Information System (SIS)</div>
     <a href="manage_student.php" id="add_student_btu" >Add new Student</a>
    <div class="table_container">
    <table id="students_table">
        <thead>
            <tr> <th>ID</th> <th>Full Name</th> <th>Email</th> <th>Grade</th>   <th>Registration Date</th> <th>Edit Student data</th></tr>
        </thead>
        
        <tbody>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['full_name']; ?></td>
                <td><?php echo $row['email']; ?></td>
                <td><?php echo $row['grade']; ?></td>
                <td><?php echo $row['registration_date']; ?></td>
                <td>
                    <a href="manage_student.php?id=<?php echo $row['id']; ?>" class="edit_btn">
                        <i class="fa-regular fa-pen-to-square"></i>
                    </a>
                    <a href="delete.php?id=<?php echo $row['id']; ?>" class="delete_student_btn" onclick="return confirm('Are you sure about deleting the student\'s data?')">
                        <i class="fa-solid fa-trash"></i>
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table> 
    </div>
    
    <?php if (isset($_GET['msg'])){
        echo '<div class="alert_msg">'.htmlspecialchars($_GET['msg']).'</div>';
    }?>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script> 
        $(document).ready(function(){
            $('#students_table').DataTable()});
        if ($('.alert_msg').length > 0){ 
          setTimeout(() => {
            $('.alert_msg').fadeOut('slow');
            window.history.replaceState({}, document.title, window.location.pathname);
          }, 4000); }   
    </script>
 
</body>
</html>