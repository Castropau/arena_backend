<?php
require_once('../../config.php');
Class Master extends DBConnection {
	private $settings;
	public function __construct(){
		global $_settings;
		$this->settings = $_settings;
		parent::__construct();
	}
	public function __destruct(){
		parent::__destruct();
	}
	function capture_err(){
		if(!$this->conn->error)
			return false;
		else{
			$resp['status'] = 'failed';
			$resp['error'] = $this->conn->error;
			return json_encode($resp);
			exit;
		}
	}
	function delete_img(){
		extract($_POST);
		if(is_file($path)){
			if(unlink($path)){
				$resp['status'] = 'success';
			}else{
				$resp['status'] = 'failed';
				$resp['error'] = 'failed to delete '.$path;
			}
		}else{
			$resp['status'] = 'failed';
			$resp['error'] = 'Unkown '.$path.' path';
		}
		return json_encode($resp);
	}
	function save_post(){
		if(empty($_POST['id'])){
			$_POST['member_id'] = $this->settings->userdata('id');
			$prefix = date("Ymd");
			$code = sprintf("%'.04d", 1);
			if(!is_dir(base_app."uploads/posts/"))
				mkdir(base_app."uploads/posts/");
	
			while(true){
				if(is_dir(base_app."uploads/posts/".$prefix.$code."/")){
					$code = sprintf("%'.04d", abs($code) + 1);
				}else{
					mkdir(base_app."uploads/posts/".$prefix.$code."/");
					$file_path = "uploads/posts/".$prefix.$code."/";
					$_POST['upload_path'] = $file_path;
	
					break;
				}
			}
		}else{
	
		}
		extract($_POST);
		$data = "";
		foreach($_POST as $k =>$v){
			if(!in_array($k,array('id'))){
				if(!empty($data)) $data .=",";
				$v = $this->conn->real_escape_string($v);
				$data .= " `{$k}`='{$v}' ";
			}
		}
		if(empty($id)){
			$sql = "INSERT INTO `post_list` SET {$data} ";
		}else{
			$sql = "UPDATE `post_list` SET {$data} WHERE id = '{$id}' ";
		}
		$save = $this->conn->query($sql);
		if($save){
			$aid = !empty($id) ? $id : $this->conn->insert_id;
			$resp['status'] = 'success';
			$resp['aid'] = $aid;
	
			if(empty($id))
				$resp['msg'] = "New Post successfully saved.";
			else
				$resp['msg'] = " Post successfully updated.";
	
			if(isset($_FILES['img']) && count($_FILES['img']['tmp_name']) > 0){
				$err='';
				if(!is_dir(base_app.$file_path))
					mkdir(base_app.$file_path);
				foreach($_FILES['img']['tmp_name'] as $k => $v){
					if(!empty($_FILES['img']['tmp_name'][$k])){
						$accept = array('image/jpeg','image/png');
						if(!in_array($_FILES['img']['type'][$k],$accept)){
							$err = "Image file type is invalid";
							break;
						}
	
						$fname = $_FILES['img']['name'][$k];
						$upload_path = base_app.$file_path.$fname;
	
						move_uploaded_file($_FILES['img']['tmp_name'][$k], $upload_path);
	
						$this->conn->query("INSERT INTO `post_images` (`post_id`, `image_path`) VALUES ('{$aid}', '{$upload_path}')");
					}
				}
				if(!empty($err)){
					$resp['status'] = 'failed';
					$resp['msg'] = $err;
				}
			}
		}else{
			$resp['status'] = 'failed';
			$resp['err'] = $this->conn->error."[{$sql}]";
		}
		if($resp['status'] == 'success')
			$this->settings->set_flashdata('success',$resp['msg']);
			return json_encode($resp);
	}
	
	function delete_post(){
		extract($_POST);
		$path = $this->conn->query("SELECT upload_path from `post_list` where id = '{$id}'")->fetch_array()[0];
		$del = $this->conn->query("DELETE FROM `post_list` where id = '{$id}'");
		if($del){
			$resp['status'] = 'success';
			$this->settings->set_flashdata('success'," Post successfully deleted.");
			if(is_dir(base_app.$path)){
				$fopen = scandir(base_app.$path);
				foreach($fopen as $file){
					if(!in_array($file, ['.', '..']) && is_file(base_app.$path.$file)){
						unlink(base_app.$path.$file);
					}
				}
				rmdir(base_app.$path);
			}
		}else{
			$resp['status'] = 'failed';
			$resp['error'] = $this->conn->error;
		}
		return json_encode($resp);

	}
	function update_post_status(){
		extract($_POST);
		$update = $this->conn->query("UPDATE `post_list` set `status` = '{$status}' where id = '{$id}' ");
		if($update){
			$resp['status'] = 'success';
			$resp['msg'] = 'post\'s Status has been updated successfully.';
		}else{
			$resp['status'] = 'failed';
			$resp['msg'] = $this->conn->error;
		}
		if($resp['status'])
		$this->settings->set_flashdata('success', $resp['msg']);
		return json_encode($resp);
	}
	function update_like(){
		extract($_POST);
		if($status == 1){
			$sql = "INSERT INTO `like_list` set post_id = '{$post_id}', member_id = '{$this->settings->userdata('id')}'";
		}else{
			$sql = "DELETE FROM `like_list` where post_id = '{$post_id}' and member_id = '{$this->settings->userdata('id')}'";
		}
		$process = $this->conn->query($sql);
		if($process){
			$resp['status'] = 'success';
			$resp['likes'] = $this->conn->query("SELECT member_id FROM `like_list` where post_id = '{$post_id}'  ")->num_rows;
		}else{
			$resp['status'] = 'failed';
			$resp['error'] = $this->conn->error;
		}
		return json_encode($resp);
	}
	function save_comment(){
		extract($_POST);
		$sql = "INSERT INTO `comment_list` set post_id = '{$post_id}', member_id = '{$this->settings->userdata('id')}', `message` = '{$comment}'";
		$process = $this->conn->query($sql);
		if($process){
			$resp['status'] = 'success';
			$resp['comments'] = $this->conn->query("SELECT member_id FROM `comment_list` where post_id = '{$post_id}'  ")->num_rows;
		}else{
			$resp['status'] = 'failed';
			$resp['error'] = $this->conn->error;
		}
		return json_encode($resp);
	}
	function delete_comment(){
		extract($_POST);
		$del = $this->conn->query("DELETE FROM `comment_list` where id = '{$id}'");
		if($del){
			$resp['status'] = 'success';
			$this->settings->set_flashdata('success'," Comment successfully deleted.");
		}else{
			$resp['status'] = 'failed';
			$resp['error'] = $this->conn->error;
		}
		return json_encode($resp);

	}
}

$Master = new Master();
$action = !isset($_GET['f']) ? 'none' : strtolower($_GET['f']);
$sysset = new SystemSettings();
switch ($action) {
	case 'delete_img':
		echo $Master->delete_img();
	break;
	case 'save_post':
		echo $Master->save_post();
	break;
	case 'delete_post':
		echo $Master->delete_post();
	break;
	case 'update_post_status':
		echo $Master->update_post_status();
	break;
	case 'update_like':
		echo $Master->update_like();
	break;
	case 'save_comment':
		echo $Master->save_comment();
	break;
	case 'delete_comment':
		echo $Master->delete_comment();
	break;
	default:
		// echo $sysset->index();
		break;
}