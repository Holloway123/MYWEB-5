<?php
    include 'condb.php';

    $name = $_POST['name'];
    $lastname = $_POST['lastname'];
    $tel = $_POST['tel'];
    $nickname = $_POST['nickname'];
    $age = $_POST['age'];
    $sex = $_POST['sex'];
    $lev = $_POST['lev'];

    $name = mysqli_real_escape_string($conn, $name);
    $lastname = mysqli_real_escape_string($conn, $lastname);
    $tel = mysqli_real_escape_string($conn, $tel);
    $nickname = mysqli_real_escape_string($conn, $nickname);
    $age = mysqli_real_escape_string($conn, $age);
    $sex = mysqli_real_escape_string($conn, $sex);
    $lev = mysqli_real_escape_string($conn, $lev);

    $sql = "INSERT INTO tbmember (name, lastname, tel, nickname, age, sex, lev)
            VALUES ('$name', '$lastname', '$tel', '$nickname', '$age', '$sex', '$lev')";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        echo "<script>alert('บันทึกข้อมูลสำเร็จ')</script>";
        echo "<script>window.location='show_member.php'</script>";
    } else {
        echo "<script>alert('บันทึกข้อมูลไม่สำเร็จ')</script>";
        echo "Error: " . mysqli_error($conn);
    }

    mysqli_close($conn);
?>
