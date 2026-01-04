<?php if($_settings->chk_flashdata('success')): ?>
<script>
	alert_toast("<?php echo $_settings->flashdata('success') ?>",'success')
</script>
<?php endif; ?>
<?php 
$date_start = isset($_GET['date_start']) ? $_GET['date_start'] : date("Y-m-d",strtotime(date('Y-m-d').' -3 days'));
$date_end = isset($_GET['date_end']) ? $_GET['date_end'] : date("Y-m-d");
?>

<style>
	.report-card {
		border-radius: 12px;
		box-shadow: 0 2px 8px rgba(0,0,0,0.08);
		border: none;
		overflow: hidden;
	}
	.report-header {
		background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
		color: white;
		padding: 1.5rem;
	}
	.report-header h3 {
		margin: 0;
		font-weight: 600;
		font-size: 1.5rem;
	}
	.report-body {
		padding: 1.5rem;
		background: #fafafa;
	}
	.btn-report {
		border: none;
		padding: 0.6rem 1.2rem;
		border-radius: 8px;
		font-weight: 600;
		transition: all 0.3s ease;
		box-shadow: 0 2px 4px rgba(0,0,0,0.1);
	}
	.btn-filter {
		background: #f0f4ff;
		color: #667eea;
	}
	.btn-filter:hover {
		background: #667eea;
		color: #fff;
		transform: translateY(-2px);
	}
	.btn-print {
		background: #48bb78;
		color: #fff;
	}
	.btn-print:hover {
		background: #38a169;
		transform: translateY(-2px);
	}
	.table-report {
		width: 100%;
		border-collapse: separate;
		border-spacing: 0 6px;
	}
	.table-report thead th {
		background: #f8f9fa;
		color: #495057;
		font-weight: 600;
		text-transform: uppercase;
		font-size: 0.8rem;
		letter-spacing: 0.5px;
		padding: 0.9rem;
		border: none;
	}
	.table-report tbody tr {
		background: white;
		transition: all 0.2s ease;
		border-radius: 10px;
		box-shadow: 0 1px 3px rgba(0,0,0,0.05);
	}
	.table-report tbody tr:hover {
		background: #f8f9ff;
		transform: scale(1.01);
		box-shadow: 0 3px 8px rgba(102, 126, 234, 0.1);
	}
	.table-report td {
		padding: 1rem;
		vertical-align: middle;
		border: none;
	}
	.badge {
		border-radius: 8px;
		padding: 0.4rem 0.7rem;
		font-weight: 600;
		font-size: 0.8rem;
	}
	.badge-success { background: #c6f6d5; color: #22543d; }
	.badge-danger { background: #fed7d7; color: #742a2a; }
	.badge-primary { background: #ebf4ff; color: #2a4365; }
	.date-filter label {
		font-weight: 600;
		color: #4a5568;
	}
</style>

<div class="card report-card">
	<div class="report-header d-flex justify-content-between align-items-center">
		<h3><i class="fas fa-chart-bar mr-2"></i>Leave Reports</h3>
	</div>
	<div class="report-body">
		<div class="row mb-4">
			<div class="col-md-4">
				<div class="form-group date-filter">
					<label for="date_start">Date Start</label>
					<input type="date" class="form-control" id="date_start" value="<?php echo date("Y-m-d",strtotime($date_start)) ?>">
				</div>
			</div>
			<div class="col-md-4">
				<div class="form-group date-filter">
					<label for="date_end">Date End</label>
					<input type="date" class="form-control" id="date_end" value="<?php echo date("Y-m-d",strtotime($date_end)) ?>">
				</div>
			</div>
			<div class="col-md-4 d-flex align-items-end justify-content-end gap-2">
				<button class="btn-report btn-filter mr-2" type="button" id="filter"><i class="fa fa-filter"></i> Filter</button>
				<button class="btn-report btn-print" type="button" id="print"><i class="fa fa-print"></i> Print</button>
			</div>
		</div>

		<div class="table-container" id="print_out">
			<table class="table table-report">
				<thead>
					<tr>
						<th>#</th>
						<th>Employee</th>
						<th>Leave Type</th>
						<th>Date</th>
						<th>Status</th>
						<th>Reason</th>
					</tr>
				</thead>
				<tbody>
					<?php 
					$i = 1;
					$sql = "SELECT l.*,concat(u.lastname,', ',u.firstname,' ',u.middlename) as `name`,lt.code,lt.name as lname 
							from `leave_applications` l 
							inner join `users` u on l.user_id=u.id 
							inner join `leave_types` lt on lt.id = l.leave_type_id 
							where ((date(l.date_start) BETWEEN '$date_start'  and '$date_end') 
							OR (date(l.date_end) BETWEEN '$date_start'  and '$date_end')) 
							order by unix_timestamp(l.date_start) asc,unix_timestamp(l.date_end) asc";
					$qry = $conn->query($sql);
					while($row = $qry->fetch_assoc()):
						$lt_qry = $conn->query("SELECT meta_value FROM `employee_meta` where user_id = '{$row['user_id']}' and meta_field = 'employee_id'");
						$row['employee_id'] = ($lt_qry->num_rows > 0) ? $lt_qry->fetch_array()['meta_value'] : "N/A";
					?>
					<tr>
						<td class="text-center"><?php echo $i++; ?></td>
						<td>
							<small><b>ID:</b> <?php echo $row['employee_id'] ?></small><br>
							<small><b>Name:</b> <?php echo $row['name'] ?></small>
						</td>
						<td><?php echo $row['code'] ?> - <?php echo $row['lname'] ?></td>
						<td>
							<?php
								if($row['date_start'] == $row['date_end']){
									echo date("Y-m-d", strtotime($row['date_start']));
								}else{
									echo date("Y-m-d", strtotime($row['date_start'])).' - '.date("Y-m-d", strtotime($row['date_end']));
								}
							?>
						</td>
						<td class="text-center">
							<?php if($row['status'] == 1): ?>
								<span class="badge badge-success">Approved</span>
							<?php elseif($row['status'] == 2): ?>
								<span class="badge badge-danger">Denied</span>
							<?php elseif($row['status'] == 3): ?>
								<span class="badge badge-danger">Cancelled</span>
							<?php else: ?>
								<span class="badge badge-primary">Pending</span>
							<?php endif; ?>
						</td>
						<td><small><?php echo $row['reason'] ?></small></td>
					</tr>
					<?php endwhile; ?>
					<?php if($qry->num_rows <= 0): ?>
						<tr><td colspan="6" class="text-center text-muted py-3">No Records Found.</td></tr>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>

<script>
$(document).ready(function(){
	$('#filter').click(function(){
		location.replace("./?page=reports&date_start="+($('#date_start').val())+"&date_end="+($('#date_end').val()));
	})

	$('#print').click(function(){
		start_loader()
		var _h = $('head').clone()
		var _p = $('#print_out').clone();
		var _el = $('<div>')
		_el.append(_h)
		_el.append('<style>html, body, .wrapper {min-height: unset !important;}</style>')
		var rdate = "";
		if('<?php echo $date_start ?>' == '<?php echo $date_end ?>')
			rdate = "<?php echo date("M d, Y",strtotime($date_start)) ?>";
		else
			rdate = "<?php echo date("M d, Y",strtotime($date_start)) ?> - <?php echo date("M d, Y",strtotime($date_end)) ?>";
		_p.prepend('<div class="d-flex mb-3 w-100 align-items-center justify-content-center">'+
		'<img class="mx-4" src="<?php echo validate_image($_settings->info('logo')) ?>" width="50px" height="50px"/>'+
		'<div class="px-2">'+
		'<h3 class="text-center"><?php echo $_settings->info('name') ?></h3>'+
		'<h3 class="text-center">Leave Application Reports</h3>'+
		'<h4 class="text-center">as of</h4>'+
		'<h4 class="text-center">'+rdate+'</h4>'+
		'</div>'+
		'</div><hr/>');
		_el.append(_p)
		var nw = window.open("","_blank","width=1200,height=1200")
			nw.document.write(_el.html())
			nw.document.close()
			setTimeout(() => {
				nw.print()
				setTimeout(() => {
					nw.close()
					end_loader()
				}, 300);
			}, 500);
	})
})
</script>
