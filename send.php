<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: contact.php', true, 303);
    exit;
}

$name = isset($_POST['name']) ? trim((string) $_POST['name']) : '';
if (isset($_POST['companyName'])) {
    $companyName = trim((string) $_POST['companyName']);
} elseif (isset($_POST['company'])) {
    $companyName = trim((string) $_POST['company']);
} else {
    $companyName = '';
}
$email = isset($_POST['email']) ? trim((string) $_POST['email']) : '';
$age = isset($_POST['age']) ? trim((string) $_POST['age']) : '';
$message = isset($_POST['message']) ? trim((string) $_POST['message']) : '';

$mailTo = 'admin@example.com';

$missing =
    $name === '' ||
    $companyName === '' ||
    $email === '' ||
    $age === '' ||
    $message === '' ||
    !filter_var($email, FILTER_VALIDATE_EMAIL);

if ($missing) {
    $completeMessage = '入力内容が不正なため、メールを送信できませんでした。お問い合わせフォームからやり直してください。';
    $mailOk = false;
} else {
    $subject = 'お問い合わせフォームからの送信';
    $body = "お名前: {$name}\n"
        . "会社名: {$companyName}\n"
        . "メールアドレス: {$email}\n"
        . "年齢: {$age}\n"
        . "お問い合わせ内容:\n{$message}\n";

    $host = isset($_SERVER['SERVER_NAME']) && is_string($_SERVER['SERVER_NAME']) && $_SERVER['SERVER_NAME'] !== ''
        ? $_SERVER['SERVER_NAME']
        : 'localhost';
    $fromAddr = 'webform@' . $host;

    $headers = [
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'Content-Transfer-Encoding: 8bit',
        'From: ' . $fromAddr,
        'Reply-To: ' . $email,
    ];
    $headerString = implode("\r\n", $headers);

    if (function_exists('mb_send_mail')) {
        mb_internal_encoding('UTF-8');
        $mailOk = @mb_send_mail($mailTo, $subject, $body, $headerString);
    } else {
        $mailOk = @mail($mailTo, $subject, $body, $headerString);
    }

    if ($mailOk) {
        $completeMessage = 'お問い合わせが送信されました。ありがとうございます！';
    } else {
        $completeMessage = 'メールの送信に失敗しました。時間をおいて再度お試しください。';
    }
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>お問い合わせフォーム - 送信完了画面</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="complete-page">
    <h1>お問い合わせフォーム - 送信完了画面</h1>
    <p><?php echo htmlspecialchars($completeMessage, ENT_QUOTES, 'UTF-8'); ?></p>
    <p><a class="complete-back" href="contact.php">お問い合わせフォームに戻る</a></p>
</body>
</html>
