<?php
require_once('../config.php');

class Master extends DBConnection {
    private $settings;
    private $permitted_chars;

    public function __construct(){
        global $_settings;
        $this->settings = $_settings;
        $this->permitted_chars = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        parent::__construct();
    }

    public function __destruct(){
        parent::__destruct();
    }

    function capture_err(){
        if(!$this->conn->error)
            return false;
        else
            return json_encode(['status'=>'failed','error'=>$this->conn->error]);
    }

    // ================= DEPARTMENT FUNCTIONS =================
    function save_department(){
        extract($_POST);
        $data = "";
        foreach($_POST as $k => $v){
            if(!in_array($k, ['id'])){
                $v = addslashes($v);
                if(!empty($data)) $data .=",";
                $data .= " `{$k}`='{$v}' ";
            }
        }
        $check = $this->conn->query("SELECT * FROM `department_list` WHERE `name`='{$name}' ".(!empty($id) ? " AND id != {$id}" : ""))->num_rows;
        if($check > 0) return json_encode(['status'=>'failed','msg'=>'Department already exists.']);
        $sql = empty($id) ? "INSERT INTO `department_list` SET {$data}" : "UPDATE `department_list` SET {$data} WHERE id='{$id}'";
        $save = $this->conn->query($sql);
        if($save){
            $this->settings->set_flashdata('success', empty($id) ? "New Department successfully saved." : "Department successfully updated.");
            return json_encode(['status'=>'success']);
        }
        return $this->capture_err();
    }

    function delete_department(){
        extract($_POST);
        $del = $this->conn->query("DELETE FROM `department_list` WHERE id='{$id}'");
        if($del){
            $this->settings->set_flashdata('success',"Department successfully deleted.");
            return json_encode(['status'=>'success']);
        }
        return $this->capture_err();
    }

    // ================= DESIGNATION FUNCTIONS =================
    function save_designation(){
        extract($_POST);
        $data = "";
        foreach($_POST as $k => $v){
            if(!in_array($k, ['id'])){
                $v = addslashes($v);
                if(!empty($data)) $data .=",";
                $data .= " `{$k}`='{$v}' ";
            }
        }
        $check = $this->conn->query("SELECT * FROM `designation_list` WHERE `name`='{$name}' ".(!empty($id) ? " AND id != {$id}" : ""))->num_rows;
        if($check > 0) return json_encode(['status'=>'failed','msg'=>'Designation already exists.']);
        $sql = empty($id) ? "INSERT INTO `designation_list` SET {$data}" : "UPDATE `designation_list` SET {$data} WHERE id='{$id}'";
        $save = $this->conn->query($sql);
        if($save){
            $this->settings->set_flashdata('success', empty($id) ? "New Designation successfully saved." : "Designation successfully updated.");
            return json_encode(['status'=>'success']);
        }
        return $this->capture_err();
    }

    function delete_designation(){
        extract($_POST);
        $del = $this->conn->query("DELETE FROM `designation_list` WHERE id='{$id}'");
        if($del){
            $this->settings->set_flashdata('success',"Designation successfully deleted.");
            return json_encode(['status'=>'success']);
        }
        return $this->capture_err();
    }

    // ================= LEAVE TYPE FUNCTIONS =================
    function save_leave_type(){
        extract($_POST);
        $data = "";
        foreach($_POST as $k => $v){
            if(!in_array($k, ['id'])){
                $v = addslashes($v);
                if(!empty($data)) $data .=",";
                $data .= " `{$k}`='{$v}' ";
            }
        }
        $check = $this->conn->query("SELECT * FROM `leave_types` WHERE `name`='{$name}' ".(!empty($id) ? " AND id != {$id}" : ""))->num_rows;
        if($check > 0) return json_encode(['status'=>'failed','msg'=>'Leave Type already exists.']);
        $sql = empty($id) ? "INSERT INTO `leave_types` SET {$data}" : "UPDATE `leave_types` SET {$data} WHERE id='{$id}'";
        $save = $this->conn->query($sql);
        if($save){
            $this->settings->set_flashdata('success', empty($id) ? "New Leave Type successfully saved." : "Leave Type successfully updated.");
            return json_encode(['status'=>'success']);
        }
        return $this->capture_err();
    }

