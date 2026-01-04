<?php
require_once('../../config.php');
if(isset($_GET['id']) && $_GET['id'] > 0){
    $qry = $conn->query("SELECT l.*, concat(u.lastname,', ',u.firstname,' ',u.middlename) as `name`, lt.code, lt.name as lname 
                         FROM `leave_applications` l 
                         INNER JOIN `users` u ON l.user_id = u.id 
                         INNER JOIN `leave_types` lt ON lt.id = l.leave_type_id 
                         WHERE l.id = '{$_GET['id']}'");
    if($qry->num_rows > 0){
        foreach($qry->fetch_assoc() as $k => $v){
            $$k=$v;
        }
    }
}
?>
<div class="container-fluid">
    <form action="" id="update-status-form">
        <input type="hidden" name="id" value="<?php echo isset($id) ? $id : '' ?>">
        
        <div class="form-group">
            <label for="" class="control-label">Employee</label>
            <input type="text" class="form-control form-control-sm rounded-0" value="<?php echo isset($name) ? $name : '' ?>" readonly>
        </div>
        
        <div class="form-group">
            <label for="" class="control-label">Leave Type</label>
            <input type="text" class="form-control form-control-sm rounded-0" value="<?php echo isset($code) ? $code . ' - ' . $lname : '' ?>" readonly>
        </div>
        
        <div class="form-group">
            <label for="" class="control-label">Date Range</label>
            <input type="text" class="form-control form-control-sm rounded-0" value="<?php echo isset($date_start) ? date("M d, Y", strtotime($date_start)) . ' - ' . date("M d, Y", strtotime($date_end)) : '' ?>" readonly>
        </div>
        
        <div class="form-group">
            <label for="" class="control-label">Days</label>
            <input type="text" class="form-control form-control-sm rounded-0" value="<?php echo isset($leave_days) ? $leave_days : '' ?>" readonly>
        </div>
        
        <div class="form-group">
            <label for="" class="control-label">Reason</label>
            <textarea rows="3" class="form-control form-control-sm rounded-0" readonly><?php echo isset($reason) ? $reason : '' ?></textarea>
        </div>
        
        <div class="form-group">
            <label for="status" class="control-label">Status</label>
            <select id="status" name="status" class="form-control rounded-0" required>
                <option value="0" <?php echo (isset($status) && $status == 0) ? 'selected' : '' ?>>Pending</option>
                <option value="1" <?php echo (isset($status) && $status == 1) ? 'selected' : '' ?>>Approved</option>
                <option value="2" <?php echo (isset($status) && $status == 2) ? 'selected' : '' ?>>Rejected</option>
                <option value="3" <?php echo (isset($status) && $status == 3) ? 'selected' : '' ?>>Cancelled</option>
            </select>
        </div>
    </form>
</div>
<script>
    $(function(){
        $('#update-status-form').submit(function(e){
            e.preventDefault();
            var _this = $(this);
            $('.err-msg').remove();
            start_loader();
            
            $.ajax({
                url: _base_url_ + "classes/Master.php?f=update_application_status",
                data: new FormData($(this)[0]),
                cache: false,
                contentType: false,
                processData: false,
                method: 'POST',
                dataType: 'json',
                error: function(err){
                    console.error("AJAX Error:", err);
                    console.error("Response Text:", err.responseText);
                    alert_toast("An error occurred: " + (err.responseText || err.statusText), 'error');
                    end_loader();
                },
                success: function(resp){
                    console.log("Response:", resp);
                    
                    if(typeof resp == 'object' && resp.status == 'success'){
                        alert_toast("Status successfully updated", 'success');
                        setTimeout(function(){
                            location.reload();
                        }, 1500);
                    } else if(resp.status == 'failed' && !!resp.msg){
                        var el = $('<div>');
                        el.addClass("alert alert-danger err-msg").text(resp.msg);
                        _this.prepend(el);
                        el.show('slow');
                        end_loader();
                    } else {
                        alert_toast("An error occurred", 'error');
                        end_loader();
                        console.log(resp);
                    }
                }
            });
        });
    });
</script>