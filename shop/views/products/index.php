<div class="card shadow-sm">
    <div class="card-header bg-white">
        <div class="row align-items-center g-2">
            <div class="col-md-6"><h5 class="mb-0">Danh sách sản phẩm</h5></div>
            <div class="col-md-6">
                <form method="get" action="index.php" class="d-flex gap-2 justify-content-md-end">
                    <select name="category_id" class="form-select w-auto">
                        <option value="0">-- Tất cả danh mục --</option>
                        <?php foreach ($categories as $c): ?>
                            <option value="<?= $c['id'] ?>" <?= $selectedCategory == $c['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($c['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <button class="btn btn-primary" type="submit">Lọc</button>
                </form>
            </div>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Tên sản phẩm</th>
                    <th class="text-end">Giá</th>
                    <th class="text-center">Số lượng</th>
                    <th>Danh mục</th>
                    <th class="text-center">Thao tác</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$products): ?>
                <tr><td colspan="6" class="text-center text-muted py-4">Không có sản phẩm nào.</td></tr>
            <?php endif; ?>
            <?php foreach ($products as $p): ?>
                <tr>
                    <td><?= $p['id'] ?></td>
                    <td><?= htmlspecialchars($p['name']) ?></td>
                    <td class="text-end"><?= number_format($p['price'], 0, ',', '.') ?> đ</td>
                    <td class="text-center"><?= $p['quantity'] ?></td>
                    <td><span class="badge bg-info text-dark"><?= htmlspecialchars($p['category_name']) ?></span></td>
                    <td class="text-center">
                        <a class="btn btn-sm btn-outline-primary"
                           href="index.php?action=edit&id=<?= $p['id'] ?>">Sửa</a>
                        <form method="post" action="index.php?action=delete" class="d-inline"
                              onsubmit="return confirm('Bạn có chắc muốn xóa sản phẩm này?');">
                            <input type="hidden" name="id" value="<?= $p['id'] ?>">
                            <input type="hidden" name="category_id" value="<?= (int) $selectedCategory ?>">
                            <button class="btn btn-sm btn-outline-danger" type="submit">Xóa</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
