<?php
error_reporting(0);

//เชื่อต่อ Database
$con = mysqli_connect("localhost","raffjong_Raff","raffjong","raffjong_Raff");
$con->set_charset("utf8");
date_default_timezone_set('Asia/Bangkok');

function checkLogin($username,$password){
	$data = array();
	$data2 = array();
	$data3 = array();
	global $con;
	$sql = "select * from admins where username = '".$username."' AND password='".$password."'";
	$res = mysqli_query($con,$sql);
	
	while($row = mysqli_fetch_array($res)) {
		$data['id'] = $row['id'];

	}
	if (!empty($data)) {
		session_start();
		$_SESSION['id'] = $data['id'];
		$_SESSION['status'] = 1;
		echo ("<script language='JavaScript'>
			window.location.href='index.php';
			</script>");
		
	}else{
		$sql2 = "select * from takers where username='".$username."' AND password ='".$password."' AND taker_actives = '2'";
		$res2 = mysqli_query($con,$sql2);
		while($row2 = mysqli_fetch_array($res2)) {
			$data2['id'] = $row2['id'];

		}
		if (!empty($data2)) {
			session_start();
			$_SESSION['id'] = $data2['id'];
			$_SESSION['status'] = "2";
			echo ("<script language='JavaScript'>
				window.location.href='index.php';
				</script>");

		}else{
			$sql3 = "select * from users where username='".$username."' AND password ='".$password."' AND user_actives = '2'";
			$res3 = mysqli_query($con,$sql3);
			while($row3 = mysqli_fetch_array($res3)) {
				$data3['id'] = $row3['id'];

			}
			if (!empty($data3)) {
				session_start();
				$_SESSION['id'] = $data3['id'];
				$_SESSION['status'] = "3";
				echo ("<script language='JavaScript'>
					window.location.href='index.php';
					</script>");

			}else{
				echo '<script type="text/javascript">
				swal("", "ไม่สามารถเข้าสู่ระบบได้ !!", "error");
				</script>';

				echo '<meta http-equiv="refresh" content="1;url=login.php" />';
			}
		}

	}
	
	mysqli_close($con);

}

function formatDateFull($date){
	if($date=="0000-00-00"){
		return "";
	}
	if($date=="")
		return $date;
	$raw_date = explode("-", $date);
	return  $raw_date[2] . "/" . $raw_date[1] . "/" . $raw_date[0];
}

function getAdmin($id){

	global $con;

	$res = mysqli_query($con,"SELECT * FROM admins WHERE id = '".$id."'");
	$result=mysqli_fetch_array($res,MYSQLI_ASSOC);
	return $result;

	mysqli_close($con);

}

function getTaker($id){

	global $con;

	$res = mysqli_query($con,"SELECT * FROM takers WHERE id = '".$id."'");
	$result=mysqli_fetch_array($res,MYSQLI_ASSOC);
	return $result;

	mysqli_close($con);

}

function getUser($id){

	global $con;

	$res = mysqli_query($con,"SELECT * FROM users WHERE id = '".$id."'");
	$result=mysqli_fetch_array($res,MYSQLI_ASSOC);
	return $result;

	mysqli_close($con);

}
function logout(){
	session_start();
	session_unset();
	session_destroy();
	echo ("<script language='JavaScript'>
		window.location.href='index.php';
		</script>");
	exit();
}

function getCheckEmail($email){

	global $con;

	$res = mysqli_query($con,"SELECT count(*) as numEmail FROM users WHERE email = '".$email."'");
	$result=mysqli_fetch_array($res,MYSQLI_ASSOC);
	return $result;

	mysqli_close($con);

}

function saveRegisterTaker($username,$password,$firstname,$lastname,$telephone,$email,$taker_profile,$taker_citizen,$taker_bookbank){

	global $con;

	if(move_uploaded_file($_FILES["taker_profile"]["tmp_name"],"images/taker/".$_FILES["taker_profile"]["name"]) && move_uploaded_file($_FILES["taker_citizen"]["tmp_name"],"images/taker/".$_FILES["taker_citizen"]["name"]) && move_uploaded_file($_FILES["taker_bookbank"]["tmp_name"],"images/taker/".$_FILES["taker_bookbank"]["name"]))
	{

		$sql = "INSERT INTO takers (username, password, firstname, lastname, telephone, email, taker_profile, taker_citizen, taker_bookbank, taker_actives) VALUES('".$username."','".$password."','".$firstname."','".$lastname."','".$telephone."','".$email."','".$_FILES["taker_profile"]["name"]."','".$_FILES["taker_citizen"]["name"]."','".$_FILES["taker_bookbank"]["name"]."','1')";
		mysqli_query($con,$sql);

	}

	echo '<script type="text/javascript">
	swal("", "สมัครสมาชิกเรียบร้อย !!", "success");
	</script>';

	echo '<meta http-equiv="refresh" content="1;url=login.php" />';
	
}

function getCheckUserTaker($username){

	global $con;

	$res = mysqli_query($con,"SELECT count(*) as numUser FROM takers WHERE username = '".$username."'");
	$result=mysqli_fetch_array($res,MYSQLI_ASSOC);
	return $result;

	mysqli_close($con);

}

function getCheckUserRegister($username){

	global $con;

	$res = mysqli_query($con,"SELECT count(*) as numUser FROM users WHERE username = '".$username."'");
	$result=mysqli_fetch_array($res,MYSQLI_ASSOC);
	return $result;

	mysqli_close($con);

}

function editTaker($id,$username,$password,$firstname,$lastname,$telephone,$email,$taker_profile){

	global $con;

	if($admin_profile != null){
		if(move_uploaded_file($_FILES["taker_profile"]["tmp_name"],"images/taker/".$_FILES["taker_profile"]["name"]))
		{
			$sql="UPDATE takers SET username='".$username."',password='".$password."',firstname='".$firstname."',lastname='".$lastname."',telephone='".$telephone."',email='".$email."',taker_profile='".$_FILES["taker_profile"]["name"]."' WHERE id = '".$id."'";

		}
	}else{
		$sql="UPDATE takers SET username='".$username."',password='".$password."',firstname='".$firstname."',lastname='".$lastname."',telephone='".$telephone."',email='".$email."' WHERE id = '".$id."'";

	}

	mysqli_query($con,$sql);
	mysqli_close($con);

	echo '<script type="text/javascript">
	swal("", "แก้ไขข้อมูลเรียบร้อย !!", "success");
	</script>';

	echo '<meta http-equiv="refresh" content="1;url=manage_taker.php" />';

}

function editProfileTaker($id,$username,$password,$firstname,$lastname,$telephone,$email,$taker_profile){

	global $con;

	if($admin_profile != null){
		if(move_uploaded_file($_FILES["taker_profile"]["tmp_name"],"images/taker/".$_FILES["taker_profile"]["name"]))
		{
			$sql="UPDATE takers SET username='".$username."',password='".$password."',firstname='".$firstname."',lastname='".$lastname."',telephone='".$telephone."',email='".$email."',taker_profile='".$_FILES["taker_profile"]["name"]."' WHERE id = '".$id."'";

		}
	}else{
		$sql="UPDATE takers SET username='".$username."',password='".$password."',firstname='".$firstname."',lastname='".$lastname."',telephone='".$telephone."',email='".$email."' WHERE id = '".$id."'";

	}

	mysqli_query($con,$sql);
	mysqli_close($con);

	echo '<script type="text/javascript">
	swal("", "แก้ไขข้อมูลเรียบร้อย !!", "success");
	</script>';

	echo '<meta http-equiv="refresh" content="1;url=profile_taker.php" />';

}

function deleteTaker($id){
	global $con;

	mysqli_query($con,"DELETE FROM takers WHERE id='".$id."'");
	mysqli_close($con);
	echo '<script type="text/javascript">
	swal("", "ลบข้อมูลเรียบร้อย !!", "error");
	</script>';

	echo '<meta http-equiv="refresh" content="1;url=manage_taker.php" />';

}

function getAllTaker(){
	global $con;

	$sql = "SELECT * FROM takers ORDER BY id DESC";

	$res = mysqli_query($con,$sql);

	$data = array();
	while($row = mysqli_fetch_assoc($res)) {
		$namesArray[] = array(
			'id' => $row['id'],
			'username' => $row['username'],
			'password' => $row['password'],
			'firstname' => $row['firstname'],
			'lastname' => $row['lastname'],
			'telephone' => $row['telephone'],
			'email' => $row['email'],
			'taker_profile' => $row['taker_profile'],
			'taker_citizen' => $row['taker_citizen'],
			'taker_actives' => $row['taker_actives'],
			'taker_bookbank' => $row['taker_bookbank']);
	}

	$data = $namesArray;

	return $data;
	mysqli_close($con);

}

function getCurrentTaker($id){

	global $con;

	$res = mysqli_query($con,"SELECT * FROM takers WHERE id = '".$id."'");
	$result=mysqli_fetch_array($res,MYSQLI_ASSOC);
	return $result;

	mysqli_close($con);

}

function saveRegisterUser($username,$password,$firstname,$lastname,$telephone,$email,$user_citizen,$user_profile){

	global $con;

	if(move_uploaded_file($_FILES["user_citizen"]["tmp_name"],"images/user/".$_FILES["user_citizen"]["name"]) 
	&& move_uploaded_file($_FILES["user_profile"]["tmp_name"],"images/user/".$_FILES["user_profile"]["name"]))
	{

		$sql = "INSERT INTO users (username, password, firstname, lastname, telephone,email, user_citizen, user_profile, user_actives) VALUES('".$username."','".$password."',
		'".$firstname."','".$lastname."','".$telephone."','".$email."','".$_FILES["user_citizen"]["name"]."','".$_FILES["user_profile"]["name"]."','1')";
		mysqli_query($con,$sql);

	}

	echo '<script type="text/javascript">
	swal("", "สมัครสมาชิกเรียบร้อย !!", "success");
	</script>';

	echo '<meta http-equiv="refresh" content="1;url=login.php" />';
	
}

function editUser($id,$username,$password,$firstname,$lastname,$telephone,$email,$user_profile){

	global $con;

	if($user_profile != null){
		if(move_uploaded_file($_FILES["user_profile"]["tmp_name"],"images/user/".$_FILES["user_profile"]["name"]))
		{
			$sql="UPDATE users SET username='".$username."',password='".$password."',firstname='".$firstname."',lastname='".$lastname."',telephone='".$telephone."',email='".$email."',user_profile='".$_FILES["user_profile"]["name"]."' WHERE id = '".$id."'";

		}
	}else{
		$sql="UPDATE users SET username='".$username."',password='".$password."',firstname='".$firstname."',lastname='".$lastname."',telephone='".$telephone."',email='".$email."' WHERE id = '".$id."'";

	}
	mysqli_query($con,$sql);
	
	mysqli_close($con);

	echo '<script type="text/javascript">
		swal("", "แก้ไขข้อมูลเรียบร้อย !!", "success");
	</script>';

	echo '<meta http-equiv="refresh" content="1;url=manage_user.php" />';
	
}

function editProfileUser($id,$username,$password,$firstname,$lastname,$telephone,$email,$user_profile){

	global $con;

	if($user_profile != null){
		if(move_uploaded_file($_FILES["user_profile"]["tmp_name"],"images/user/".$_FILES["user_profile"]["name"]))
		{
			$sql="UPDATE users SET username='".$username."',password='".$password."',firstname='".$firstname."',lastname='".$lastname."',telephone='".$telephone."',email='".$email."',user_profile='".$_FILES["user_profile"]["name"]."' WHERE id = '".$id."'";

		}
	}else{
		$sql="UPDATE users SET username='".$username."',password='".$password."',firstname='".$firstname."',lastname='".$lastname."',telephone='".$telephone."',email='".$email."' WHERE id = '".$id."'";

	}
	mysqli_query($con,$sql);
	
	mysqli_close($con);

	echo '<script type="text/javascript">
		swal("", "แก้ไขข้อมูลเรียบร้อย !!", "success");
	</script>';

	echo '<meta http-equiv="refresh" content="1;url=profile_user.php" />';
	
}

function deleteUser($id){
	global $con;

	mysqli_query($con,"DELETE FROM users WHERE id='".$id."'");
	mysqli_close($con);
	echo '<script type="text/javascript">
	swal("", "ลบข้อมูลเรียบร้อย !!", "error");
	</script>';

	echo '<meta http-equiv="refresh" content="1;url=manage_user.php" />';

}

function getAllUser(){
	global $con;

	$sql = "SELECT * FROM users ORDER BY id DESC";

	$res = mysqli_query($con,$sql);

	$data = array();
	while($row = mysqli_fetch_assoc($res)) {
		$namesArray[] = array(
			'id' => $row['id'],
			'username' => $row['username'],
			'password' => $row['password'],
			'firstname' => $row['firstname'],
			'lastname' => $row['lastname'],
			'telephone' => $row['telephone'],
			'email' => $row['email'],
			'user_citizen' => $row['user_citizen'],
			'user_actives' => $row['user_actives'],
			'user_profile' => $row['user_profile']);
	}

	$data = $namesArray;

	return $data;
	mysqli_close($con);

}

function getCurrentUser($id){

	global $con;

	$res = mysqli_query($con,"SELECT * FROM users WHERE id = '".$id."'");
	$result=mysqli_fetch_array($res,MYSQLI_ASSOC);
	return $result;

	mysqli_close($con);

}

function saveAdmin($username,$password,$firstname,$lastname,$telephone,$email,$admin_profile){
	
	global $con;

	if($admin_profile != null){
		if(move_uploaded_file($_FILES["admin_profile"]["tmp_name"],"images/admin/".$_FILES["admin_profile"]["name"]))
		{

			$sql = "INSERT INTO admins (username, password, firstname, lastname, telephone, email, admin_profile) VALUES('".$username."','".$password."','".$firstname."','".$lastname."','".$telephone."','".$email."','".$_FILES["admin_profile"]["name"]."')";
			
			
		}
	}else{
		$sql = "INSERT INTO admins (username, password, firstname, lastname, telephone, email) VALUES('".$username."','".$password."','".$firstname."','".$lastname."','".$telephone."','".$email."')";
	}
	mysqli_query($con,$sql);
	mysqli_close($con);
	echo '<script type="text/javascript">
	swal("", "บันทึกข้อมูลเรียบร้อย !!", "success");
	</script>';

	echo '<meta http-equiv="refresh" content="1;url=manage_admin.php" />';

}

function editAdmin($id,$username,$password,$firstname,$lastname,$telephone,$email,$admin_profile){

	global $con;

	if($admin_profile != null){
		if(move_uploaded_file($_FILES["admin_profile"]["tmp_name"],"images/admin/".$_FILES["admin_profile"]["name"]))
		{
			$sql="UPDATE admins SET username='".$username."',password='".$password."',firstname='".$firstname."',lastname='".$lastname."',telephone='".$telephone."',email='".$email."',admin_profile='".$_FILES["admin_profile"]["name"]."' WHERE id = '".$id."'";

		}
	}else{
		$sql="UPDATE admins SET username='".$username."',password='".$password."',firstname='".$firstname."',lastname='".$lastname."',telephone='".$telephone."',email='".$email."' WHERE id = '".$id."'";

	}

	mysqli_query($con,$sql);
	mysqli_close($con);

	echo '<script type="text/javascript">
	swal("", "แก้ไขข้อมูลเรียบร้อย !!", "success");
	</script>';

	echo '<meta http-equiv="refresh" content="1;url=manage_admin.php" />';

}


function editProfileAdmin($id,$username,$password,$firstname,$lastname,$telephone,$email,$admin_profile){

	global $con;

	if($admin_profile != null){
		if(move_uploaded_file($_FILES["admin_profile"]["tmp_name"],"images/admin/".$_FILES["admin_profile"]["name"]))
		{
			$sql="UPDATE admins SET username='".$username."',password='".$password."',firstname='".$firstname."',lastname='".$lastname."',telephone='".$telephone."',email='".$email."',admin_profile='".$_FILES["admin_profile"]["name"]."' WHERE id = '".$id."'";

		}
	}else{
		$sql="UPDATE admins SET username='".$username."',password='".$password."',firstname='".$firstname."',lastname='".$lastname."',telephone='".$telephone."',email='".$email."' WHERE id = '".$id."'";

	}

	mysqli_query($con,$sql);
	mysqli_close($con);

	echo '<script type="text/javascript">
	swal("", "แก้ไขข้อมูลเรียบร้อย !!", "success");
	</script>';

	echo '<meta http-equiv="refresh" content="1;url=profile_admin.php" />';

}

function deleteAdmin($id){
	global $con;

	mysqli_query($con,"DELETE FROM admins WHERE id='".$id."'");
	mysqli_close($con);
	echo '<script type="text/javascript">
	swal("", "ลบข้อมูลเรียบร้อย !!", "error");
	</script>';

	echo '<meta http-equiv="refresh" content="1;url=manage_admin.php" />';

}

function getAllAdmin(){
	global $con;

	$sql = "SELECT * FROM admins ORDER BY id DESC";

	$res = mysqli_query($con,$sql);

	$data = array();
	while($row = mysqli_fetch_assoc($res)) {
		$namesArray[] = array(
			'id' => $row['id'],
			'username' => $row['username'],
			'password' => $row['password'],
			'firstname' => $row['firstname'],
			'lastname' => $row['lastname'],
			'telephone' => $row['telephone'],
			'email' => $row['email'],
			'admin_profile' => $row['admin_profile']);
	}

	$data = $namesArray;

	return $data;
	mysqli_close($con);

}

function getCurrentAdmin($id){

	global $con;

	$res = mysqli_query($con,"SELECT * FROM admins WHERE id = '".$id."'");
	$result=mysqli_fetch_array($res,MYSQLI_ASSOC);
	return $result;

	mysqli_close($con);

}

function saveStore($store_name,$store_detail,$store_phone,$store_image,$chair_type,$chair_amount){

	global $con;

	if($store_image != null){
		if(move_uploaded_file($_FILES["store_image"]["tmp_name"],"images/store/".$_FILES["store_image"]["name"]))
		{
			$sql = "INSERT INTO stores (store_name, store_detail, store_phone, store_image) VALUES('".$store_name."','".$store_detail."','".$store_phone."','".$_FILES["store_image"]["name"]."')";
		}
	}else{
		$sql = "INSERT INTO stores (store_name, store_detail, store_phone) VALUES('".$store_name."','".$store_detail."','".$store_phone."')";
	}

	mysqli_query($con,$sql);

	$last_id = $con->insert_id;
	
	foreach( $chair_type as $key => $ct ) {
		if ($ct != "") {
			$ca = $chair_amount[$key];
			$sql_detail = "INSERT INTO chairs (stores_id, chair_type, chair_amount) VALUES('".$last_id."','".$ct."','".$ca."')";
			mysqli_query($con,$sql_detail);
			
		}
	}

	mysqli_close($con);

	echo '<script type="text/javascript">
	swal("", "บันทึกข้อมูลเรียบร้อย !!", "success");
	</script>';

	echo '<meta http-equiv="refresh" content="1;url=manage_store.php" />';


}

function editStore($id,$store_name,$store_detail,$store_phone,$store_image,$chair_id,$chair_type,$chair_amount){

	global $con;

	if($store_image != null){
		if(move_uploaded_file($_FILES["store_image"]["tmp_name"],"images/store/".$_FILES["store_image"]["name"]))
		{
			$sql="UPDATE stores SET store_name='".$store_name."',store_detail='".$store_detail."',store_phone='".$store_phone."',store_image='".$_FILES["store_image"]["name"]."' WHERE id = '".$id."'";

		}
	}else{
		$sql="UPDATE stores SET store_name='".$store_name."',store_detail='".$store_detail."',store_phone='".$store_phone."' WHERE id = '".$id."'";
	}

	foreach( $chair_type as $key => $ct ) {
		$ci = $chair_id[$key];
		$ca = $chair_amount[$key];
		if ($ci != "" && $ct != "") {
			$sql_update = "UPDATE chairs SET chair_type='".$ct."',chair_amount='".$ca."' WHERE id = '".$ci."'";
			mysqli_query($con,$sql_update);
		}
		if($ci == "" && $ct != ""){
			$sql_detail = "INSERT INTO chairs (stores_id, chair_type, chair_amount) VALUES('".$id."','".$ct."','".$ca."')";
			mysqli_query($con,$sql_detail);
			
		}
	}

	mysqli_query($con,$sql);
	mysqli_close($con);

	echo '<script type="text/javascript">
	swal("", "แก้ไขข้อมูลเรียบร้อย !!", "success");
	</script>';

	echo '<meta http-equiv="refresh" content="1;url=manage_store.php" />';

}

function deleteStore($id){
	global $con;

	mysqli_query($con,"DELETE FROM stores WHERE id='".$id."'");
	mysqli_close($con);

	echo '<script type="text/javascript">
	swal("", "ลบข้อมูลเรียบร้อย !!", "error");
	</script>';

	echo '<meta http-equiv="refresh" content="1;url=manage_store.php" />';

}

function getAllStore(){
	global $con;

	$sql = "SELECT * FROM stores ORDER BY id DESC";

	$res = mysqli_query($con,$sql);

	$data = array();
	while($row = mysqli_fetch_assoc($res)) {
		$namesArray[] = array(
			'id' => $row['id'],
			'store_name' => $row['store_name'],
			'store_detail' => $row['store_detail'],
			'store_phone' => $row['store_phone'],
			'store_image' => $row['store_image']);
	}

	$data = $namesArray;

	return $data;
	mysqli_close($con);

}

function getAllChairInStore($stores_id){
	global $con;
	
	$sql = "SELECT * FROM chairs WHERE stores_id = '".$stores_id."' ORDER BY id ASC";

	$res = mysqli_query($con,$sql);

	$data = array();
	while($row = mysqli_fetch_assoc($res)) {
		$namesArray[] = array(
			'id' => $row['id'],
			'stores_id' => $row['stores_id'],
			'chair_type' => $row['chair_type'],
			'chair_amount' => $row['chair_amount']);
	}

	$data = $namesArray;

	return $data;
	mysqli_close($con);

}

function getCurrentStore($id){

	global $con;

	$res = mysqli_query($con,"SELECT * FROM stores WHERE id = '".$id."'");
	$result=mysqli_fetch_array($res,MYSQLI_ASSOC);
	return $result;

	mysqli_close($con);

}

function getCurrentChair($id){

	global $con;

	$res = mysqli_query($con,"SELECT * FROM chairs WHERE id = '".$id."'");
	$result=mysqli_fetch_array($res,MYSQLI_ASSOC);
	return $result;

	mysqli_close($con);

}

function getAllStoreRandom(){
	global $con;

	$res = mysqli_query($con,"SELECT * FROM stores ORDER BY RAND()");

	$data = array();
	while($row = mysqli_fetch_assoc($res)) {
		$namesArray[] = array(
			'id' => $row['id'],
			'store_name' => $row['store_name'],
			'store_detail' => $row['store_detail'],
			'store_phone' => $row['store_phone'],
			'store_image' => $row['store_image']);
	}

	$data = $namesArray;

	return $data;
	mysqli_close($con);

}

function saveBooking($store_id,$users_id,$chairs_id,$amount,$receive_date,$receive_time){

	global $con;

	$arrDateNow = explode("/", $receive_date);
	$convert_receive_date = $arrDateNow[2].'-'.$arrDateNow[1].'-'.$arrDateNow[0];

	$sql = "INSERT INTO bookings (store_id, users_id, chairs_id, amount, receive_date, receive_time, nng_status, takers_id)VALUES('".$store_id."','".$users_id."','".$chairs_id."','".$amount."','".$convert_receive_date."','".$receive_time."','1','0')";

	mysqli_query($con,$sql);

	mysqli_close($con);

	echo '<script type="text/javascript">
	swal("", "บันทึกการจองเรียบร้อย !!", "success");
	</script>';

	echo '<meta http-equiv="refresh" content="1;url=history_booking.php" />';

}

function getHistoryBookingUser($users_id){
	global $con;

	$sql = "SELECT *,b.id as bid 
	FROM bookings b 
	LEFT JOIN stores s ON b.store_id = s.id
	LEFT JOIN users u ON b.users_id = u.id
	WHERE b.users_id = '".$users_id."' 
	ORDER BY b.id DESC";

	$res = mysqli_query($con,$sql);

	$data = array();
	while($row = mysqli_fetch_assoc($res)) {
		$namesArray[] = array(
			'id' => $row['bid'],
			'username' => $row['username'],
			'password' => $row['password'],
			'firstname' => $row['firstname'],
			'lastname' => $row['lastname'],
			'telephone' => $row['telephone'],
			'email' => $row['email'],
			'store_id' => $row['store_id'],
			'users_id' => $row['users_id'],
			'store_name' => $row['store_name'],
			'store_detail' => $row['store_detail'],
			'store_phone' => $row['store_phone'],
			'store_image' => $row['store_image'],
			'table_number' => $row['table_number'],
			'amount' => $row['amount'],
			'receive_date' => $row['receive_date'],
			'receive_time' => $row['receive_time'],
			'takers_id' => $row['takers_id'],
			'booking_status' => $row['booking_status']);
	}

	$data = $namesArray;

	return $data;
	mysqli_close($con);

}

function getHistoryBookingDetail($bookings_id){

	global $con;

	$sql = "SELECT *,b.id as bid 
	FROM bookings b 
	LEFT JOIN stores s ON b.store_id = s.id
	LEFT JOIN users u ON b.users_id = u.id
	WHERE b.id = '".$bookings_id."' 
	ORDER BY b.id DESC";

	$res = mysqli_query($con,$sql);
	$result=mysqli_fetch_array($res,MYSQLI_ASSOC);
	return $result;

	mysqli_close($con);

}

function getAllPending(){
	global $con;

	
	$sql = "SELECT *,b.id as bid 
	FROM bookings b 
	LEFT JOIN stores s ON b.store_id = s.id
	LEFT JOIN users u ON b.users_id = u.id
	WHERE b.booking_status = '1' 
	ORDER BY b.id DESC";
	//
	$res = mysqli_query($con,$sql);

	$data = array();
	while($row = mysqli_fetch_assoc($res)) {
		$namesArray[] = array(
			'id' => $row['bid'],
			'username' => $row['username'],
			'password' => $row['password'],
			'firstname' => $row['firstname'],
			'lastname' => $row['lastname'],
			'telephone' => $row['telephone'],
			'email' => $row['email'],
			'store_id' => $row['store_id'],
			'users_id' => $row['users_id'],
			'store_name' => $row['store_name'],
			'store_detail' => $row['store_detail'],
			'store_phone' => $row['store_phone'],
			'store_image' => $row['store_image'],
			'table_number' => $row['table_number'],
			'amount' => $row['amount'],
			'receive_date' => $row['receive_date'],
			'receive_time' => $row['receive_time'],
			'takers_id' => $row['takers_id'],
			'booking_status' => $row['booking_status']);
	}

	$data = $namesArray;

	return $data;
	mysqli_close($con);

}


function confirmBooking($users_id,$booking_id,$chairs_id,$chair_amount){

	global $con;
	$sql="UPDATE bookings SET booking_status='2',takers_id='".$users_id."' WHERE id = '".$booking_id."'";
	mysqli_query($con,$sql);
	$bal = $chair_amount - 1;
	$sql_chair = "UPDATE chairs SET chair_amount='".$bal."' WHERE id = '".$chairs_id."'";
	mysqli_query($con,$sql_chair);
	
	mysqli_close($con);

	echo '<script type="text/javascript">
		swal("", "บันทึกข้อมูลเรียบร้อย !!", "success");
	</script>';

	echo '<meta http-equiv="refresh" content="1;url=check_pending.php" />';
	
}

function cancelBookingUser($booking_id){

	global $con;
	$sql="UPDATE bookings SET booking_status='0' WHERE id = '".$booking_id."'";

	mysqli_query($con,$sql);
	
	mysqli_close($con);

	echo '<script type="text/javascript">
	swal("", "ยกเลิกการจองเรียบร้อย !!", "error");
	</script>';

	echo '<meta http-equiv="refresh" content="1;url=history_booking.php" />';
	
}


function getHistoryBookingAccept($takers_id){
	global $con;

	$sql = "SELECT *,b.id as bid 
	FROM bookings b 
	LEFT JOIN stores s ON b.store_id = s.id
	LEFT JOIN users u ON b.users_id = u.id
	WHERE b.takers_id = '".$takers_id."' AND (b.booking_status <> '0' OR b.booking_status <> '1')
	ORDER BY b.id DESC";

	$res = mysqli_query($con,$sql);

	$data = array();
	while($row = mysqli_fetch_assoc($res)) {
		$namesArray[] = array(
			'id' => $row['bid'],
			'username' => $row['username'],
			'password' => $row['password'],
			'firstname' => $row['firstname'],
			'lastname' => $row['lastname'],
			'telephone' => $row['telephone'],
			'email' => $row['email'],
			'store_id' => $row['store_id'],
			'users_id' => $row['users_id'],
			'store_name' => $row['store_name'],
			'store_detail' => $row['store_detail'],
			'store_phone' => $row['store_phone'],
			'store_image' => $row['store_image'],
			'table_number' => $row['table_number'],
			'amount' => $row['amount'],
			'receive_date' => $row['receive_date'],
			'receive_time' => $row['receive_time'],
			'takers_id' => $row['takers_id'],
			'booking_status' => $row['booking_status']);
	}

	$data = $namesArray;

	return $data;
	mysqli_close($con);

}

function cancelBookingTaker($booking_id){

	global $con;
	$sql="UPDATE bookings SET booking_status='1' WHERE id = '".$booking_id."'";

	mysqli_query($con,$sql);
	
	mysqli_close($con);

	echo '<script type="text/javascript">
	swal("", "ยกเลิกการงานเรียบร้อย !!", "error");
	</script>';

	echo '<meta http-equiv="refresh" content="1;url=history_accept.php" />';
	
}

function completeBooking($booking_id){

	global $con;
	$sql="UPDATE bookings SET booking_status='3' WHERE id = '".$booking_id."'";

	mysqli_query($con,$sql);
	
	mysqli_close($con);

	echo '<script type="text/javascript">
	swal("", "บันทึกข้อมูลเรียบร้อย !!", "success");
	</script>';

	echo '<meta http-equiv="refresh" content="1;url=history_accept.php" />';
	
}

function getAllBooking(){
	global $con;

	$sql = "SELECT *,b.id as bid 
	FROM bookings b 
	LEFT JOIN stores s ON b.store_id = s.id
	LEFT JOIN users u ON b.users_id = u.id 
	ORDER BY b.id DESC";

	$res = mysqli_query($con,$sql);

	$data = array();
	while($row = mysqli_fetch_assoc($res)) {
		$namesArray[] = array(
			'id' => $row['bid'],
			'username' => $row['username'],
			'password' => $row['password'],
			'firstname' => $row['firstname'],
			'lastname' => $row['lastname'],
			'telephone' => $row['telephone'],
			'email' => $row['email'],
			'store_id' => $row['store_id'],
			'users_id' => $row['users_id'],
			'store_name' => $row['store_name'],
			'store_detail' => $row['store_detail'],
			'store_phone' => $row['store_phone'],
			'store_image' => $row['store_image'],
			'table_number' => $row['table_number'],
			'amount' => $row['amount'],
			'receive_date' => $row['receive_date'],
			'receive_time' => $row['receive_time'],
			'takers_id' => $row['takers_id'],
			'booking_status' => $row['booking_status']);
	}

	$data = $namesArray;

	return $data;
	mysqli_close($con);

}

function cancelUser($id){

	global $con;
	$sql="UPDATE users SET user_actives='0' WHERE id = '".$id."'";

	mysqli_query($con,$sql);
	
	mysqli_close($con);

	echo '<script type="text/javascript">
	swal("", "ยกเลิกการงานเรียบร้อย !!", "error");
	</script>';

	echo '<meta http-equiv="refresh" content="1;url=manage_user.php" />';
	
}

function completeUser($id){

	global $con;
	$sql="UPDATE users SET user_actives='2' WHERE id = '".$id."'";

	mysqli_query($con,$sql);
	
	mysqli_close($con);

	echo '<script type="text/javascript">
	swal("", "บันทึกข้อมูลเรียบร้อย !!", "success");
	</script>';

	echo '<meta http-equiv="refresh" content="1;url=manage_user.php" />';
	
}

function cancelTaker($id){

	global $con;
	$sql="UPDATE takers SET taker_actives='0' WHERE id = '".$id."'";

	mysqli_query($con,$sql);
	
	mysqli_close($con);

	echo '<script type="text/javascript">
	swal("", "ยกเลิกการงานเรียบร้อย !!", "error");
	</script>';

	echo '<meta http-equiv="refresh" content="1;url=manage_taker.php" />';
	
}

function completeTaker($id){

	global $con;
	$sql="UPDATE takers SET taker_actives='2' WHERE id = '".$id."'";

	mysqli_query($con,$sql);
	
	mysqli_close($con);

	echo '<script type="text/javascript">
	swal("", "บันทึกข้อมูลเรียบร้อย !!", "success");
	</script>';

	echo '<meta http-equiv="refresh" content="1;url=manage_taker.php" />';
	
}

function getAllStoreTaker(){
	global $con;

	$yThai = date("Y")+543;
	$dateNow = $yThai.date("-m-d");
	
	
	$sql = "SELECT *,s.id as sid 
	FROM  bookings b
	LEFT JOIN stores s ON b.store_id = s.id
	WHERE DATE(b.receive_date) = '".$dateNow."' AND b.booking_status = '1'
	ORDER BY b.receive_time ASC";

	/* $sql = "SELECT *,s.id as sid 
	FROM  bookings b
	LEFT JOIN stores s ON b.store_id = s.id
	WHERE b.booking_status = '1'
	ORDER BY b.receive_time ASC"; */

	$res = mysqli_query($con,$sql);

	$data = array();
	while($row = mysqli_fetch_assoc($res)) {
		$namesArray[] = array(
			'id' => $row['sid'],
			'store_name' => $row['store_name'],
			'store_detail' => $row['store_detail'],
			'store_phone' => $row['store_phone'],
			'store_image' => $row['store_image']);
	}

	$data = $namesArray;

	return $data;
	mysqli_close($con);

}
?>