<?php if($_settings->chk_flashdata('success')): ?>
<script>
	alert_toast("<?php echo $_settings->flashdata('success') ?>",'success')
</script>
<?php endif; ?>

<style>
    .designation-card {
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        border: none;
        overflow: hidden;
    }
    
    .card-header-designation {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 1.5rem;
        border: none;
    }
    
    .card-header-designation h3 {
        margin: 0;
        font-weight: 600;
        font-size: 1.5rem;
    }
    
    .btn-create-designation {
        background: white;
        color: #667eea;
        border: none;
        padding: 0.6rem 1.2rem;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    .btn-create-designation:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        color: #667eea;
    }
    
    .table-designation {
        border-collapse: separate;
        border-spacing: 0;
    }
    
    .table-designation thead th {
        background: #f8f9fa;
        color: #495057;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
        padding: 1rem;
        border: none;
    }
    
    .table-designation tbody tr {
        background: white;
        transition: all 0.2s ease;
        border-bottom: 1px solid #f0f0f0;
        cursor: pointer;
    }
    
    .table-designation tbody tr:hover {
        background: #f8f9ff;
        transform: scale(1.01);
        box-shadow: 0 2px 8px rgba(102, 126, 234, 0.1);
    }
    
    .table-designation tbody td {
        padding: 1rem;
        vertical-align: middle;
        border: none;
    }
    
    .designation-name {
        font-weight: 600;
        color: #2d3748;
        font-size: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .designation-name i {
        color: #667eea;
    }
    
    .designation-description {
        color: #718096;
        font-size: 0.875rem;
        max-width: 100%;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    
    .designation-date {
        color: #667eea;
        font-weight: 500;
        font-size: 0.875rem;
        background: #f0f4ff;
        padding: 0.5rem 0.75rem;
        border-radius: 6px;
        display: inline-block;
    }
    
    .designation-date i {
        margin-right: 0.25rem;
    }
    
    .action-btn-designation {
        background: white;
        border: 2px solid #e2e8f0;
        color: #667eea;
        border-radius: 8px;
        padding: 0.5rem 1rem;
        font-weight: 600;
        transition: all 0.2s ease;
    }
    
    .action-btn-designation:hover {
        background: #667eea;
        color: white;
        border-color: #667eea;
    }
    
    .dropdown-menu-designation {
        border: none;
        border-radius: 10px;
        box-shadow: 0 4px 16px rgba(0,0,0,0.15);
        padding: 0.5rem 0;
    }
    
    .dropdown-item-designation {
        padding: 0.75rem 1.25rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-weight: 500;
        transition: all 0.2s ease;
    }
    
    .dropdown-item-designation:hover {
        background: #f0f4ff;
        color: #667eea;
        padding-left: 1.5rem;
    }
    
    .badge-number-designation {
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
</style>

<div class="card designation-card">
	<div class="card-header card-header-designation">
		<div class="d-flex justify-content-between align-items-center">
			<h3 class="card-title mb-0"><i class="fas fa-user-tie mr-2"></i>Designation List</h3>
			<?php if($_settings->userdata('type') == 1): ?>
			<a href="javascript:void(0)" class="btn btn-create-designation" id="create_new">
				<i class="fas fa-plus mr-2"></i>Add Designation
			</a>
			<?php endif; ?>
		</div>
	</div>
	<div class="card-body">
		<div class="table-responsive">
			<table class="table table-designation table-hover">
				<thead>
					<tr>
						<th class="text-center">#</th>
						<th>Designation</th>
						<th>Description</th>
						<th>Date Updated</th>
						<th class="text-center">Action</th>
					</tr>
				</thead>
				<tbody>
					<?php 
					$i = 1;
					$qry = $conn->query("SELECT * from `designation_list` order by unix_timestamp(date_updated) desc, unix_timestamp(date_created) desc ");
					while($row = $qry->fetch_assoc()):
						$row['description'] = strip_tags(stripslashes(html_entity_decode($row['description'])));
					?>
					<tr title="<?php echo $row['description'] ?>">
						<td class="text-center"><div class="badge-number-designation"><?php echo $i++; ?></div></td>
						<td><div class="designation-name"><i class="fas fa-id-badge"></i><?php echo $row['name'] ?></div></td>
						<td><p class="designation-description m-0"><?php echo $row['description'] ?></p></td>
						<td><span class="designation-date"><i class="far fa-calendar-alt"></i><?php echo ($row['date_updated'] != null) ? date('Y-m-d H:i',strtotime($row['date_updated'])) : date('Y-m-d H:i',strtotime($row['date_created'])); ?></span></td>
						<td class="text-center">
							<button type="button" class="btn action-btn-designation btn-sm dropdown-toggle" data-toggle="dropdown">
								Actions <i class="fas fa-chevron-down ml-1"></i>
							</button>
							<div class="dropdown-menu dropdown-menu-designation dropdown-menu-right">
								<a class="dropdown-item dropdown-item-designation edit_data" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">
									<i class="fa fa-edit text-primary"></i> Edit
								</a>
								<div class="dropdown-divider"></div>
								<a class="dropdown-item dropdown-item-designation delete_data" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">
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
		_conf("Are you sure to delete this Designation permanently?","delete_designation",[$(this).attr('data-id')])
	})
	$('.edit_data').click(function(){
		uni_modal("<i class='fa fa-edit'></i> Edit Designation Details",'maintenance/manage_designation.php?id='+$(this).attr('data-id'))
	})
	$('#create_new').click(function(){
		uni_modal("<i class='fa fa-plus'></i> Create New Designation",'maintenance/manage_designation.php')
	})
	$('.table-designation').dataTable({
		"pageLength": 10,
		"order": [[ 3, "desc" ]],
		"language": {
			"search": "Search designations:",
			"lengthMenu": "Show _MENU_ designations per page",
			"info": "Showing _START_ to _END_ of _TOTAL_ designations"
		}
	});
})

function delete_designation($id){
	start_loader();
	$.ajax({
		url:_base_url_+"classes/Master.php?f=delete_designation",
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
