<?php
if(isset($_GET['id']) && $_GET['id'] > 0){
    $qry = $conn->query("SELECT * from `leave_applications` where id = '{$_GET['id']}' ");
    if($qry->num_rows > 0){
        foreach($qry->fetch_assoc() as $k => $v){
            $$k=$v;
        }
    }
}

if($_settings->userdata('type') == 3){
    $meta_qry = $conn->query("SELECT * FROM employee_meta where meta_field = 'leave_type_ids' and user_id = '{$_settings->userdata('id')}' ");
    $leave_type_ids = $meta_qry->num_rows > 0 ? $meta_qry->fetch_array()['meta_value'] : '';
}
?>
<style>
img#cimg{
    height:25vh;width:15vw;object-fit:scale-down;object-position:center center;
}
.select2-container--default .select2-selection--single{
    height:calc(2.25rem + 2px)!important;
}
</style>

<div class="card card-outline card-info">
    <div class="card-header">
        <h3 class="card-title"><?php echo isset($id) ? "Update":"Create New" ?> Leave Application</h3>
    </div>
    <div class="card-body">
        <form action="" id="leave_application-form">
            <input type="hidden" name="id" value="<?php echo isset($id)?$id:'' ?>">
            <div class="row">
                <div class="col-md-6">
                    <?php if($_settings->userdata('type')!=3): ?>
                    <div class="form-group">
                        <label for="user_id" class="control-label">Employee</label>
                        <select name="user_id" id="user_id" class="form-control select2bs4 select2 rounded-0" data-placeholder="Select Employee" required>
                            <option value="" disabled <?php echo !isset($user_id)?'selected':'' ?>></option>
                            <?php 
                            $emp_qry=$conn->query("SELECT u.*,concat(u.lastname,' ',u.firstname,' ',u.middlename) as `name`,m.meta_value FROM `users` u INNER JOIN `employee_meta` m on u.id=m.user_id WHERE m.meta_field='employee_id'");
                            while($row=$emp_qry->fetch_assoc()):
                            ?>
                            <option value="<?php echo $row['id']?>" <?php echo (isset($user_id)&&$user_id==$row['id'])?'selected':''?>><?php echo "[".$row['meta_value']."] ".$row['name']?></option>
                            <?php endwhile;?>
                        </select>
                    </div>
                    <?php else: ?>
                    <input type="hidden" name="user_id" value="<?php echo $_settings->userdata('id') ?>">
                    <?php endif; ?>

                    <div class="form-group">
                        <label for="leave_type_id" class="control-label">Leave Type</label>
                        <select name="leave_type_id" id="leave_type_id" class="form-control select2bs4 select2 rounded-0" data-placeholder="Select Leave Type" required>
                            <option value="" disabled <?php echo !isset($leave_type_id)?'selected':'' ?>></option>
                            <?php 
                            $where='';
                            if(isset($leave_type_ids)&&!empty($leave_type_ids)) $where=" AND id IN ({$leave_type_ids}) ";
                            $lt=$conn->query("SELECT * FROM `leave_types` WHERE status=1 {$where} ORDER BY `code` ASC");
                            while($row=$lt->fetch_assoc()):
                            ?>
                            <option value="<?php echo $row['id']?>" <?php echo (isset($leave_type_id)&&$leave_type_id==$row['id'])?'selected':''?>><?php echo $row['code']?></option>
                            <?php endwhile;?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="type" class="control-label">Day Type</label>
                        <select id="type" name="type" class="form-control rounded-0">
                            <option value="1" <?php echo (isset($type)&&$type==1)?'selected':''?>>Whole Day</option>
                            <option value="2" <?php echo (isset($type)&&$type==2)?'selected':''?>>Half Day</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="date_start" class="control-label">Date Start</label>
                        <input type="date" id="date_start" class="form-control" required name="date_start" value="<?php echo isset($date_start)?date('Y-m-d',strtotime($date_start)):'' ?>">
                    </div>

                    <div class="form-group" id="date_end_group">
                        <label for="date_end" class="control-label">Date End</label>
                        <input type="date" id="date_end" class="form-control" required name="date_end" value="<?php echo isset($date_end)?date('Y-m-d',strtotime($date_end)):'' ?>">
                    </div>

                    <div class="form-group">
                        <label for="leave_days" class="control-label">Days</label>
                        <input type="number" step="0.5" id="leave_days" class="form-control" name="leave_days" value="<?php echo isset($leave_days)?$leave_days:0 ?>" readonly>
                    </div>

                    <div class="form-group">
                        <label for="reason">Reason</label>
                        <textarea rows="3" name="reason" id="reason" class="form-control rounded-0" style="resize:none!important" required><?php echo isset($reason)?$reason:'' ?></textarea>
                    </div>

                    <!-- Always show Application Status -->
                    <?php if(isset($id)): ?>
                    <div class="form-group">
                        <label for="status" class="control-label">Application Status</label>
                        <select name="status" id="status" class="form-control rounded-0">
                            <option value="0" <?php echo (isset($status)&&$status==0)?'selected':''?>>Pending</option>
                            <option value="1" <?php echo (isset($status)&&$status==1)?'selected':''?>>Approved</option>
                            <option value="2" <?php echo (isset($status)&&$status==2)?'selected':''?>>Rejected</option>
                        </select>
                    </div>
                    <?php endif;?>

                    <?php if(isset($id)&&isset($approved_by)&&$approved_by>0): ?>
                    <div class="form-group">
                        <label class="control-label">Approved/Rejected By</label>
                        <div class="form-control-plaintext">
                            <?php 
                            $approver=$conn->query("SELECT concat(firstname,' ',lastname) as name FROM `users` WHERE id='{$approved_by}'")->fetch_assoc();
                            echo $approver['name'];
                            ?>
                        </div>
                    </div>
                    <?php endif;?>
                </div>
            </div>
        </form>
    </div>
    <div class="card-footer">
        <button class="btn btn-flat btn-primary" form="leave_application-form">Save</button>
        <a class="btn btn-flat btn-default" href="?page=leave_applications">Cancel</a>
    </div>
