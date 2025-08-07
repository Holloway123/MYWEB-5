<?php
    include 'condb.php';

    $id = $_POST['id'];
    $name = $_POST['name'];
    $lastname = $_POST['lastname'];
    $tel = $_POST['tel'];
    $nickname = $_POST['nickname'];
    $age = $_POST['age'];
    $sex = $_POST['sex'];
    $lev = $_POST['lev'];

    $sql = "UPDATE tbmember SET name = '$name', lastname = '$lastname', tel = '$tel' , nickname = '$nickname', age = '$age' , sex = '$sex' , lev = '$lev'  WHERE id = '$id'";
    
    $result = mysqli_query($conn, $sql);

    if ($result) {
        echo "<script>alert('แก้ไขข้อมูลสำเร็จ')</script>";
        echo "<script>window.location='show_member.php'</script>";
    } else {
        echo "<script>alert('เกิดข้อผิดพลาด')</script>";
        echo "Error: " . mysqli_error($conn);
    }

    mysqli_close($conn);
?>
