<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>contact</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h2>お問い合わせフォーム</h2>
        <ul>
            <li><a href="#">トップページ</a></li>
            <li><a href="#">人気投稿</a></li>
            <li><a href="#">エンジニアおすすめ商品</a></li>
            <li><a href="#">エンジニアおすすめ記事</a></li>
            <li><a href="#">投稿ページ</a></li>
        </ul>
    </header>
    <main>
        <form class="contact-form" action="confirm.php" method="post">
            <table border="3">
                <tr>
                    <td><label for="name">名前</label></td>
                    <td><input type="text" id="name" name="name" required></td>
                </tr>
                <tr>
                    <td><label for="companyName">会社名</label></td>
                    <td><input type="text" id="companyName" name="companyName" required></td>
                </tr>
                <tr>
                    <td><label for="email">メールアドレス</label></td>
                    <td><input type="email" id="email" name="email" required></td>
                </tr>
                <tr>
                    <td><label for="age">年齢</label></td>
                    <td><input type="text" id="age" name="age" required></td>
                </tr>
                <tr>
                    <td><label for="message">お問い合わせ内容</label></td>
                    <td><textarea id="message" name="message" placeholder="お問い合わせ内容" required></textarea></td>
                </tr>
            </table>
            <p class="form-actions">
                <button type="submit">送信</button>
            </p>
        </form>
    </main>
    <footer id="page-footer">
        <p class="footer-row">
            <button type="button" id="footer-bg-toggle">押してみてね！</button>
        </p>
    </footer>
    <script src="style.js"></script>
</body>
</html>
