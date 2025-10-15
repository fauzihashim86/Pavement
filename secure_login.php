<?php
if(session_id() == '') {
	session_start();
}
function verifyToken($expires, $content) {
    $APP_SECRET_KEY = 'e-central';
    $tokenData = array('expires' => $expires, 'content' => $content, 'ip' => $_SERVER['REMOTE_ADDR']);
    $serialized = json_encode($tokenData);
    return hash_hmac('sha256',$serialized, $APP_SECRET_KEY);
}
function decrypt($string,$secret_key) {
  $output = false;
  $encrypt_method = "AES-256-CBC";
  $secret_iv = 'e-central';
  $key = hash('sha256', $secret_key);
  $iv = substr(hash('sha256', $secret_iv), 0, 16);
  $output = openssl_decrypt(base64_decode($string), $encrypt_method, $key, 0, $iv);
  return $output;
}
$providedToken = $_GET['token'];
$providedExpires = (int)$_GET['expired'];
$verificationToken = verifyToken($providedExpires, 'Pavement Management System');
$msg = "";
if (time() > $providedExpires) {
  $msg = 'Token has expired.';
} else if($verificationToken !== $providedToken) {
  $msg = 'Bad Token';
} else {
	$ldapconn = ldap_connect("ldap://172.17.0.31");
  $user = decrypt($_GET['u'],$_GET['token']);
  $pass = decrypt($_GET['p'],$_GET['token']);
  if($ldapconn) {
    $ldaprdn = "alloymtd\\".$user;
    $ldapbind = @ldap_bind($ldapconn,$ldaprdn,$pass);
    if($ldapbind) {
			$username = "root";
			$servername = "172.17.0.34";
			$password = "c!P@pK4u";
			$dbname = "pavement";
			$pdo = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8",$username,$password);
	    $result = $pdo->query("SELECT *,(SELECT supervisor_name FROM eleave_v4.supervisor WHERE supervisor.supervisor_id=employee.supervisor_id) AS supervisorName,
              (SELECT supervisor_name FROM eleave_v4.supervisor WHERE supervisor.supervisor_id=employee.immediate_supid) AS immediateName,
              (SELECT grp_name FROM eleave_v4.group_comp where id=employee_grpcompany)AS comp,
              (SELECT s.job_grade FROM eleave_v4.status s INNER JOIN eleave_v4.entitlement e ON s.entitle_id=e.id WHERE s.employee_id=employee.employee_id) AS grade FROM eleave_v4.user
              INNER JOIN eleave_v4.employee ON user.id=employee.user_id
              INNER JOIN eleave_v4.company ON employee.employee_company=company.id
              INNER JOIN access ON access_user_id=employee.user_id
              WHERE user.username='$user'");
			if($result->rowCount() > 0){
        $row = $result->fetch();
        $_SESSION["login"]["username"] = $user;
        $_SESSION["login"]["password"] = $pass;
				$_SESSION["login"]["id"] = $row['user_id'];
        $_SESSION["login"]["name"] = $row['employee_name'];
        $_SESSION["login"]["level"] = $row['level'];
        $_SESSION["login"]["category"] = $row['employee_category'];
        $_SESSION["login"]["admin"] = $row['access_level'];
				$_SESSION["secure_app"] = "true";
				$pdo = null;
        header("Location: ./");
      } else {
				$pdo = null;
				$_SESSION["error"] = "access";
        header("Location: ./");
      }
    } else {
      $msg = "Invalid IDs or Password";
    }
  } else {
    $msg = "Invalid ID or Passwords";
  }
}
if($msg != "") {
	$title = "Pavement Management System | MTD Apps Portal";
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title><?php echo $title;?></title>
	<link rel="apple-touch-icon" sizes="180x180" href="<?php echo "http://".$_SERVER['SERVER_NAME'];?>/central/src/images/mtd.png">
	<link rel="icon" type="image/png" sizes="32x32" href="<?php echo "http://".$_SERVER['SERVER_NAME'];?>/central/src/images/mtd.png">
	<link rel="icon" type="image/png" sizes="16x16" href="<?php echo "http://".$_SERVER['SERVER_NAME'];?>/central/src/images/mtd.png">
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
	<link rel="stylesheet" type="text/css" href="<?php echo "http://".$_SERVER['SERVER_NAME'];?>/central/src/styles/core.css">
	<link rel="stylesheet" type="text/css" href="<?php echo "http://".$_SERVER['SERVER_NAME'];?>/central/src/styles/icon-font.min.css">
	<link rel="stylesheet" type="text/css" href="<?php echo "http://".$_SERVER['SERVER_NAME'];?>/central/src/styles/style.css">
</head>
<body>
	<div class="error-page d-flex align-items-center flex-wrap justify-content-center pd-20">
		<div class="pd-10">
			<div class="error-page-wrap text-center">
				<h1>403</h1>
				<h3>ERROR: 403 FORBIDDEN</h3>
				<p><?php echo $msg;?></p>
				<div class="pt-20 mx-auto max-width-200">
          Click login button to gain access.
					<a href="./" class="btn btn-primary btn-block btn-lg">Login</a>
				</div>
			</div>
		</div>
	</div>
	<!-- js -->
	<script src="<?php echo "http://".$_SERVER['SERVER_NAME'];?>/central/src/scripts/core.js"></script>
	<script src="<?php echo "http://".$_SERVER['SERVER_NAME'];?>/central/src/scripts/script.min.js"></script>
	<script src="<?php echo "http://".$_SERVER['SERVER_NAME'];?>/central/src/scripts/process.js"></script>
	<script src="<?php echo "http://".$_SERVER['SERVER_NAME'];?>/central/src/scripts/layout-settings.js"></script>
</body>
</html>
<?php }?>
