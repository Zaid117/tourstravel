<?php
/* 
File Name: config.php
Author:  Zaid Rehmatpure
Description: This file contains basic configurations and some functions for ease of PHP coding.
*/

require("server.php");
require("variables.php");

// ==================================== I. BASIC CONFIGURATION ====================================

// ------------ PHPMailer ------------
require('vendor/autoload.php');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// --> Debug Mode True Make It False while in Production
debug(True);

// ------------ Start Session ------------
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
ob_start();

// ------------ MySQL Connection ------------
$mysqli = new mysqli(SERVER, USERNAME, PASSWORD, DATABASE);
if ($mysqli->connect_errno)
    echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " . $mysqli->connect_error;

// ------------ Email Configuration ------------
define("notificationEmail", "test1@hertzsoft.com");

// ------------ REQUEST_URL ------------
if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
    $REQUEST_URL = "https://" . $_SERVER['SERVER_NAME'] . $_SERVER['REQUEST_URI'];
} else {
    $REQUEST_URL = "http://" . $_SERVER['SERVER_NAME'] . $_SERVER['REQUEST_URI'];
}

// ------------ SESSION ENCRYPTED VARIBLES ------------
define('AID', Encrypt('AID'));
define('TYPE_SESSION', Encrypt('TYPE_SESSION'));

// ------------ SHOW NOTIFICATIONS ------------
if (isset($_SESSION["notification"])) {
    $notification = explode(",", $_SESSION["notification"]);
    echo "<div class='phpMsg  msgNotice z-depth-1 bg-$notification[0]'>$notification[1]</div>";
    unset($_SESSION["notification"]);
}

// ------------ ADD JAVASCRIPT IF IT EXIST ------------
$__GETSCRIPT = null;
if (file_exists('assets/js/' . str_replace("-view", "", getOnlyPageName()) . '-crud.min.js')) {
    $__GETSCRIPT = "<script src='assets/js/" . str_replace("-view", "", getOnlyPageName()) . "-crud.min.js'></script>";
}

// ==================================== II. IMPORTANT FUNCTIONS ====================================

// ------------ 1. LOGIN FUNCTIONS ------------
// Function 1.1: Function getOS() to fetch Client Operating System
function getOS()
{
    $os_platform  = "Unknown OS Platform";
    $os_array     = array(
        '/windows nt 10/i'      =>  'Windows 10',
        '/windows nt 6.3/i'     =>  'Windows 8.1',
        '/windows nt 6.2/i'     =>  'Windows 8',
        '/windows nt 6.1/i'     =>  'Windows 7',
        '/windows nt 6.0/i'     =>  'Windows Vista',
        '/windows nt 5.2/i'     =>  'Windows Server 2003/XP x64',
        '/windows nt 5.1/i'     =>  'Windows XP',
        '/windows xp/i'         =>  'Windows XP',
        '/windows nt 5.0/i'     =>  'Windows 2000',
        '/windows me/i'         =>  'Windows ME',
        '/win98/i'              =>  'Windows 98',
        '/win95/i'              =>  'Windows 95',
        '/win16/i'              =>  'Windows 3.11',
        '/macintosh|mac os x/i' =>  'Mac OS X',
        '/mac_powerpc/i'        =>  'Mac OS 9',
        '/linux/i'              =>  'Linux',
        '/ubuntu/i'             =>  'Ubuntu',
        '/iphone/i'             =>  'iPhone',
        '/ipod/i'               =>  'iPod',
        '/ipad/i'               =>  'iPad',
        '/android/i'            =>  'Android',
        '/blackberry/i'         =>  'BlackBerry',
        '/webos/i'              =>  'Mobile'
    );
    foreach ($os_array as $regex => $value)
        if (preg_match($regex, $_SERVER['HTTP_USER_AGENT']))
            $os_platform = $value;
    return $os_platform;
}

// Function 1.2: Function getBrowser() to fetch Client Browser
function getBrowser()
{
    $browser        = "Unknown Browser";
    $browser_array = array(
        '/msie/i'      => 'Internet Explorer',
        '/firefox/i'   => 'Firefox',
        '/safari/i'    => 'Safari',
        '/chrome/i'    => 'Chrome',
        '/edge/i'      => 'Edge',
        '/opera/i'     => 'Opera',
        '/netscape/i'  => 'Netscape',
        '/maxthon/i'   => 'Maxthon',
        '/konqueror/i' => 'Konqueror',
        '/mobile/i'    => 'Handheld Browser'
    );
    foreach ($browser_array as $regex => $value)
        if (preg_match($regex, $_SERVER['HTTP_USER_AGENT']))
            $browser = $value;
    return $browser;
}

// Function 1.3: Security function loginHash() to generate a Login Hash for client.
function loginHash()
{
    return Encrypt(getBrowser() . "-@-" . getOS() . '-@-' . $_SERVER['REMOTE_ADDR']);
}

