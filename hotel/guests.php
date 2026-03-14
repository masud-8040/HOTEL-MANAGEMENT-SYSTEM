<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
// page logic continues...

// Handle AJAX real-time checks
if(isset($_POST['ajax_check'])){
    $field = $_POST['field'] ?? '';
    $value = $_POST['value'] ?? '';
    $guest_id = (int)($_POST['guest_id'] ?? 0);
    $response = ['exists'=>false,'message'=>''];

    if($field=='id_number'){
        $query = "SELECT * FROM guests WHERE id_number='{$value}'".($guest_id?" AND guest_id!=$guest_id":"");
        if($connection->query($query)->num_rows>0) $response=['exists'=>true,'message'=>'ID Number already exists!'];
    } elseif($field=='phone'){
        $query = "SELECT * FROM guests WHERE phone='{$value}'".($guest_id?" AND guest_id!=$guest_id":"");
        if($connection->query($query)->num_rows>0) $response=['exists'=>true,'message'=>'Phone already exists!'];
    } elseif($field=='email'){
        $query = "SELECT * FROM guests WHERE email='{$value}'".($guest_id?" AND guest_id!=$guest_id":"");
        if($connection->query($query)->num_rows>0) $response=['exists'=>true,'message'=>'Email already exists!'];
    } elseif($field=='name_combo'){
        list($first,$last)=explode('|',$value);
        $query="SELECT * FROM guests WHERE first_name='{$first}' AND last_name='{$last}'".($guest_id?" AND guest_id!=$guest_id":"");
        if($connection->query($query)->num_rows>0) $response=['exists'=>true,'message'=>'This first & last name combination already exists!'];
    }

    echo json_encode($response);
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['ajax_check'])) {

    $action     = $_POST['action'] ?? null;
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name  = trim($_POST['last_name'] ?? '');
    $gender     = $_POST['gender'] ?? '';
    $phone      = trim($_POST['phone'] ?? '');
    $email      = trim($_POST['email'] ?? '');
    $id_number  = trim($_POST['id_number'] ?? '');
    $address    = trim($_POST['address'] ?? '');
    $guest_id   = (int)($_POST['guest_id'] ?? 0);

    if($action === 'add' || $action === 'update') {

        $error = [];

        $id_query = "SELECT * FROM guests WHERE id_number='{$id_number}'" . ($action==='update'?" AND guest_id != $guest_id":"");
        if($connection->query($id_query)->num_rows>0) $error['id_number']="ID Number already exists!";

        $name_query = "SELECT * FROM guests WHERE first_name='{$first_name}' AND last_name='{$last_name}'" . ($action==='update'?" AND guest_id != $guest_id":"");
        if($connection->query($name_query)->num_rows>0) $error['name']="This first & last name combination already exists!";

        $phone_query = "SELECT * FROM guests WHERE phone='{$phone}'" . ($action==='update'?" AND guest_id != $guest_id":"");
        if($connection->query($phone_query)->num_rows>0) $error['phone']="Phone number already exists!";

        $email_query = "SELECT * FROM guests WHERE email='{$email}'" . ($action==='update'?" AND guest_id != $guest_id":"");
        if($connection->query($email_query)->num_rows>0) $error['email']="Email already exists!";

        if(empty($error)){
            if($action==='add'){
                $stmt = $connection->prepare("INSERT INTO guests (first_name,last_name,gender,phone,email,id_number,address,created_at) VALUES (?,?,?,?,?,?,?,NOW())");
                $stmt->bind_param("sssssss",$first_name,$last_name,$gender,$phone,$email,$id_number,$address);
                $stmt->execute();
                // Redirect to dashboard after add
                header("Location: index.php");
                exit;
            } elseif($action==='update'){
                $stmt = $connection->prepare("UPDATE guests SET first_name=?, last_name=?, gender=?, phone=?, email=?, id_number=?, address=? WHERE guest_id=?");
                $stmt->bind_param("sssssssi",$first_name,$last_name,$gender,$phone,$email,$id_number,$address,$guest_id);
                $stmt->execute();
                header("Location: guests.php");
                exit;
            }
        }
    }

    if($action==='delete'){
        $connection->query("DELETE FROM guests WHERE guest_id=$guest_id");
        header("Location: guests.php");
        exit;
    }
}

// Handle edit mode
$edit_id = (int)($_GET['edit'] ?? 0);
$guest_to_edit = null;
if($edit_id){
    $guest_to_edit = $connection->query("SELECT * FROM guests WHERE guest_id=$edit_id")->fetch_assoc();
}

