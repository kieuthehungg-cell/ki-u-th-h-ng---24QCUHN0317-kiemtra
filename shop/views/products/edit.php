<div class="row justify-content-center">
    <div class="col-md-7 col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white"><h5 class="mb-0">Sửa sản phẩm</h5></div>
            <div class="card-body">
                <form method="post" action="index.php?action=update" novalidate>
                    <input type="hidden" name="id" value="<?= (int) $id ?>">
                    <div class="mb-3">
                        <label class="form-label" for="name">Tên sản phẩm</label>
                        <input type="text" id="name" name="name"
                               class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                               value="<?= htmlspecialchars($old['name']) ?>">
                        <div class="invalid-feedback"><?= $errors['name'] ?? '' ?></div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="price">Giá (đ)</label>
                            <input type="number" id="price" name="price" min="0" step="1000"
                                   class="form-control <?= isset($errors['price']) ? 'is-invalid' : '' ?>"
                                   value="<?= htmlspecialchars($old['price']) ?>">
                            <div class="invalid-feedback"><?= $errors['price'] ?? '' ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="quantity">Số lượng</label>
                            <input type="number" id="quantity" name="quantity" min="0"
                                   class="form-control <?= isset($errors['quantity']) ? 'is-invalid' : '' ?>"
                                   value="<?= htmlspecialchars($old['quantity']) ?>">
                            <div class="invalid-feedback"><?= $errors['quantity'] ?? '' ?></div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="category_id">Danh mục</label>
                        <select id="category_id" name="category_id"
                                class="form-select <?= isset($errors['category_id']) ? 'is-invalid' : '' ?>">
                            <option value="">-- Chọn danh mục --</option>
                            <?php foreach ($categories as $c): ?>
                                <option value="<?= $c['id'] ?>" <?= (string) $old['category_id'] === (string) $c['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($c['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="invalid-feedback"><?= $errors['category_id'] ?? '' ?></div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Cập nhật</button>
                        <a href="index.php" class="btn btn-outline-secondary">Quay lại</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
