<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: contact.php', true, 303);
    exit;
}

$nameRaw = isset($_POST['name']) ? trim((string) $_POST['name']) : '';
$companyNameRaw = isset($_POST['companyName']) ? trim((string) $_POST['companyName']) : '';
$emailRaw = isset($_POST['email']) ? trim((string) $_POST['email']) : '';
$ageRaw = isset($_POST['age']) ? trim((string) $_POST['age']) : '';
$messageRaw = isset($_POST['message']) ? trim((string) $_POST['message']) : '';

$errors = [];
if ($nameRaw === '') {
    $errors[] = '名前が入力されていません。';
}
if ($companyNameRaw === '') {
    $errors[] = '会社名が入力されていません。';
}
if ($emailRaw === '') {
    $errors[] = 'メールアドレスが入力されていません。';
}
if ($ageRaw === '') {
    $errors[] = '年齢が入力されていません。';
}
if ($messageRaw === '') {
    $errors[] = 'お問い合わせ内容が入力されていません。';
}

$valid = $errors === [];

if ($valid) {
    $name = htmlspecialchars($nameRaw, ENT_QUOTES, 'UTF-8');
    $companyName = htmlspecialchars($companyNameRaw, ENT_QUOTES, 'UTF-8');
    $email = htmlspecialchars($emailRaw, ENT_QUOTES, 'UTF-8');
    $age = htmlspecialchars($ageRaw, ENT_QUOTES, 'UTF-8');
    $message = htmlspecialchars($messageRaw, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>お問い合わせフォーム - 確認画面</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="confirm-shell">
    <header class="confirm-shell-header">
        <h2>お問い合わせフォーム - 確認画面</h2>
    </header>
    <div class="confirm-shell-body">
        <aside class="confirm-shell-sidebar">
            <nav>
                <ul>
                    <li><a href="#">トップページ</a></li>
                    <li><a href="#">人気投稿</a></li>
                    <li><a href="#">エンジニアおすすめ商品</a></li>
                    <li><a href="#">エンジニアおすすめ記事</a></li>
                    <li><a href="#">投稿ページ</a></li>
                </ul>
            </nav>
        </aside>
        <main class="confirm-shell-main">
            <?php if (!$valid) : ?>
                <div class="confirm-shell-inner confirm-shell-inner--error">
                    <p class="confirm-error-title">入力内容に問題があります。</p>
                    <ul class="confirm-error-list">
                        <?php foreach ($errors as $err) : ?>
                            <li><?php echo htmlspecialchars($err, ENT_QUOTES, 'UTF-8'); ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <p><a href="contact.php">お問い合わせフォームに戻る</a></p>
                </div>
            <?php else : ?>
                <div class="confirm-shell-inner">
                    <table class="confirm-shell-table">
                        <tr>
                            <td>名前</td>
                            <td><?php echo $name; ?></td>
                        </tr>
                        <tr>
                            <td>会社名</td>
                            <td><?php echo $companyName; ?></td>
                        </tr>
                        <tr>
                            <td>メールアドレス</td>
                            <td><?php echo $email; ?></td>
                        </tr>
                        <tr>
                            <td>年齢</td>
                            <td><?php echo $age; ?></td>
                        </tr>
                        <tr>
                            <td>お問い合わせ内容</td>
                            <td><?php echo nl2br($message); ?></td>
                        </tr>
                    </table>
                    <form action="send.php" method="post" class="confirm-shell-form">
                        <input type="hidden" name="name" value="<?php echo $name; ?>">
                        <input type="hidden" name="companyName" value="<?php echo $companyName; ?>">
                        <input type="hidden" name="email" value="<?php echo $email; ?>">
                        <input type="hidden" name="age" value="<?php echo $age; ?>">
                        <input type="hidden" name="message" value="<?php echo $message; ?>">
                        <input type="button" value="戻る" onclick="history.back();">
                        <input type="submit" name="send" value="送信">
                    </form>
                </div>
            <?php endif; ?>
        </main>
    </div>
    <footer class="confirm-shell-footer"></footer>
</body>
</html>
