<?php
// HTML生成処理
function generateHTML($title, $description, $ogTitle, $ogDescription, $ogImage, $trackingId, $formProvider) {
  // フォームテンプレートを読み込み
  ob_start();
  $trackingId = $trackingId; // フォームに渡す変数
  include __DIR__ . "/forms/" . strtolower($formProvider) . ".php";
  $formHTML = ob_get_clean();

  // HTMLテンプレート
  $html = "<!DOCTYPE html>
<html lang='ja'>
<head>
  <meta charset='UTF-8'>
  <meta name='viewport' content='width=device-width, initial-scale=1.0'>
  <meta name='description' content='{$description}'>
  <meta property='og:title' content='{$ogTitle}'>
  <meta property='og:description' content='{$ogDescription}'>
  <meta property='og:image' content='{$ogImage}'>
  <title>{$title}</title>
</head>
<body>
  <h1>{$title}</h1>
  {$formHTML}
</body>
</html>";

  // ログを残す処理
  $logDir = __DIR__ . "/logs";
  if (!file_exists($logDir)) {
      mkdir($logDir, 0777, true);
  }
  $logFile = $logDir . "/access.log";
  $logEntry = sprintf(
      "[%s] form=%s, title=%s\n",
      date("Y-m-d H:i:s"),
      $form,
      $title
  );
  file_put_contents($logFile, $logEntry, FILE_APPEND);

  return $html;
}

// フォーム送信
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = $_POST['title'] ?? '';
  $description = $_POST['description'] ?? '';
  $ogTitle = $_POST['ogTitle'] ?? '';
  $ogDescription = $_POST['ogDescription'] ?? '';
  $ogImage = $_POST['ogImage'] ?? '';
  $trackingId = $_POST['trackingId'] ?? '';
  $formProvider = $_POST['formProvider'] ?? 'a';

  $generated = generateHTML($title, $description, $ogTitle, $ogDescription, $ogImage, $trackingId, $formProvider);

  // ダウンロードとして出力
  header('Content-Type: application/octet-stream');
  header('Content-Disposition: attachment; filename="index.html"');
  echo $generated;
  exit;
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <title>LPジェネレーター</title>
  <style>
    body { font-family: sans-serif; margin: 2em; }
    label { display: block; margin: 0.5em 0; }
  </style>
</head>
<body>
  <h1>LPジェネレーター</h1>
  <form method="post">
    <label>タイトル: <input type="text" name="title" required></label>
    <label>Description: <input type="text" name="description"></label>
    <label>OG Title: <input type="text" name="ogTitle"></label>
    <label>OG Description: <input type="text" name="ogDescription"></label>
    <label>OG Image URL: <input type="text" name="ogImage"></label>
    <label>トラッキングID: <input type="text" name="trackingId"></label>
    <label>フォームサービス:
      <select name="formProvider">
        <option value="a">A社</option>
        <option value="b">B社</option>
      </select>
    </label>
    <button type="submit">HTMLを生成してダウンロード</button>
  </form>
</body>
</html>
