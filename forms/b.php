<?php
?>
<form action="https://b-company.example/submit" method="post">
  <input type="hidden" name="tid" value="<?= htmlspecialchars($trackingId) ?>">
  <input type="text" name="name" placeholder="氏名">
  <input type="tel" name="tel" placeholder="電話番号">
  <button type="submit">送信（B社）</button>
</form>