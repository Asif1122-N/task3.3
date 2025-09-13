<?php
$ans = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $a = (float) ($_POST['a'] ?? 0);
    $b = (float) ($_POST['b'] ?? 0);
    if (isset($_POST['add']))
        $ans = $a + $b;
    if (isset($_POST['subtract']))
        $ans = $a - $b;
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>PHP Calc</title></head>
<body>
  <h1>PHP Add/Subtract</h1>

  <form method="post">
    <div>
      <label>1st Number</label><br>
      <input name="a" placeholder="1st Number">
    </div>
    <div>
      <label>2nd Number</label><br>
      <input name="b" placeholder="2nd Number">
    </div>
    <div>
      <button name="add" type="submit">Add</button>
      <button name="subtract" type="submit">Subtract</button>
    </div>
  </form>

  <?php if ($ans !== null): ?>
    <p><strong>Result:</strong> <?= htmlspecialchars($ans) ?></p>
  <?php endif; ?>
</body>
</html>