// Fetch all guests
$guests = $connection->query("SELECT * FROM guests");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Guests Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <style>
        body { background: #f0f2f5; font-family: 'Segoe UI', sans-serif; }
        .sidebar { width: 220px; position: fixed; top:0; left:0; height:100%; background:#343a40; color:#fff; padding-top:1rem; }
        .sidebar a { display:block; color:#fff; padding:0.75rem 1rem; text-decoration:none; margin-bottom:0.25rem; border-radius:5px; }
        .sidebar a:hover { background:#495057; }
        .content { margin-left:230px; padding:1rem; }
        .invalid-field { border-color: red !important; }
        .error-msg { color: red; font-size: 0.9em; }
    </style>
</head>
<body>
<?php require 'sidebar.php'; ?>
<div class="container mt-4">
    <main class="content">
</div>

</body>

<div class="content">
<h1 class="mb-4 text-center">Guests Management</h1>

<!-- Error Alert -->
<?php if(!empty($error)): ?>
    <div class="alert alert-danger">
        <?php foreach($error as $err) echo $err."<br>"; ?>
    </div>
<?php endif; ?>

<!-- Add/Edit Guest Form -->
<div class="card mb-4 p-3">
    <h4><?= $guest_to_edit?'Edit Guest: '.$guest_to_edit['first_name'].' '.$guest_to_edit['last_name']:'Add New Guest' ?></h4>
    <form method="POST" class="row g-3" id="guestForm">
        <input type="hidden" name="action" value="<?= $guest_to_edit?'update':'add' ?>">
        <input type="hidden" name="guest_id" value="<?= $guest_to_edit['guest_id'] ?? '' ?>">

        <div class="col-md-3">
            <input class="form-control check-input" name="first_name" placeholder="First Name" value="<?= $guest_to_edit['first_name'] ?? '' ?>" required>
        </div>
        <div class="col-md-3">
            <input class="form-control check-input" name="last_name" placeholder="Last Name" value="<?= $guest_to_edit['last_name'] ?? '' ?>" required>
            <div class="error-msg" id="name_error"></div>
        </div>
        <div class="col-md-2">
            <select class="form-select" name="gender" required>
                <option value="">Gender</option>
                <option value="Male" <?= isset($guest_to_edit['gender'])&&$guest_to_edit['gender']=='Male'?'selected':'' ?>>Male</option>
                <option value="Female" <?= isset($guest_to_edit['gender'])&&$guest_to_edit['gender']=='Female'?'selected':'' ?>>Female</option>
            </select>
        </div>
        <div class="col-md-2">
            <input class="form-control check-input" name="phone" placeholder="Phone" value="<?= $guest_to_edit['phone'] ?? '' ?>" required>
            <div class="error-msg" id="phone_error"></div>
        </div>
        <div class="col-md-2">
            <input class="form-control check-input" name="email" placeholder="Email" value="<?= $guest_to_edit['email'] ?? '' ?>">
            <div class="error-msg" id="email_error"></div>
        </div>
        <div class="col-md-4">
            <input class="form-control check-input" name="id_number" placeholder="ID Number" value="<?= $guest_to_edit['id_number'] ?? '' ?>">
            <div class="error-msg" id="id_error"></div>
        </div>
        <div class="col-md-8">
            <input class="form-control" name="address" placeholder="Address" value="<?= $guest_to_edit['address'] ?? '' ?>">
        </div>
        <div class="col-md-12">
            <button class="btn btn-primary" type="submit" id="submitBtn"><?= $guest_to_edit?'Save Changes':'Add Guest' ?></button>
            <?php if($guest_to_edit): ?>
                <a href="guests.php" class="btn btn-secondary">Cancel</a>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- Guests Table -->
<div class="card p-3">
    <h4>All Guests</h4>
    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Gender</th>
                <th>Phone</th>
                <th>Email</th>
                <th>ID Number</th>
                <th>Address</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php while($guest = $guests->fetch_assoc()): ?>
            <tr>
                <td><?= $guest['first_name'] ?></td>
                <td><?= $guest['last_name'] ?></td>
                <td><?= $guest['gender'] ?></td>
                <td><?= $guest['phone'] ?></td>
                <td><?= $guest['email'] ?></td>
                <td><?= $guest['id_number'] ?></td>
                <td><?= $guest['address'] ?></td>
                <td class="text-center">
                    <a href="guests.php?edit=<?= $guest['guest_id'] ?>" class="btn btn-warning btn-sm mb-1">Edit</a>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="guest_id" value="<?= $guest['guest_id'] ?>">
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this guest?')">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<script>
$(document).ready(function(){
    function checkField(field,value,id=0){
        return $.ajax({
            type:'POST',
            data:{ajax_check:1,field:field,value:value,guest_id:id},
            dataType:'json'
        });
    }

    function validateForm(){
        let id = $('input[name=guest_id]').val() || 0;
        let submitBtn = $('#submitBtn');
        submitBtn.prop('disabled',false).removeClass('btn-secondary').addClass('btn-primary');

        let first = $('input[name=first_name]').val();
        let last = $('input[name=last_name]').val();
        let name_field = $('input[name=last_name]');

        checkField('name_combo',first+'|'+last,id).done(function(res){
            if(res.exists){
                $('#name_error').text(res.message);
                name_field.addClass('invalid-field');
                submitBtn.prop('disabled',true).removeClass('btn-primary').addClass('btn-secondary');
            } else {
                $('#name_error').text('');
                name_field.removeClass('invalid-field');
            }
        });

        ['phone','email','id_number'].forEach(function(f){
            let field = $('input[name='+f+']');
            checkField(f,field.val(),id).done(function(res){
                if(res.exists){
                    $('#'+f+'_error').text(res.message);
                    field.addClass('invalid-field');
                    submitBtn.prop('disabled',true).removeClass('btn-primary').addClass('btn-secondary');
                } else {
                    $('#'+f+'_error').text('');
                    field.removeClass('invalid-field');
                }
            });
        });
    }

    $('.check-input').on('keyup change',validateForm);
});
</script>

</div>
</body>
</html>
