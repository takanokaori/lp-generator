<?php
// $trackingId が呼び出し元から渡される想定
?>
<form action="https://a-company.example/submit" method="post">
  <input type="hidden" name="tid" value="<?= htmlspecialchars($trackingId) ?>">
  <input type="text" name="name" placeholder="お名前">
  <input type="email" name="email" placeholder="メールアドレス">
  <button type="submit">送信（A社）</button>
</form>