    function delete_leave_type(){
        extract($_POST);
        $del = $this->conn->query("DELETE FROM `leave_types` WHERE id='{$id}'");
        if($del){
            $this->settings->set_flashdata('success',"Leave Type successfully deleted.");
            return json_encode(['status'=>'success']);
        }
        return $this->capture_err();
    }

    // ================= EMPLOYEE FUNCTIONS =================
    function save_employee(){
        foreach($_POST as $k => $v) $_POST[$k] = addslashes($v);
        extract($_POST);

        $chk = $this->conn->query("SELECT * FROM `employee_meta` WHERE meta_field='employee_id' AND meta_value='{$employee_id}' ".($id>0 ? "AND user_id!='{$id}'" : ""))->num_rows;
        if($chk > 0) return json_encode(['status'=>'failed','msg'=>'Employee ID already exists.']);

        $chk2 = $this->conn->query("SELECT * FROM `users` WHERE username='{$username}' ".($id>0 ? "AND id!='{$id}'" : ""))->num_rows;
        if($chk2 > 0) return json_encode(['status'=>'failed','msg'=>'Username is not available.']);

        $data = "";
        foreach($_POST as $k => $v){
            if(in_array($k,['firstname','lastname','middlename','username','type'])){
                if(!empty($data)) $data.=","; 
                $data .= " `{$k}`='{$v}' ";
            }
        }
        if(empty($id)) $data .= ", `password`=md5('{$employee_id}')";

        $sql1 = empty($id) ? "INSERT INTO `users` SET {$data}" : "UPDATE `users` SET {$data} WHERE id='{$id}'";
        $save1 = $this->conn->query($sql1);
        if(!$save1) return $this->capture_err();

        $user_id = empty($id) ? $this->conn->insert_id : $id;

        $this->conn->query("DELETE FROM `employee_meta` WHERE user_id='{$user_id}' AND meta_field NOT IN ('leave_type_ids','leave_type_credits')");
        $data = "";
        foreach($_POST as $k => $v){
            if(!in_array($k,['id','avatar'])){
                if(!empty($data)) $data.=","; 
                $data .= " ('{$user_id}','{$k}','{$v}') ";
            }
        }
        if(!isset($approver)) $data .= ", ('{$user_id}','approver','off')";

        $sql = "INSERT INTO `employee_meta` (`user_id`,`meta_field`,`meta_value`) VALUES {$data}";
        $save = $this->conn->query($sql);

        if($save){
            $this->settings->set_flashdata('success', empty($id) ? "New Employee successfully saved." : "Employee details successfully updated.");
            $dir = 'uploads/';
            if(!is_dir(base_app.$dir)) mkdir(base_app.$dir);

            if(isset($_FILES['img']) && !empty($_FILES['img']['tmp_name'])){
                $fname = $dir.$user_id."_user.".pathinfo($_FILES['img']['name'], PATHINFO_EXTENSION);
                if(move_uploaded_file($_FILES['img']['tmp_name'], base_app.$fname)){
                    $this->conn->query("UPDATE `users` SET `avatar`='{$fname}' WHERE id='{$user_id}'");
                    if(!empty($avatar) && is_file(base_app.$avatar)) unlink(base_app.$avatar);
                }
            }
            return json_encode(['status'=>'success','id'=>$user_id]);
        }

        return $this->capture_err();
    }

    function reset_password(){
        extract($_POST);
        $employee_id = $this->conn->query("SELECT meta_value FROM `employee_meta` WHERE meta_field='employee_id' AND user_id='{$id}'")->fetch_array()['meta_value'];
        $this->conn->query("UPDATE `users` SET `password`=md5('{$employee_id}') WHERE id='{$id}'");
        $this->settings->set_flashdata('success','User password successfully reset.');
        return json_encode(['status'=>'success']);
    }

    function delete_employee(){
        extract($_POST);
        $del1 = $this->conn->query("DELETE FROM `employee_meta` WHERE user_id='{$id}'");
        $del2 = $this->conn->query("DELETE FROM `users` WHERE id='{$id}'");
        if($del1 && $del2){
            $this->settings->set_flashdata('success',"Employee successfully deleted.");
            return json_encode(['status'=>'success']);
        }
        return $this->capture_err();
    }

