<?php if($_settings->chk_flashdata('success')): ?>
<script>
	alert_toast("<?php echo $_settings->flashdata('success') ?>",'success')
</script>
<?php endif;?>

<style>
    .department-card {
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        border: none;
        overflow: hidden;
    }
    
    .card-header-dept {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 1.5rem;
        border: none;
    }
    
    .card-header-dept h3 {
        margin: 0;
        font-weight: 600;
        font-size: 1.5rem;
    }
    
    .btn-create-dept {
        background: white;
        color: #667eea;
        border: none;
        padding: 0.6rem 1.2rem;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    .btn-create-dept:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        color: #667eea;
    }
    
    .table-dept {
        border-collapse: separate;
        border-spacing: 0;
    }
    
    .table-dept thead th {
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
    
    .table-dept tbody tr {
        background: white;
        transition: all 0.2s ease;
        border-bottom: 1px solid #f0f0f0;
        cursor: pointer;
    }
    
    .table-dept tbody tr:hover {
        background: #f8f9ff;
        transform: scale(1.01);
        box-shadow: 0 2px 8px rgba(102, 126, 234, 0.1);
    }
    
    .table-dept tbody td {
        padding: 1rem;
        vertical-align: middle;
        border: none;
    }
    
    .dept-name {
        font-weight: 600;
        color: #2d3748;
        font-size: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .dept-name i {
        color: #667eea;
    }
    
    .dept-description {
        color: #718096;
        font-size: 0.875rem;
        line-height: 1.5;
        max-width: 100%;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    
    .dept-date {
        color: #667eea;
        font-weight: 500;
        font-size: 0.875rem;
        background: #f0f4ff;
        padding: 0.5rem 0.75rem;
        border-radius: 6px;
        display: inline-block;
    }
    
    .dept-date i {
        margin-right: 0.25rem;
    }
    
    .action-btn-dept {
        background: white;
        border: 2px solid #e2e8f0;
        color: #667eea;
        border-radius: 8px;
        padding: 0.5rem 1rem;
        font-weight: 600;
        transition: all 0.2s ease;
    }
    
    .action-btn-dept:hover {
        background: #667eea;
        color: white;
        border-color: #667eea;
    }
    
    .dropdown-menu-dept {
        border: none;
        border-radius: 10px;
        box-shadow: 0 4px 16px rgba(0,0,0,0.15);
        padding: 0.5rem 0;
    }
    
    .dropdown-item-dept {
        padding: 0.75rem 1.25rem;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-weight: 500;
    }
    
    .dropdown-item-dept:hover {
        background: #f0f4ff;
        color: #667eea;
        padding-left: 1.5rem;
    }
    
    .badge-number-dept {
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
    
    .card-body-dept {
        padding: 1.5rem;
        background: #fafafa;
    }
    
    .table-container-dept {
        background: white;
        border-radius: 10px;
        padding: 1rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }
    
    .truncate {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        max-width: 400px;
    }
</style>

<div class="card department-card">
	<div class="card-header card-header-dept">
		<div class="d-flex justify-content-between align-items-center">
			<h3 class="card-title mb-0">
				<i class="fas fa-building mr-2"></i>Department Directory
			</h3>
			<?php if($_settings->userdata('type') == 1): ?>
			<a href="javascript:void(0)" class="btn btn-create-dept" id="create_new">
				<i class="fas fa-plus mr-2"></i>Add Department
			</a>
			<?php endif; ?>
		</div>
	</div>
	<div class="card-body card-body-dept">
		<div class="container-fluid">
			<div class="table-container-dept">
				<table class="table table-dept table-hover">
					<colgroup>
						<col width="8%">
						<col width="22%">
						<col width="40%">
						<col width="18%">
						<col width="12%">
					</colgroup>
					<thead>
						<tr>
							<th class="text-center">#</th>
							<th>Name</th>
							<th>Description</th>
							<th>Date Updated</th>
							<th class="text-center">Action</th>
						</tr>
					</thead>
					<tbody>
						<?php 
						$i = 1;
						$qry = $conn->query("SELECT * from `department_list` order by unix_timestamp(date_updated) desc, unix_timestamp(date_created) desc ");
						while($row = $qry->fetch_assoc()):
							$row['description'] = strip_tags(stripslashes(html_entity_decode($row['description'])));
						?>
							<tr title="<?php echo $row['description'] ?>">
								<td class="text-center">
									<div class="badge-number-dept"><?php echo $i++; ?></div>
								</td>
								<td>
									<div class="dept-name">
										<i class="fas fa-sitemap"></i>
										<?php echo $row['name'] ?>
									</div>
								</td>
								<td>
									<p class="dept-description truncate m-0"><?php echo $row['description'] ?></p>
								</td>
								<td>
									<span class="dept-date">
										<i class="far fa-calendar-alt"></i>
										<?php echo ($row['date_updated'] != null) ? date('Y-m-d H:i',strtotime($row['date_updated'])) : date('Y-m-d H:i',strtotime($row['date_created'])); ?>
									</span>
								</td>
								<td class="text-center">
									<button type="button" class="btn action-btn-dept btn-sm dropdown-toggle" data-toggle="dropdown">
										Actions <i class="fas fa-chevron-down ml-1"></i>
									</button>
									<div class="dropdown-menu dropdown-menu-dept dropdown-menu-right" role="menu">
										<a class="dropdown-item dropdown-item-dept edit_data" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">
											<i class="fa fa-edit text-primary"></i> Edit Department
										</a>
										<div class="dropdown-divider"></div>
										<a class="dropdown-item dropdown-item-dept delete_data" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">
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
			_conf("Are you sure to delete this Department permanently?","delete_department",[$(this).attr('data-id')])
		})
		$('.edit_data').click(function(){
			uni_modal("<i class='fa fa-edit'></i> Edit Department Details",'maintenance/manage_department.php?id='+$(this).attr('data-id'))
		})
		$('#create_new').click(function(){
			uni_modal("<i class='fa fa-plus'></i> Create New Department",'maintenance/manage_department.php')
		})
		$('.table-dept').dataTable({
			"pageLength": 10,
			"order": [[ 3, "desc" ]],
			"language": {
				"search": "Search departments:",
				"lengthMenu": "Show _MENU_ departments per page",
				"info": "Showing _START_ to _END_ of _TOTAL_ departments"
			}
		});
	})
	
	function delete_department($id){
		start_loader();
		$.ajax({
			url:_base_url_+"classes/Master.php?f=delete_department",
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