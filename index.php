<?php
$books = [
    ['id' => 1, 'title' => 'Lap trinh Python co ban', 'author' => 'Nguyen Van A', 'price' => 120000, 'category' => 'Cong nghe'],
    ['id' => 2, 'title' => 'Thuc hanh Docker & Kubernetes', 'author' => 'Tran Thi B', 'price' => 185000, 'category' => 'DevOps'],
    ['id' => 3, 'title' => 'Git & GitHub thuc chien', 'author' => 'Le Van C', 'price' => 95000, 'category' => 'Cong nghe'],
    ['id' => 4, 'title' => 'Phat trien phan mem Nguon mo', 'author' => 'Pham Minh D', 'price' => 150000, 'category' => 'Giao trinh'],
];

$keyword = isset($_GET['q']) ? trim($_GET['q']) : '';
$filtered = array_filter($books, function ($book) use ($keyword) {
    if ($keyword === '') return true;
    return stripos($book['title'], $keyword) !== false || stripos($book['author'], $keyword) !== false;
});
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <title>Bookstore PHP - De 02</title>
  <style>
    body { font-family: Arial, sans-serif; max-width: 900px; margin: 32px auto; padding: 0 16px; background: #f8fafc; }
    header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
    .search-box input { padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 6px; width: 240px; }
    .search-box button { padding: 8px 14px; background: #2563eb; color: #fff; border: none; border-radius: 6px; cursor: pointer; }
    .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 16px; }
    .card { background: #fff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 16px; }
    .price { color: #dc2626; font-weight: bold; margin-top: 8px; }
    .tag { display: inline-block; background: #e0f2fe; color: #0369a1; font-size: 12px; padding: 2px 8px; border-radius: 4px; }
  </style>
</head>
<body>
  <header>
    <div>
      <h1>XIN CHAO</h1>
      <h1>PHP Bookstore v1.1</h1>
      <small>Deploy tu dong qua GitHub Actions (CI/CD)</small>
    </div>
    <form class="search-box" method="GET">
      <input type="text" name="q" placeholder="Tim ten sach, tac gia..." value="<?php echo htmlspecialchars($keyword); ?>" />
      <button type="submit">Tim</button>
    </form>
  </header>

  <div class="grid">
    <?php foreach ($filtered as $b): ?>
      <div class="card">
        <span class="tag"><?php echo htmlspecialchars($b['category']); ?></span>
        <h3><?php echo htmlspecialchars($b['title']); ?></h3>
        <p>Tac gia: <?php echo htmlspecialchars($b['author']); ?></p>
        <div class="price"><?php echo number_format($b['price'], 0, ',', '.'); ?> VND</div>
      </div>
    <?php endforeach; ?>
    <?php if (empty($filtered)): ?>
      <p>Khong tim thay sach phu hop.</p>
    <?php endif; ?>
  </div>
</body>
</html>
