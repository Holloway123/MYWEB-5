<?php
    include 'condb.php';
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เพิ่มข้อมูลสมาชิก</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: #f8f9fa;">

    <div class="container mt-5">
        <div class="card shadow-lg">
            <div class="card-header bg-dark text-white text-center">
                <h3 class="mb-0">เพิ่มข้อมูลสมาชิก</h3>
            </div>
            <div class="card-body">
                <form method="POST" action="insert_member.php">
                    
                    <div class="mb-3">
                        <label class="form-label">ชื่อสมาชิก</label>
                        <input type="text" class="form-control" name="name" placeholder="กรอกชื่อ">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">นามสกุล</label>
                        <input type="text" class="form-control" name="lastname" placeholder="กรอกนามสกุล">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">เบอร์โทรศัพท์</label>
                        <input type="tel" class="form-control" name="tel" placeholder="กรอกเบอร์โทรศัพท์">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">ชื่อเล่น</label>
                        <input type="text" class="form-control" name="nickname" placeholder="กรอกชื่อเล่น">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">อายุ</label>
                        <input type="number" class="form-control" name="age" placeholder="กรอกอายุ">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">เพศ</label>
                        <select class="form-select" name="sex">
                            <option value="">-- กรุณาเลือกเพศ --</option>
                            <option value="ชาย">ชาย</option>
                            <option value="หญิง">หญิง</option>
                            <option value="อื่น ๆ">อื่น ๆ</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">ที่อยู่</label>
                        <textarea class="form-control" name="lev" rows="3" placeholder="กรอกที่อยู่"></textarea>
                    </div>

                    <div class="d-flex justify-content-between">
                        <input type="submit" value="บันทึกข้อมูล" class="btn btn-success">
                        <a href="show_member.php" class="btn btn-secondary">ยกเลิก</a>
                    </div>

                </form>
            </div>
        </div>
    </div>

</body>
</html>