// Function 1.4: isLoggedIn() returns True/False if user is logged in or not
function isLoggedIn()
{
    return isset($_SESSION[AID]);
}

// ------------ 2. SECURITY FUNCTIONS ------------
// Function 2.1: secure() to remove SQL Injection & XSS Attacks
function secure($data, $isWYSIWYG = false)
{
    global $mysqli;
    if (!is_array($data)) {
        if ($isWYSIWYG) {
            return mysqli_real_escape_string($mysqli, str_replace("<script>", "", str_replace("</script>", "", trim($data))));
        }
        return mysqli_real_escape_string($mysqli, stripslashes(htmlentities(trim($data))));
    } else {
        $cleanArray = array();
        foreach ($data as $s) {
            array_push($cleanArray, secure($s));
        }
        return $cleanArray;
    }
}

// Function 2.2: Encrypt() to encrypt passwords using Triple MD5 Algorithm
function Encrypt($data)
{
    return md5(md5('thunkin') . secure($data) . md5('UFRZtW'));
}

// Function 2.3: openSSLEncrypt() to encrypt passwords using openssl_encrypt()
function openSSLEncrypt($data)
{
    return openssl_encrypt($data, "AES-128-CTR", "thunkin", 0, 'UFRZtW');
}

// Function 2.4: openSSLDecrypt() to decrypt passwords using openssl_decrypt()
function openSSLDecrypt($data)
{
    return openssl_decrypt($data, "AES-128-CTR", "thunkin", 0, 'UFRZtW');
}

// ------------ 3. FORMATTING FUNCTIONS ------------
// Function 3.1: formatDate() to format Dates
function formatDate($date)
{
    if (date('Y', strtotime($date)) != '-0001' && $date != NULL)
        return date('d M Y', strtotime($date));
    else
        return '-';
}

// Function 3.2: formatTime() to format Time
function formatTime($date)
{
    return date('h:i a', strtotime($date));
}

// Function 3.3: formatDateTime() to format Time
function formatDateTime($date)
{
    if (date('Y', strtotime($date)) != '-0001' && $date != NULL)
        return date('d M Y - h:i a', strtotime($date));
    else
        return '-';
}

// Function 3.4: formatMonth() to format Month
function formatMonth($date)
{
    if (date('Y', strtotime($date)) != '-0001' && $date != NULL)
        return date('M Y', strtotime($date));
    else
        return '-';
}

// Function 3.5: formatColor() to format Color
function formatColor($color)
{
    return "<i class='fas fa-circle' style='color:$color'></i> $color";
}

// ------------ 4. HELPER FUNCTIONS ------------
// Function 4.1: runQuery() to maintain a log of query and store in Database
function runQuery($sql, $printQuery = false, $addLog = true)
{
    global $mysqli, $REQUEST_URL;
    $accountID = isLoggedIn() ? $_SESSION[AID] : "0";
    if ((strpos($sql, "SELECT") >= 5) || (strpos($sql, "SELECT") === false)) {
        // if ($addLog && strpos($sql, "login_activity") === false) {
        //     $mysqli->query("INSERT INTO `query_logger` (`query`,`link`,`accountID`) VALUES ('$sql','$REQUEST_URL','$accountID')");
        // }
        $result = $mysqli->query($sql);
    } else {
        $result = $mysqli->query($sql);
    }
    if ($printQuery) echo $sql;
    return $result;
}

// Function 4.2: redirect() to redirect specified URL
function redirect($redirectURL)
{
    header("Location:$redirectURL");
    exit();
}

// Function 4.3: basePageName() to get specified Page Name
function basePageName()
{
    return str_replace('.php', '', basename($_SERVER['PHP_SELF']));
}

// Function 4.4: mailSender() to send emails - Uncomment if Mails Needed
function mailSender($to, $subject, $body, $file = NULL)
{
    try {
        $mail = new PHPMailer(true);
        $mail->SMTPDebug = 0;
        $mail->isSMTP();
        $mail->Host = 'smtp.hostinger.com';
        $mail->SMTPAuth = true;
        $mail->Username = notificationEmail;
        $mail->Password = 'Sushil@1234';
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;
        $mail->setFrom(notificationEmail, "Hire Ace Placement");
        // $mail->addAddress($to);
        $mail->addAddress('hireaceplacement@gmail.com', 'Yusuf Shaikh');
        $mail->isHTML(true);
        $mail->Subject = 'New message from contact form';
        $mail->Body = '<p>Name: ' . $_POST['name'] . '</p>' .
            '<p>Email: ' . $_POST['email'] . '</p>' .
            '<p>Phone Number: ' . $_POST['number'] . '</p>' .
            '<p>Insurance Name: ' . $_POST['insurance'] . '</p>' .
            '<p>Message: ' . $_POST['message'] . '</p>';
        if ($file != NULL) {
            $mail->addAttachment($file);
        }
        $mail->send();
        return true;
    } catch (Exception $e) {
        echo "There was an error while sending the mail but your registartion request has been submitted to us.";
        return false;
    }
    return true;
}

