<?php
namespace PHPMailer\PHPMailer;

require_once("PHPMailer/PHPMailer.php");
require_once("PHPMailer/SMTP.php");

$mail = new PHPMailer();
$mail->SMTPDebug = 1;
$mail->isSMTP();
$mail->SMTPAuth = true;
$mail->Host = 'smtp.qq.com';
$mail->SMTPSecure = 'ssl';
$mail->Port = 465;
$mail->CharSet = 'UTF-8';

//这里需要自己配置
$mail->Username = 'xxx@qq.com';  //邮箱账号
$mail->Password = 'xxxxxx';    //授权码
$mail->From = 'xxx@qq.com';      //邮箱地址

//这里是提交的内容
$content=$_GET['content'];  //邮件内容
$mailTitle=$_GET['title'];     //邮件标题
$Adress=$_GET['adress'];   //收件人邮箱地址

$mail->FromName = 'PHP邮箱发信API';
// 设置收件人邮箱地址
$mail->addAddress($Adress);
// 添加该邮件的主题
$mail->Subject = $mailTitle;
// 添加邮件正文
$mail->Body = $content;
// 发送邮件 返回状态
$status = $mail->send();

// 调用方法 http://你的网站/mail-api.php?adress=邮箱&title=标题&content=内容

?>