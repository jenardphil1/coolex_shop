<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| Email Configuration - Brevo (Sendinblue) SMTP via STARTTLS
|--------------------------------------------------------------------------
| Port 587 = STARTTLS. In CodeIgniter, smtp_crypto = 'tls' means STARTTLS.
*/

$config['protocol']    = 'smtp';
$config['smtp_host']   = 'smtp-relay.brevo.com';
$config['smtp_port']   = 587;
$config['smtp_crypto'] = 'tls';
$config['smtp_user']   = 'a6de0a001@smtp-brevo.com';
$config['smtp_pass']   = 'YOUR_SENDINBLUE_SMTP_KEY';
$config['mailtype']    = 'html';
$config['charset']     = 'utf-8';
$config['wordwrap']    = TRUE;
$config['newline']     = "\r\n";
$config['crlf']        = "\r\n";
$config['smtp_timeout']= 15;
