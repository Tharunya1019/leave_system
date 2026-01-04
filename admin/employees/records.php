<?php
// Flash success message
if($_settings->chk_flashdata('success')):
?>
<script>
    alert_toast("<?php echo $_settings->flashdata('success') ?>",'success')
</script>
<?php endif; ?>

<?php
// ===================== FETCH EMPLOYEE DATA =====================
if(isset($_GET['id']) && $_GET['id'] > 0){

    $user_qry = $conn->query("SELECT * FROM users WHERE id = '{$_GET['id']}'");

    if($user_qry->num_rows > 0){
        foreach($user_qry->fetch_assoc() as $k => $v){
            $$k = $v;
        }
    }

    // Full name
    $name = ucwords($lastname . ', ' . $firstname . ' ' . $middlename);

    // Employee meta data
    $meta_qry = $conn->query("SELECT * FROM employee_meta WHERE user_id = '{$_GET['id']}'");
    while($row = $meta_qry->fetch_assoc()){
        ${$row['meta_field']} = $row['meta_value'];
    }
}

// ===================== DEPARTMENT & DESIGNATION =====================
$dept_arr = [];
$desg_arr = [];

// Departments
$department_qry = $conn->query("SELECT id, name FROM department_list");
while($row = $department_qry->fetch_assoc()){
    $dept_arr[$row['id']] = $row['name'];
}

// Designations
$designation_qry = $conn->query("SELECT id, name FROM designation_list");
while($row = $designation_qry->fetch_assoc()){
    $desg_arr[$row['id']] = $row['name'];
}

// Safe values
$department_name  = isset($department_id) && isset($dept_arr[$department_id]) 
                    ? $dept_arr[$department_id] 
                    : 'N/A';

$designation_name = isset($designation_id) && isset($desg_arr[$designation_id]) 
                    ? $desg_arr[$designation_id] 
                    : 'N/A';
?>

<?php if(isMobileDevice()): ?>
<style>
.info-table td{
    display:block !important;
    width:100% !important;
}
</style>
<?php endif; ?>

<div class="card">
<div class="card-body">

<div class="w-100 d-flex justify-content-end mb-3">
<?php if($_settings->userdata('type') != 3): ?>
<a href="?page=employees/manage_employee&id=<?php echo $id ?>" class="btn btn-primary btn-flat">
    <span class="fas fa-edit"></span> Edit Employee
</a>
<?php endif; ?>

<a href="javascript:void(0)" class="btn btn-success btn-flat ml-3" id="print">
    <span class="fas fa-print"></span> Print
</a>
</div>

<div id="print_out">
<table class="table info-table">
<tr>
<td width="20%">
<div class="w-100 d-flex justify-content-center">
    <img src="<?php echo validate_image($avatar) ?>" class="img-thumbnail">
</div>
</td>

<td width="80%">
<div class="d-flex">
<label>Employee ID:</label>
<p class="border-bottom w-100 ml-2"><b><?php echo $employee_id ?></b></p>
</div>

<div class="d-flex">
<label>Name:</label>
<p class="border-bottom w-100 ml-2"><b><?php echo $name ?></b></p>
</div>

<div class="row">
<div class="col-6 d-flex">
<label>DOB:</label>
<p class="border-bottom w-100 ml-2">
<b><?php echo date("M d, Y", strtotime($dob)) ?></b>
</p>
</div>

<div class="col-6 d-flex">
<label>Contact:</label>
<p class="border-bottom w-100 ml-2"><b><?php echo $contact ?></b></p>
</div>
</div>

<div class="d-flex">
<label>Address:</label>
<p class="border-bottom w-100 ml-2"><b><?php echo $address ?></b></p>
</div>

<div class="row">
<div class="col-6 d-flex">
<label>Department:</label>
<p class="border-bottom w-100 ml-2"><b><?php echo $department_name ?></b></p>
</div>

<div class="col-6 d-flex">
<label>Designation:</label>
<p class="border-bottom w-100 ml-2"><b><?php echo $designation_name ?></b></p>
</div>
</div>

</td>
</tr>
</table>

<hr>

<div class="row">

<!-- ===================== LEAVE CREDITS ===================== -->
<div class="col-md-4">
<div class="callout border-0">

<?php if($_settings->userdata('type') != 3): ?>
<button class="btn btn-sm btn-default float-right" id="manage_leave">
    <span class="fa fa-cog"></span>
</button>
<?php endif; ?>

<h5>Leave Credits</h5>

<table class="table table-hover">
<thead>
<tr>
<th>Type</th>
<th>Allowable</th>
<th>Available</th>
</tr>
</thead>
<tbody>

<?php
if(!empty($leave_type_ids)):

$leave_type_credits = json_decode($leave_type_credits ?? '[]', true);

$lt = $conn->query("SELECT * FROM leave_types WHERE id IN ({$leave_type_ids})");

while($row = $lt->fetch_assoc()):

$used = $conn->query("
    SELECT SUM(leave_days) total 
    FROM leave_applications 
    WHERE user_id='$id' 
    AND status=1 
    AND YEAR(date_start)='".date('Y')."' 
    AND leave_type_id='{$row['id']}'
")->fetch_array()['total'] ?? 0;

$allowed   = $leave_type_credits[$row['id']] ?? 0;
$available = $allowed - $used;
?>

<tr>
<td><?php echo $row['code'] ?></td>
<td><?php echo $allowed ?></td>
<td><?php echo number_format($available,1) ?></td>
</tr>

<?php endwhile; endif; ?>

</tbody>
</table>
</div>
</div>

<!-- ===================== LEAVE RECORDS ===================== -->
<div class="col-md-8">
<div class="callout border-0">
<h5>Records</h5>

<table class="table table-striped">
<thead>
<tr>
<th>Leave Type</th>
<th>Date</th>
<th>Days</th>
<th>Remarks</th>
</tr>
</thead>
<tbody>

<?php
$la = $conn->query("
SELECT l.*, lt.code, lt.name 
FROM leave_applications l
INNER JOIN leave_types lt ON l.leave_type_id = lt.id
WHERE l.status = 1 AND l.user_id = '$id'
");

while($row = $la->fetch_assoc()):
?>

<tr>
<td><?php echo $row['code'].' - '.$row['name'] ?></td>
<td>
<?php
echo ($row['date_start'] == $row['date_end'])
    ? date("Y-m-d", strtotime($row['date_start']))
    : date("Y-m-d", strtotime($row['date_start'])) . ' - ' . date("Y-m-d", strtotime($row['date_end']));
?>
</td>
<td><?php echo $row['leave_days'] ?></td>
<td><small><i><?php echo $row['reason'] ?></i></small></td>
</tr>

<?php endwhile; ?>

</tbody>
</table>
</div>
</div>

</div>
</div>
</div>
</div>

<script>
$('#manage_leave').click(function(){
    uni_modal(
        'Manage Leave',
        'employees/manage_leave_type.php?id=<?php echo $id ?>'
    );
});
</script>
