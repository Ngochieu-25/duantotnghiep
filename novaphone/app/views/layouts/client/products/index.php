<h2>Danh sách sản phẩm</h2>

<?php foreach ($products as $p): ?>
    <p><?= $p['name'] ?> - <?= $p['price'] ?> VND</p>
<?php endforeach; ?>