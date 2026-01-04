<?php if($_settings->chk_flashdata('success')): ?>
<script>
	alert_toast("<?php echo $_settings->flashdata('success') ?>",'success')
</script>
<?php endif; ?>

<style>
    .leave-card {
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        border: none;
        overflow: hidden;
    }
    
    .card-header-leave {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 1.5rem;
        border: none;
    }
    
    .card-header-leave h3 {
        margin: 0;
        font-weight: 600;
        font-size: 1.5rem;
    }
    
    .btn-create-leave {
        background: white;
        color: #667eea;
        border: none;
        padding: 0.6rem 1.2rem;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    .btn-create-leave:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        color: #667eea;
    }
    
    .table-leave {
        border-collapse: separate;
        border-spacing: 0;
    }
    
    .table-leave thead th {
        background: #f8f9fa;
        color: #495057;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
        padding: 1rem;
        border: none;
    }
    
    .table-leave tbody tr {
        background: white;
        transition: all 0.2s ease;
        border-bottom: 1px solid #f0f0f0;
        cursor: pointer;
    }
    
    .table-leave tbody tr:hover {
        background: #f8f9ff;
        transform: scale(1.01);
        box-shadow: 0 2px 8px rgba(102, 126, 234, 0.1);
    }
    
    .table-leave tbody td {
        padding: 1rem;
        vertical-align: middle;
        border: none;
    }
    
    .leave-name {
        font-weight: 600;
        color: #2d3748;
        font-size: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .leave-name i {
        color: #667eea;
    }
    
    .leave-description {
        color: #718096;
        font-size: 0.875rem;
        max-width: 100%;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    
    .leave-date {
        color: #667eea;
        font-weight: 500;
        font-size: 0.875rem;
        background: #f0f4ff;
        padding: 0.5rem 0.75rem;
        border-radius: 6px;
        display: inline-block;
    }
    
    .leave-date i {
        margin-right: 0.25rem;
    }
    
    .action-btn-leave {
        background: white;
        border: 2px solid #e2e8f0;
        color: #667eea;
        border-radius: 8px;
        padding: 0.5rem 1rem;
        font-weight: 600;
        transition: all 0.2s ease;
    }
    
    .action-btn-leave:hover {
        background: #667eea;
        color: white;
        border-color: #667eea;
    }
    
    .dropdown-menu-leave {
        border: none;
        border-radius: 10px;
        box-shadow: 0 4px 16px rgba(0,0,0,0.15);
        padding: 0.5rem 0;
    }
    
    .dropdown-item-leave {
        padding: 0.75rem 1.25rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-weight: 500;
        transition: all 0.2s ease;
    }
    
    .dropdown-item-leave:hover {
        background: #f0f4ff;
        color: #667eea;
        padding-left: 1.5rem;
    }
    
    .badge-number-leave {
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
    
    .badge-status {
        padding: 0.4rem 0.7rem;
        border-radius: 6px;
        font-size: 0.8rem;
        font-weight: 600;
    }
    
    .badge-active {
        background: #48bb78;
        color: white;
    }
    
    .badge-inactive {
        background: #a0aec0;
        color: white;
    }
</style>

<div class="card leave-card">
	<div class="card-header card-header-leave">
		<div class="d-flex justify-content-between align-items-center">
			<h3 class="card-title mb-0"><i class="fas fa-plane-departure mr-2"></i>Leave Type Directory</h3>
			<?php if($_settings->userdata('type') == 1): ?>
			<a href="javascript:void(0)" class="btn btn-create-leave" id="create_new">
				<i class="fas fa-plus mr-2"></i>Add Leave Type
			</a>
			<?php endif; ?>
		</div>
	</div>
	<div class="card-body">
		<div class="table-responsive">
			<table class="table table-leave table-hover">
				<thead>
					<tr>
						<th class="text-center">#</th>
						<th>Name</th>
						<th>Description</th>
						<th class="text-right">Default Credit</th>
						<th class="text-center">Status</th>
						<th>Date Updated</th>
						<th class="text-center">Action</th>
					</tr>
				</thead>
				<tbody>
					<?php 
					$i = 1;
					$qry = $conn->query("SELECT * from `leave_types` order by unix_timestamp(date_updated) desc, unix_timestamp(date_created) desc ");
					while($row = $qry->fetch_assoc()):
						$row['description'] = strip_tags(stripslashes(html_entity_decode($row['description'])));
					?>
					<tr title="<?php echo $row['description'] ?>">
						<td class="text-center"><div class="badge-number-leave"><?php echo $i++; ?></div></td>
						<td><div class="leave-name"><i class="fas fa-clipboard-list"></i>[<?php echo $row['code'] ?>] - <?php echo $row['name'] ?></div></td>
						<td><p class="leave-description m-0"><?php echo $row['description'] ?></p></td>
						<td class="text-right"><?php echo number_format($row['default_credit']) ?></td>
						<td class="text-center">
							<?php if($row['status'] == 1): ?>
								<span class="badge-status badge-active">Active</span>
							<?php else: ?>
								<span class="badge-status badge-inactive">Inactive</span>
							<?php endif; ?>
						</td>
						<td><span class="leave-date"><i class="far fa-calendar-alt"></i><?php echo ($row['date_updated'] != null) ? date('Y-m-d H:i',strtotime($row['date_updated'])) : date('Y-m-d H:i',strtotime($row['date_created'])); ?></span></td>
						<td class="text-center">
							<button type="button" class="btn action-btn-leave btn-sm dropdown-toggle" data-toggle="dropdown">
								Actions <i class="fas fa-chevron-down ml-1"></i>
							</button>
							<div class="dropdown-menu dropdown-menu-leave dropdown-menu-right">
								<a class="dropdown-item dropdown-item-leave edit_data" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">
									<i class="fa fa-edit text-primary"></i> Edit
								</a>
								<div class="dropdown-divider"></div>
								<a class="dropdown-item dropdown-item-leave delete_data" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">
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

<script>
$(document).ready(function(){
	$('.delete_data').click(function(){
		_conf("Are you sure to delete this Leave Type permanently?","delete_leave_type",[$(this).attr('data-id')])
	})
	$('.edit_data').click(function(){
		uni_modal("<i class='fa fa-edit'></i> Edit Leave Type Details",'maintenance/manage_leave_type.php?id='+$(this).attr('data-id'))
	})
	$('#create_new').click(function(){
		uni_modal("<i class='fa fa-plus'></i> Create New Leave Type",'maintenance/manage_leave_type.php')
	})
	$('.table-leave').dataTable({
		"pageLength": 10,
		"order": [[ 5, "desc" ]],
		"language": {
			"search": "Search leave types:",
			"lengthMenu": "Show _MENU_ leave types per page",
			"info": "Showing _START_ to _END_ of _TOTAL_ leave types"
		}
	});
})

function delete_leave_type($id){
	start_loader();
	$.ajax({
		url:_base_url_+"classes/Master.php?f=delete_leave_type",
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
