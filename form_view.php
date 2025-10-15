<?php
if(isset($_GET['r'])){
	$path_localhost="http://localhost/pavement";
	$_REAL_SCRIPT_DIR = realpath(dirname($_SERVER['SCRIPT_FILENAME']));
	// $wkhtmltopdf = "C:\Program Files\wkhtmltopdf\bin\wkhtmltopdf.exe";
	$wkhtmltopdf = "C:\Program Files\wkhtmltopdf-0.12.2.4\bin\wkhtmltopdf.exe";
	$report = $_GET['r'];
	$toll= $_GET['t'];
	$treat = $_GET['tr'];
	$year = $_GET['y'];
	$datetime_code = date("YmdHis");
	?>
	<html>
		<head>
			<title>Pavement Management System - Summary</title>
			<link rel="icon" href="src/images/mtd_logo.png" type="image/x-icon">
		</head>
		<body style="font:Normal 14px Arial;">
			<center>
				<div>
					<?php
					$getFile = "report\\$datetime_code.pdf";
					if(file_exists($getFile)) {
						?><embed src="<?php echo $getFile; ?>" width="100%" height="600px" /><?php
					} else {
						$myFile = "report\\$datetime_code.bat";
						$fh = fopen($myFile, 'w') or die("can't open file");
						$stringData = "@echo off \n \"$wkhtmltopdf\" -B 10 -L 15 -R 15 -T 10 --page-size A4 --orientation \"Portrait\" \"$path_localhost/form.php?r=$report&t=$toll&tr=$treat&y=$year\" \"$_REAL_SCRIPT_DIR\\report\\$datetime_code.pdf\" \n exit";
						// if($report == 1){
						// 	$stringData = "@echo off \n \"$wkhtmltopdf\" -B 10 -L 15 -R 15 -T 10 --page-size A4 --orientation \"Landscape\" \"$path_localhost/form.php?r=$report&t=$toll&tr=$treat&y=$year\" \"$_REAL_SCRIPT_DIR\\report\\$datetime_code.pdf\" \n exit";
						// }
						// echo $stringData;
						fwrite($fh, $stringData);
						fclose($fh);
						exec("start report\\$datetime_code.bat");
						$getFile = "report\\$datetime_code.pdf";
						?><embed src="<?php echo $getFile; ?>" width="100%" height="600px" /><?php
					}
					?>
				</div>
			</center>
		</body>
	</html>
<?php }?>
