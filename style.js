(function () {
    var btn = document.querySelector("footer button");
    var footer = document.querySelector("footer");
    if (!btn || !footer) return;
    if (btn.textContent.indexOf("押してみてね！") === -1) return;

    var colors = ["blue", "red", "yellow", "gray"];
    var i = 0;

    btn.addEventListener("click", function () {
        footer.style.backgroundColor = colors[i];
        i = (i + 1) % colors.length;
    });
})();
(function () {
    var form = document.querySelector("form.contact-form");
    if (!form) return;

    var fieldNames = ["name", "companyName", "email", "age", "message"];
    var fieldLabels = {
        name: "名前",
        companyName: "会社名",
        email: "メールアドレス",
        age: "年齢",
        message: "お問い合わせ内容"
    };

    form.addEventListener("submit", function (e) {
        e.preventDefault();

        for (var i = 0; i < fieldNames.length; i++) {
            var key = fieldNames[i];
            var el = form.elements.namedItem(key);
            if (!el || typeof el.value !== "string") continue;
            if (el.value.trim() === "") {
                alert("未入力の項目があります。すべての項目を入力してください。");
                if (typeof el.focus === "function") el.focus();
                return;
            }
        }

        var lines = ["以下の内容で送信します。よろしいですか？", ""];
        for (var j = 0; j < fieldNames.length; j++) {
            var k = fieldNames[j];
            var input = form.elements.namedItem(k);
            var label = fieldLabels[k] || k;
            var val = input && typeof input.value === "string" ? input.value : "";
            lines.push(label + ": " + val);
        }

        if (!confirm(lines.join("\n"))) {
            return;
        }

        form.submit();
    });
})();