</div>

<script>
function calc_days(){
    var days=0;
    if($('#date_start').val()!='' && $('#date_end').val()!=''){
        var start=new Date($('#date_start').val());
        var end=new Date($('#date_end').val());
        var diffDate=(end-start)/(1000*60*60*24);
        days=Math.round(diffDate);
        if(days<0){
            alert_toast("End date cannot be before start date",'warning');
            $('#date_end').val($('#date_start').val());
            days=0;
        }
    }
    if($('#type').val()==2) $('#leave_days').val(0.5);
    else $('#leave_days').val(days+1);
}
$(function(){
    $('.select2').select2();
    if($('#type').val()==2){
        $('#date_end').attr('required',false);
        $('#date_end_group').hide();
        $('#leave_days').val(0.5);
    }
    $('#type').change(function(){
        if($(this).val()==2){
            $('#leave_days').val(0.5);
            $('#date_end').attr('required',false);
            $('#date_end').val($('#date_start').val());
            $('#date_end_group').hide('fast');
        }else{
            $('#date_end').attr('required',true);
            $('#date_end_group').show('fast');
            calc_days();
        }
    });
    $('#date_start,#date_end').change(function(){calc_days();});
    $('#leave_application-form').submit(function(e){
        e.preventDefault();
        var _this=$(this);
        $('.err-msg').remove();
        start_loader();
        $.ajax({
            url:_base_url_+"classes/Master.php?f=save_application",
            data:new FormData($(this)[0]),
            cache:false,
            contentType:false,
            processData:false,
            method:'POST',
            dataType:'json',
            error:function(err){
                console.log(err);
                var el=$('<div>').addClass("alert alert-danger err-msg").text("Error: "+(err.responseText||"An error occurred"));
                _this.prepend(el);el.show('slow');
                $("html,body").animate({scrollTop:0},"fast");
                end_loader();
            },
            success:function(resp){
                if(resp.status=='success'){
                    location.href="./?page=leave_applications";
                }else{
                    var el=$('<div>').addClass("alert alert-danger err-msg").text(resp.msg||"An unknown error occurred");
                    _this.prepend(el);el.show('slow');
                    $("html,body").animate({scrollTop:0},"fast");
                    end_loader();
                }
            }
        });
    });
});
</script>