    // ================= LEAVE APPLICATION FUNCTIONS =================
    function save_application(){
        extract($_POST);
        if(!isset($user_id, $leave_type_id, $date_start, $reason))
            return json_encode(['status'=>'failed','msg'=>'Please fill all required fields.']);

        $type = isset($type) ? intval($type) : 1;
        $date_end = ($type==2) ? $date_start : $date_end;

        $dStart = date("Y-m-d", strtotime($date_start));
        $dEnd = date("Y-m-d", strtotime($date_end));
        $days = ($type==2) ? 0.5 : ( (strtotime($dEnd)-strtotime($dStart))/86400 + 1 );

        if(isset($id) && !empty($id)){
            $updates = [
                "`user_id`='{$user_id}'",
                "`leave_type_id`='{$leave_type_id}'",
                "`type`='{$type}'",
                "`date_start`='{$dStart}'",
                "`date_end`='{$dEnd}'",
                "`leave_days`='{$days}'",
                "`reason`='".addslashes($reason)."'",
                "`date_updated`=NOW()"
            ];

            if(isset($status) && $this->settings->userdata('type') != 3){
                $status_val = intval($status);
                $updates[] = "`status`='{$status_val}'";
                if($status_val != 0){
                    $updates[] = "`approved_by`='{$this->settings->userdata('id')}'";
                }
            }

            $sql = "UPDATE `leave_applications` SET ".implode(",", $updates)." WHERE id='{$id}'";
        } else {
            $sql = "INSERT INTO `leave_applications` 
                        (user_id, leave_type_id, type, date_start, date_end, leave_days, reason, status, date_created) 
                    VALUES 
                        ('{$user_id}','{$leave_type_id}','{$type}','{$dStart}','{$dEnd}','{$days}','".addslashes($reason)."',0,NOW())";
        }

        $exec = $this->conn->query($sql);
        if($exec){
            $msg = isset($id) ? "Leave Application successfully updated." : "Leave Application successfully submitted.";
            $this->settings->set_flashdata('success', $msg);
            return json_encode(['status'=>'success']);
        }
        return $this->capture_err();
    }

    function delete_application(){
        extract($_POST);
        if(!isset($id)) return json_encode(['status'=>'failed','msg'=>'Invalid application ID.']);
        $del = $this->conn->query("DELETE FROM `leave_applications` WHERE id='{$id}'");
        if($del){
            $this->settings->set_flashdata('success',"Leave Application successfully deleted.");
            return json_encode(['status'=>'success']);
        }
        return $this->capture_err();
    }

    function update_application_status(){
        extract($_POST);
        if(!isset($id,$status)) return json_encode(['status'=>'failed','msg'=>'Invalid data.']);
        
        $status = intval($status);
        $approved_by = $this->settings->userdata('id');
        
        $sql = "UPDATE `leave_applications` SET 
                    `status`='{$status}', 
                    `approved_by`='{$approved_by}', 
                    `date_updated`=NOW() 
                WHERE id='{$id}'";
        
        $exec = $this->conn->query($sql);
        if($exec){
            $status_text = ($status == 1) ? "approved" : (($status == 2) ? "rejected" : "updated");
            $this->settings->set_flashdata('success',"Leave Application successfully {$status_text}.");
            return json_encode(['status'=>'success']);
        }
        return $this->capture_err();
    }
}

// ================= HANDLER =================
$Master = new Master();
$action = !isset($_GET['f']) ? 'none' : strtolower($_GET['f']);

switch ($action){
    case 'save_department': echo $Master->save_department(); break;
    case 'delete_department': echo $Master->delete_department(); break;
    case 'save_designation': echo $Master->save_designation(); break;
    case 'delete_designation': echo $Master->delete_designation(); break;
    case 'save_leave_type': echo $Master->save_leave_type(); break;
    case 'delete_leave_type': echo $Master->delete_leave_type(); break;
    case 'save_employee': echo $Master->save_employee(); break;
    case 'reset_password': echo $Master->reset_password(); break;
    case 'delete_employee': echo $Master->delete_employee(); break;
    case 'save_application': echo $Master->save_application(); break;
    case 'delete_application': echo $Master->delete_application(); break;
    case 'update_application_status': echo $Master->update_application_status(); break;
    default: echo json_encode(['status'=>'failed','msg'=>'Invalid action.']); break;
}
?>
