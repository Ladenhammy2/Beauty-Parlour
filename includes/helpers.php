<?php
// Escape a value for safe output in HTML/attribute contexts.
function e($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

// Format an amount with the site currency and decimal precision.
function money($v) {
    return CURRENCY_SYMBOL . ' ' . number_format((float)$v, CURRENCY_DECIMALS);
}

// Format a date/datetime string in the site date format; returns raw value if unparseable.
function fmt_date($v) {
    $t = strtotime((string)$v);
    return $t ? date(APP_DATE_FORMAT, $t) : $v;
}

// Record an in-app notification for a user and email them if mail is enabled.
function notify_user($con, $uid, $aptnumber, $message, $toEmail = null) {
    $stmt = $con->prepare("INSERT INTO tblnotifications(Userid,AptNumber,Message) VALUES(?,?,?)");
    $stmt->bind_param("iss", $uid, $aptnumber, $message);
    $stmt->execute();
    if (defined('MAIL_ENABLED') && MAIL_ENABLED && $toEmail) {
        @mail($toEmail, 'Appointment Update', $message, 'From: ' . MAIL_FROM);
    }
}
