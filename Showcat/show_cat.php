<?php
$conn = mysqli_connect("localhost","it67040233118","S4D9R0I1","it67040233118");
mysqli_set_charset($conn,"utf8");
if(!$conn) die("เชื่อมต่อฐานข้อมูลไม่สำเร็จ");

$search = $_GET['search'] ?? '';

$sql = "SELECT * FROM catbreeds 
        WHERE is_visible = 1";

if($search != ''){
    $sql .= " AND (name_th LIKE '%$search%' 
              OR name_en LIKE '%$search%')";
}

$sql .= " ORDER BY id DESC";
$result = mysqli_query($conn,$sql);
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>สายพันธุ์แมว</title>

<style>
body{
    font-family:tahoma;
    background:#f4f6f8;
    margin:0;
}
header{
    text-align:center;
    padding:30px 20px;
}
header h1{
    margin-bottom:15px;
}
.search-box{
    display:flex;
    justify-content:center;
}
.search-box input{
    width:300px;
    padding:10px;
    border-radius:20px 0 0 20px;
    border:1px solid #ccc;
}
.search-box button{
    padding:10px 18px;
    border:none;
    border-radius:0 20px 20px 0;
    background:#0d6efd;
    color:#fff;
    cursor:pointer;
}

.container{
    max-width:1100px;
    margin:auto;
    padding:20px;
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(320px,1fr));
    gap:20px;
}

.card{
    background:#fff;
    border-radius:15px;
    box-shadow:0 6px 15px rgba(0,0,0,.08);
    overflow:hidden;
}

/* กล่องรูป */
.image-box{
    height:260px;
    background:#000;
    display:flex;
    align-items:center;
    justify-content:center;
}
.image-box img{
    max-width:100%;
    max-height:100%;
}

/* เนื้อหา */
.card-body{
    padding:18px;
}
.card-body h2{
    margin:0;
}
.en{
    color:#777;
    margin-bottom:10px;
}
.label{
    font-weight:bold;
    margin-top:10px;
}
footer{
    text-align:center;
    padding:20px;
    color:#666;
}
</style>
</head>

<body>

<header>
    <h1>🐱 สายพันธุ์แมว</h1>
    <form class="search-box" method="get">
        <input type="text" name="search" 
        placeholder="ค้นหาสายพันธุ์แมว..." 
        value="<?= htmlspecialchars($search) ?>">
        <button>🔍</button>
    </form>
</header>

<div class="container">
<?php while($row = mysqli_fetch_assoc($result)){ ?>
    <div class="card">
        <div class="image-box">
            <img src="<?= $row['image_url'] ?>" alt="<?= $row['name_th'] ?>">
        </div>

        <div class="card-body">
            <h2><?= $row['name_th'] ?></h2>
            <div class="en"><?= $row['name_en'] ?></div>

            <div class="label">ลักษณะเด่น</div>
            <div><?= nl2br($row['characteristics']) ?></div>

            <div class="label">การดูแล</div>
            <div><?= nl2br($row['care_instructions']) ?></div>
        </div>
    </div>
<?php } ?>
</div>

<footer>
© ระบบแสดงข้อมูลสายพันธุ์แมว
</footer>

</body>
</html>
