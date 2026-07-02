<?php 
mysqli_report(MYSQLI_REPORT_OFF); 

function Connect(){
    // عرفت إعدادات القاعدة داخل مصفوفة
    $database['host'] = 'localhost';
    $database['username'] = 'root';
    $database['password'] = '';
    $database['dbname'] = 'school_db';

    $conn = @mysqli_connect($database['host'], $database['username'], $database['password'], $database['dbname']);
    
    // error handling part 
    if (!$conn){
        die ("Connection failed: ". mysqli_connect_error());
    }
    return $conn;
}

$conn = Connect();
?>




