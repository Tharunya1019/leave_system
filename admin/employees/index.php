<?php if($_settings->chk_flashdata('success')): ?>
<script>
	alert_toast("<?php echo $_settings->flashdata('success') ?>",'success')
</script>
<?php endif;?>

<style>
    .img-avatar{
        width: 50px;
        height: 50px;
        object-fit: cover;
        object-position: center center;
        border-radius: 50%;
        border: 3px solid #f0f0f0;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    .employee-card {
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        border: none;
        overflow: hidden;
    }
    
    .card-header-modern {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 1.5rem;
        border: none;
    }
    
    .card-header-modern h3 {
        margin: 0;
        font-weight: 600;
        font-size: 1.5rem;
    }
    
    .btn-create-new {
        background: white;
        color: #667eea;
        border: none;
        padding: 0.6rem 1.2rem;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    .btn-create-new:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        color: #667eea;
    }
    
    .table-modern {
        border-collapse: separate;
        border-spacing: 0;
    }
    
    .table-modern thead th {
        background: #f8f9fa;
        color: #495057;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
        padding: 1rem;
        border: none;
        position: sticky;
        top: 0;
        z-index: 10;
    }
    
    .table-modern tbody tr {
        background: white;
        transition: all 0.2s ease;
        border-bottom: 1px solid #f0f0f0;
    }
    
    .table-modern tbody tr:hover {
        background: #f8f9ff;
        transform: scale(1.01);
        box-shadow: 0 2px 8px rgba(102, 126, 234, 0.1);
    }
    
    .table-modern tbody td {
        padding: 1rem;
        vertical-align: middle;
        border: none;
    }
    
    .employee-name {
        font-weight: 600;
        color: #2d3748;
        font-size: 1rem;
    }
    
    .employee-id {
        color: #667eea;
        font-weight: 600;
        font-family: 'Courier New', monospace;
        background: #f0f4ff;
        padding: 0.25rem 0.75rem;
        border-radius: 6px;
        display: inline-block;
    }
    
    .detail-label {
        color: #718096;
        font-size: 0.875rem;
        font-weight: 600;
    }
    
    .detail-value {
        color: #2d3748;
        font-size: 0.875rem;
    }
    
    .action-btn {
        background: white;
        border: 2px solid #e2e8f0;
        color: #667eea;
        border-radius: 8px;
        padding: 0.5rem 1rem;
        font-weight: 600;
        transition: all 0.2s ease;
    }
    
    .action-btn:hover {
        background: #667eea;
        color: white;
        border-color: #667eea;
    }
    
    .dropdown-menu-modern {
        border: none;
        border-radius: 10px;
        box-shadow: 0 4px 16px rgba(0,0,0,0.15);
        padding: 0.5rem 0;
    }
    
    .dropdown-item-modern {
        padding: 0.75rem 1.25rem;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    
    .dropdown-item-modern:hover {
        background: #f0f4ff;
        color: #667eea;
        padding-left: 1.5rem;
    }
    
    .badge-number {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.875rem;
    }
    
    .card-body-modern {
        padding: 1.5rem;
        background: #fafafa;
    }
    
    .table-container {
        background: white;
        border-radius: 10px;
        padding: 1rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }
</style>

<div class="card employee-card">
	<div class="card-header card-header-modern">
		<div class="d-flex justify-content-between align-items-center">
			<h3 class="card-title mb-0">
				<i class="fas fa-users mr-2"></i>Employee Directory
			</h3>
			<a href="?page=employees/manage_employee" class="btn btn-create-new">
				<i class="fas fa-plus mr-2"></i>Add Employee
			</a>
		</div>
	</div>
	<div class="card-body card-body-modern">
		<div class="container-fluid">
			<div class="table-container">
				<table class="table table-modern table-hover">
					<colgroup>
						<col width="8%">
						<col width="12%">
						<col width="15%">
						<col width="20%">
						<col width="30%">
						<col width="15%">
					</colgroup>
					<thead>
						<tr>
							<th class="text-center">#</th>
							<th class="text-center">Avatar</th>
							<th>Employee ID</th>
							<th>Name</th>
							<th>Details</th>
							<th class="text-center">Action</th>
						</tr>
					</thead>
					<tbody>
						<?php 
						$i = 1;
						$department_qry = $conn->query("SELECT id,name FROM department_list");
						$dept_arr = array_column($department_qry->fetch_all(MYSQLI_ASSOC),'name','id');
						$designation_qry = $conn->query("SELECT id,name FROM designation_list");
						$desg_arr = array_column($designation_qry->fetch_all(MYSQLI_ASSOC),'name','id');
						$qry = $conn->query("SELECT *,concat(firstname,' ',lastname) as name from `users` where `type` = '3'  order by concat(firstname,' ',lastname) asc ");
						while($row = $qry->fetch_assoc()):
							$meta_qry = $conn->query("SELECT * FROM employee_meta where user_id = '{$row['id']}' ");
							while($mrow = $meta_qry->fetch_assoc()){
								$row[$mrow['meta_field']] = $mrow['meta_value'];
							}
						?>
							<tr>
								<td class="text-center">
									<div class="badge-number"><?php echo $i++; ?></div>
								</td>
								<td class="text-center">
									<img src="<?php echo validate_image($row['avatar']) ?>" class="img-avatar" alt="user_avatar">
								</td>
								<td>
									<span class="employee-id"><?php echo ($row['employee_id']) ?></span>
								</td>
								<td>
									<span class="employee-name"><?php echo ucwords($row['name']) ?></span>
								</td>
								<td>
									<div class="mb-2">
										<span class="detail-label">Department:</span> 
										<span class="detail-value"><?php echo isset($dept_arr[$row['department_id']]) ? $dept_arr[$row['department_id']] : 'N/A' ?></span>
									</div>
									<div>
										<span class="detail-label">Designation:</span> 
										<span class="detail-value"><?php echo isset($desg_arr[$row['designation_id']]) ? $desg_arr[$row['designation_id']] : 'N/A' ?></span>
									</div>
								</td>
								<td class="text-center">
									<button type="button" class="btn action-btn btn-sm dropdown-toggle" data-toggle="dropdown">
										Actions <i class="fas fa-chevron-down ml-1"></i>
									</button>
									<div class="dropdown-menu dropdown-menu-modern dropdown-menu-right" role="menu">
										<a class="dropdown-item dropdown-item-modern" href="?page=employees/records&id=<?php echo $row['id'] ?>">
											<i class="fa fa-eye text-info"></i> View Details
										</a>
										<div class="dropdown-divider"></div>
										<a class="dropdown-item dropdown-item-modern" href="?page=employees/manage_employee&id=<?php echo $row['id'] ?>">
											<i class="fa fa-edit text-primary"></i> Edit Employee
										</a>
										<div class="dropdown-divider"></div>
										<a class="dropdown-item dropdown-item-modern reset_password" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">
											<i class="fa fa-key text-warning"></i> Reset Password
										</a>
										<div class="dropdown-divider"></div>
										<a class="dropdown-item dropdown-item-modern delete_data" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">
											<i class="fa fa-trash text-danger"></i> Delete
										</a>
									</div>
								</td>
							</tr>
						<?php endwhile; ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>

<script>
	$(document).ready(function(){
		$('.delete_data').click(function(){
			_conf("Are you sure to delete this Employee permanently?","delete_user",[$(this).attr('data-id')])
		})
		$('.reset_password').click(function(){
			_conf("You're about to reset the password of the user. Are you sure to continue this action?","reset_password",[$(this).attr('data-id')])
		})
		$('.table-modern').dataTable({
			"pageLength": 10,
			"order": [[ 3, "asc" ]],
			"language": {
				"search": "Search employees:",
				"lengthMenu": "Show _MENU_ employees per page",
				"info": "Showing _START_ to _END_ of _TOTAL_ employees"
			}
		});
	})
	
	function delete_user($id){
		start_loader();
		$.ajax({
			url:_base_url_+"classes/Users.php?f=delete",
			method:"POST",
			data:{id: $id},
			dataType:"json",
			error:err=>{
				console.log(err)
				alert_toast("An error occured.",'error');
				end_loader();
			},
			success:function(resp){
				if(typeof resp== 'object' && resp.status == 'success'){
					location.reload();
				}else{
					alert_toast("An error occured.",'error');
					end_loader();
				}
			}
		})
	}
	
	function reset_password($id){
		start_loader();
		$.ajax({
			url:_base_url_+"classes/Master.php?f=reset_password",
			method:"POST",
			data:{id: $id},
			dataType:"json",
			error:err=>{
				console.log(err)
				alert_toast("An error occured.",'error');
				end_loader();
			},
			success:function(resp){
				if(typeof resp== 'object' && resp.status == 'success'){
					location.reload();
				}else{
					alert_toast("An error occured.",'error');
					end_loader();
				}
			}
		})
	}
</script>