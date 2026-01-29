<?php
$conn = mysqli_connect("localhost","it67040233118","S4D9R0I1","it67040233118");
mysqli_set_charset($conn,"utf8");
if(!$conn) die("เชื่อมต่อฐานข้อมูลไม่สำเร็จ");

/* ===== บันทึก ===== */
if(isset($_POST['save'])){
    $id = $_POST['id'] ?? '';
    $name_th = $_POST['name_th'];
    $name_en = $_POST['name_en'];
    $description = $_POST['description'];
    $characteristics = $_POST['characteristics'];
    $care = $_POST['care'];
    $visible = isset($_POST['visible']) ? 1 : 0;
    $image_url = $_POST['image_url'];

    $old = '';
    if($id){
        $q = mysqli_query($conn,"SELECT image_url FROM catbreeds WHERE id=$id");
        $r = mysqli_fetch_assoc($q);
        $old = $r['image_url'];
    }

    if(!empty($_FILES['image_file']['name'])){
        if($old && file_exists($old) && strpos($old,'upload/')===0){
            unlink($old);
        }
        $ext = pathinfo($_FILES['image_file']['name'],PATHINFO_EXTENSION);
        $image_url = "upload/".time().rand(1000,9999).".".$ext;
        move_uploaded_file($_FILES['image_file']['tmp_name'],$image_url);
    }

    if($id==''){
        mysqli_query($conn,"INSERT INTO catbreeds
        (name_th,name_en,description,characteristics,care_instructions,image_url,is_visible)
        VALUES
        ('$name_th','$name_en','$description','$characteristics','$care','$image_url',$visible)");
    }else{
        mysqli_query($conn,"UPDATE catbreeds SET
        name_th='$name_th',
        name_en='$name_en',
        description='$description',
        characteristics='$characteristics',
        care_instructions='$care',
        image_url='$image_url',
        is_visible=$visible
        WHERE id=$id");
    }
    header("Location: admin_cat.php"); exit;
}

/* ===== ลบ ===== */
if(isset($_GET['delete'])){
    $id=$_GET['delete'];
    $q=mysqli_query($conn,"SELECT image_url FROM catbreeds WHERE id=$id");
    $r=mysqli_fetch_assoc($q);
    if($r && file_exists($r['image_url']) && strpos($r['image_url'],'upload/')===0){
        unlink($r['image_url']);
    }
    mysqli_query($conn,"DELETE FROM catbreeds WHERE id=$id");
    header("Location: admin_cat.php"); exit;
}

$data = mysqli_query($conn,"SELECT * FROM catbreeds ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>Admin | Cat Breeds</title>

<style>
body{font-family:tahoma;background:#f1f3f6;padding:20px}
.card{background:#fff;padding:20px;border-radius:12px;box-shadow:0 4px 10px rgba(0,0,0,.1)}
table{width:100%;border-collapse:collapse}
th{background:#333;color:#fff;padding:10px}
td{padding:10px;border-bottom:1px solid #ddd}
img{width:70px;height:70px;object-fit:cover;border-radius:8px}
button{padding:10px;border:none;border-radius:6px;cursor:pointer}
.add{background:#007bff;color:#fff;margin-bottom:10px}
.edit{color:#007bff;cursor:pointer}
.del{color:red}

/* modal */
.modal{display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);justify-content:center;align-items:center}
.modal.active{display:flex}
.box{width:420px;background:#fff;padding:20px;border-radius:12px;max-height:90vh;overflow:auto}
.close{float:right;cursor:pointer;font-size:18px}

label{font-weight:bold;margin-top:10px;display:block}
input,textarea{width:100%;padding:8px;margin-top:5px}
.save{background:#28a745;color:#fff;width:100%;margin-top:10px}
</style>
</head>

<body>

<button class="add" onclick="openAdd()">➕ เพิ่มข้อมูล</button>

<div class="card">
<table>
<tr>
<th>รูป</th><th>ชื่อ</th><th>แสดง</th><th>จัดการ</th>
</tr>

<?php while($r=mysqli_fetch_assoc($data)){ ?>
<tr>
<td><img src="<?= $r['image_url'] ?>"></td>
<td><b><?= $r['name_th'] ?></b><br><?= $r['name_en'] ?></td>
<td><?= $r['is_visible']?'✔':'❌' ?></td>
<td>
<span class="edit" onclick='openEdit(<?= json_encode($r) ?>)'>✏ แก้ไข</span> |
<a class="del" href="?delete=<?= $r['id'] ?>" onclick="return confirm('ลบข้อมูล?')">🗑 ลบ</a>
</td>
</tr>
<?php } ?>
</table>
</div>

<!-- Modal -->
<div class="modal" id="modal">
<div class="box">
<span class="close" onclick="closeModal()">✖</span>
<h3>เพิ่ม / แก้ไข สายพันธุ์แมว</h3>

<form method="post" enctype="multipart/form-data" id="f">
<input type="hidden" name="id" id="id">

<label>ชื่อไทย</label>
<input name="name_th" id="name_th" required>

<label>ชื่ออังกฤษ</label>
<input name="name_en" id="name_en">

<label>คำอธิบาย</label>
<textarea name="description" id="description"></textarea>

<label>ลักษณะ</label>
<textarea name="characteristics" id="characteristics"></textarea>

<label>การดูแล</label>
<textarea name="care" id="care"></textarea>

<label>อัปโหลดรูป</label>
<input type="file" name="image_file">

<label>หรือ URL รูป</label>
<input name="image_url" id="image_url">

<label>
<input type="checkbox" name="visible" id="visible" checked> แสดงข้อมูล
</label>

<button class="save" name="save">💾 บันทึก</button>
</form>
</div>
</div>

<script>
function openAdd(){
    document.getElementById("f").reset();
    document.getElementById("id").value='';
    document.getElementById("modal").classList.add("active");
}
function openEdit(d){
    id.value=d.id;
    name_th.value=d.name_th;
    name_en.value=d.name_en;
    description.value=d.description;
    characteristics.value=d.characteristics;
    care.value=d.care_instructions;
    image_url.value=d.image_url;
    visible.checked=d.is_visible==1;
    modal.classList.add("active");
}
function closeModal(){
    modal.classList.remove("active");
}
</script>

</body>
</html>
