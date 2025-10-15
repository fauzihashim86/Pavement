<?php
include "security.php";
if(isset($_POST['user']) && isset($_POST['password'])) {
  $username = $_POST['user'];
  $password = $_POST['password'];
  $ldapconn = ldap_connect("ldap://172.17.0.31");
  if($ldapconn) {
    $ldaprdn = "alloymtd\\".$username;
    $ldapbind = @ldap_bind($ldapconn,$ldaprdn,$password);
    if($ldapbind) {
      $result = executeQuery("SELECT *,(SELECT supervisor_name FROM eleave_v4.supervisor WHERE supervisor.supervisor_id=employee.supervisor_id) AS supervisorName,
              (SELECT supervisor_name FROM eleave_v4.supervisor WHERE supervisor.supervisor_id=employee.immediate_supid) AS immediateName,
              (SELECT grp_name FROM eleave_v4.group_comp where id=employee_grpcompany)AS comp,
              (SELECT s.job_grade FROM eleave_v4.status s INNER JOIN eleave_v4.entitlement e ON s.entitle_id=e.id WHERE s.employee_id=employee.employee_id) AS grade FROM eleave_v4.user
              INNER JOIN eleave_v4.employee ON user.id=employee.user_id
              INNER JOIN eleave_v4.company ON employee.employee_company=company.id
              INNER JOIN access ON access_user_id=user_id
              WHERE user.username='$username'");
      if($result->rowCount() > 0){
        $row = $result->fetch();
        $_SESSION["login"]["username"] = $username;
        $_SESSION["login"]["password"] = $password;
        $_SESSION["login"]["id"] = $row['user_id'];
        $_SESSION["login"]["name"] = $row['employee_name'];
        $_SESSION["login"]["level"] = $row['level'];
        $_SESSION["login"]["category"] = $row['employee_category'];
        $_SESSION["login"]["admin"] = $row['access_level'];
        header("Location: ./");
      } else {
        $_SESSION["error"] = "access";
        header("Location: ./");
      }
    } else {
      $_SESSION["error"] = "true";
      header("Location: ./");
    }
  } else {
    $_SESSION["error"] = "true";
    header("Location: ./");
  }
} else if(isset($_POST['pass'])) {
  if($_SESSION["login"]["password"] == $_POST['pass']) {
    unset($_SESSION['lock']);
    header("Location: ./");
  } else {
    $_SESSION["error"] = "true";
    header("Location: ./");
  }
} else {
  if(isset($_SESSION['lock'])) {
    session_destroy();
  } else {
    $_SESSION["error"] = "true";
  }
  header("Location: ./");
}
?>