// Function 4.5: SMS function SMS() to send SMS email with server compatible mode
function SMS($to, $name, $link)
{
    $url = "";
    $ch = curl_init();
    curl_setopt_array($ch, array(CURLOPT_URL => $url, CURLOPT_RETURNTRANSFER => true));
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
    $test = curl_exec($ch);
    if (json_decode($test, true)['ErrorCode'] == "0") {
        return true;
    } else {
        return false;
    }
}

// Function 4.6: gen_log() to generate logs
function gen_log($type, $msg)
{
    $_SESSION['notification'] = $type . "," . $msg;
}

// Function 4.7: compress() to compress images
function compress($source, $destination, $w, $h)
{
    try {


        list($width, $height) = getimagesize($source);
        $r = $width / $height;
        if ($width > 1000 && $height > 1000) $w = $h = 1000;
        if ($w / $h > $r) {
            $newWidth = $h * $r;
            $newHeight = $h;
        } else {
            $newHeight = $w / $r;
            $newWidth = $w;
        }
        $info = getimagesize($source);
        if ($info["mime"] == "image/jpeg") $image = imagecreatefromjpeg($source);
        elseif ($info["mime"] == "image/gif") $image = imagecreatefromgif($source);
        elseif ($info["mime"] == "image/png") $image = imagecreatefrompng($source);
        elseif ($info["mime"] == "image/webp") $image = imagecreatefromwebp($source);
        $im = imagecreatetruecolor($w, $h);
        imagefill($im, 0, 0, imagecolorallocate($im, 255, 255, 255));
        // imagecopyresampled($im, $image, (($w - $newWidth) / 2), (($h - $newHeight) / 2), 0, 0, $newWidth, $newHeight, $width, $height);
        imagecopyresampled($im, $image, 0, 0, 0, 0, $w, $h, $width, $height);

        imagewebp($im, $destination, 80);
        imagewebp($im, str_replace(".webp", "_thumb.webp", $destination), 40);
        imagedestroy($im);
        print_r($im);
        return true;
    } catch (Exception $e) {
        print_r($e);
        return false;
    }
}

// Function 4.8: uncompress() to compress images
function uncompress($source, $destination, $quality = 50)
{
    $image = imagecreatefromstring(file_get_contents($source));
    list($width, $height) = getimagesize($source);
    $im = imagecreatetruecolor($width, $height);
    imagefill($im, 0, 0, imagecolorallocate($im, 255, 255, 255));
    imagecopyresampled($im, $image, 0, 0, 0, 0, $width, $height, $width, $height);
    imagewebp($im, $destination);
    imagedestroy($im);
}

// Function 4.9: getOnlyPageName() show page names
function getOnlyPageName($page = 0)
{
    if ($page == 0) $page = $_SERVER['PHP_SELF'];
    $page = str_replace('.php', '', $page);
    $page = explode('/', $page);
    $page = explode("?", end($page));
    return $page[0];
}

// Function 4.10: slug() to generate slug of pages
function slug($string)
{
    $string = str_replace("'", '', $string);
    $string = str_replace("&", '', $string);
    $string = str_replace(array('[\', \']'), '', $string);
    $string = preg_replace('/\[.*\]/U', '', $string);
    $string = preg_replace('/&(amp;)?#?[a-z0-9]+;/i', '-', $string);
    $string = htmlentities($string, ENT_COMPAT, 'utf-8');
    $string = preg_replace('/&([a-z])(acute|uml|circ|grave|ring|cedil|slash|tilde|caron|lig|quot|rsquo);/i', '\\1', $string);
    $string = preg_replace(array('/[^a-z0-9]/i', '/[-]+/'), '-', $string);
    return strtolower(trim($string, '-'));
}

// Function 4.11: stringGenerator() to generate a random string
function stringGenerator($strength = 32)
{
    return substr(str_shuffle('0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ'), 0, $strength);
}


// ------------ 5. DEBUGGING FUNCTIONS ------------
// Function 5.1: PHP Debug Function to debug() to enable debug mode
function debug($mode = True)
{
    if ($mode) {
        ini_set('display_errors', 1);
        ini_set('display_startup_errors', 1);
        error_reporting(E_ALL);
    }
}

// Function 5.2: printArray() to print Array while debugging
function printArray($data)
{
    echo "<pre>";
    print_r($data);
    echo "</pre>";
}

// Function 5.3: alert() to alert using PHP 
function alert($data)
{
    echo "<script>alert('$data');</script>";
}

// Function 5.4: consoleEcho() to print data in console using PHP
function console($data, $format = 'log')
{
    echo "<script>console.$format('$data');</script>";
}
