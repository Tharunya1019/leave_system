<?php if($_settings->chk_flashdata('success')): ?>
<script>
	alert_toast("<?php echo $_settings->flashdata('success') ?>",'success')
</script>
<?php endif;?>

<?php 
$meta_qry = $conn->query("SELECT * FROM employee_meta 
    WHERE user_id = '{$_settings->userdata('id')}' 
    AND meta_field = 'approver'");
$is_approver = ($meta_qry->num_rows > 0 && $meta_qry->fetch_array()['meta_value'] == 'on');
?>

<style>
/* ================= FIXES ================= */

.table-container-leave,
.table-responsive,
.table-leave,
.table-leave tbody,
.table-leave tr,
.table-leave td {
    overflow: visible !important;
}

/* REMOVE transform (causes blur + z-index bug) */
.table-leave tbody tr:hover {
    background: #f8f9ff !important;
    transform: none !important;
    box-shadow: inset 0 0 0 1px rgba(102, 126, 234, 0.2);
}

/* Dropdown always above table */
.dropdown-menu-leave {
    z-index: 99999 !important;
    position: absolute !important;
}

/* Prevent blur */
.action-btn-leave {
    transform: none !important;
    filter: none !important;
}

/* ================= UI ================= */

.leave-card {
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    border: none;
}

.card-header-leave {
    background: linear-gradient(135deg,#667eea,#764ba2);
    color: white;
    padding: 1.5rem;
}

.btn-create-leave {
    background: white;
    color: #667eea;
    border-radius: 8px;
    font-weight: 600;
}

.table-leave thead th {
    background: #f8f9fa;
    font-size: .75rem;
    text-transform: uppercase;
}

.badge-number-leave {
    background: linear-gradient(135deg,#667eea,#764ba2);
    color: white;
    width: 32px;
    height: 32px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:8px;
    font-weight:600;
}

.status-badge {
    padding:.5rem 1rem;
    border-radius:20px;
    color:white;
    font-size:.8rem;
    font-weight:600;
}

.status-approved { background:#28a745; }
.status-denied { background:#dc3545; }
.status-cancelled { background:#dc3545; }
.status-pending { background:#007bff; }

.dropdown-item-leave:hover {
    background:#f0f4ff;
    color:#667eea;
}
</style>

<div class="card leave-card">
	<div class="card-header card-header-leave d-flex justify-content-between align-items-center">
		<h3 class="mb-0"><i class="fas fa-calendar-alt mr-2"></i>Leave Applications</h3>
		<a href="?page=leave_applications/manage_application" class="btn btn-create-leave">
			<i class="fas fa-plus mr-1"></i>New Application
		</a>
	</div>

	<div class="card-body">
		<div class="table-container-leave">
			<table class="table table-leave table-hover">
				<thead>
					<tr>
						<th class="text-center">#</th>
						<?php if($_settings->userdata('type') != 3): ?>
						<th>Employee</th>
						<?php endif; ?>
						<th>Leave Type</th>
						<th class="text-center">Days</th>
						<th class="text-center">Status</th>
						<th class="text-center">Action</th>
					</tr>
				</thead>
				<tbody>
				<?php
				$i=1;
				$where = ($_settings->userdata('type') == 3) 
                    ? "AND u.id='{$_settings->userdata('id')}'" 
                    : "";

				$qry = $conn->query("
                    SELECT l.*, 
                    CONCAT(u.lastname,', ',u.firstname,' ',u.middlename) name,
                    lt.code, lt.name lname
                    FROM leave_applications l
                    JOIN users u ON l.user_id=u.id
                    JOIN leave_types lt ON lt.id=l.leave_type_id
                    WHERE (YEAR(l.date_start)=YEAR(CURDATE()) 
                    OR YEAR(l.date_end)=YEAR(CURDATE()))
                    $where
                    ORDER BY FIELD(l.status,0,1,2,3), l.date_created DESC
                ");

				while($row=$qry->fetch_assoc()):
				?>
				<tr>
					<td class="text-center">
						<div class="badge-number-leave"><?php echo $i++; ?></div>
					</td>

					<?php if($_settings->userdata('type') != 3): ?>
					<td><?php echo $row['name']; ?></td>
					<?php endif; ?>

					<td><?php echo $row['code'].' - '.$row['lname']; ?></td>

					<td class="text-center"><?php echo $row['leave_days']; ?></td>

					<td class="text-center">
						<?php if($row['status']==1): ?>
							<span class="status-badge status-approved">Approved</span>
						<?php elseif($row['status']==2): ?>
							<span class="status-badge status-denied">Denied</span>
						<?php elseif($row['status']==3): ?>
							<span class="status-badge status-cancelled">Cancelled</span>
						<?php else: ?>
							<span class="status-badge status-pending">Pending</span>
						<?php endif; ?>
					</td>

					<td class="text-center">
						<div class="dropdown">
							<button class="btn action-btn-leave btn-sm dropdown-toggle" data-toggle="dropdown">
								Actions
							</button>
							<div class="dropdown-menu dropdown-menu-leave dropdown-menu-right">
								<a class="dropdown-item dropdown-item-leave view_application" data-id="<?php echo $row['id'] ?>">
									<i class="fa fa-eye"></i> View
								</a>
								<?php if($_settings->userdata('type') != 3): ?>
								<a class="dropdown-item dropdown-item-leave update_status" data-id="<?php echo $row['id'] ?>">
									<i class="fa fa-check"></i> Update Status
								</a>
								<?php endif; ?>
								<a class="dropdown-item dropdown-item-leave" href="?page=leave_applications/manage_application&id=<?php echo $row['id'] ?>">
									<i class="fa fa-edit"></i> Edit
								</a>
								<a class="dropdown-item dropdown-item-leave delete_data" data-id="<?php echo $row['id'] ?>">
									<i class="fa fa-trash"></i> Delete
								</a>
							</div>
						</div>
					</td>
				</tr>
				<?php endwhile; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>

<script>
$('.delete_data').click(function(){
	_conf("Delete this leave application?","delete_leave_application",[$(this).data('id')])
})
$('.view_application').click(function(){
	uni_modal("Leave Details","leave_applications/view_application.php?id="+$(this).data('id'))
})
$('.update_status').click(function(){
	uni_modal("Update Status","leave_applications/update_status.php?id="+$(this).data('id'))
})
</script>
