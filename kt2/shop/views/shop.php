<?php if (!empty($message)): ?>
    <div class="alert alert-success alert-dismissible fade show fade-in-up" role="alert">
        <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
    </div>
<?php endif; ?>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show fade-in-up" role="alert">
        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
    </div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card shadow-sm border-0 fade-in-up">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">Danh sách sản phẩm</h5>
            </div>
            <div class="card-body">
                <div class="row row-cols-1 row-cols-md-2 g-3">
                    <?php foreach ($products as $product): ?>
                        <div class="col">
                            <div class="card h-100 product-card border">
                                <img src="assets/images/<?= htmlspecialchars($product['image'], ENT_QUOTES, 'UTF-8') ?>"
                                     class="card-img-top product-img"
                                     alt="<?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>">
                                <div class="card-body d-flex flex-column justify-content-between">
                                    <div>
                                        <h6 class="card-title fw-bold">
                                            <?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>
                                        </h6>
                                        <p class="price-text mb-1">
                                            <?= number_format((float) $product['price'], 0, ',', '.') ?>đ
                                        </p>
                                        <small class="text-muted d-block mb-3">
                                            Kho: <?= (int) $product['quantity'] ?>
                                        </small>
                                    </div>

                                    <form action="index.php?action=add" method="POST" class="d-flex gap-2">
                                        <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                                        <input type="number" name="quantity" value="1" min="1"
                                               class="form-control form-control-sm" style="width: 70px;" aria-label="Số lượng">
                                        <button type="submit" class="btn btn-primary btn-sm flex-grow-1">
                                            Thêm vào giỏ
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card shadow-sm border-0 mb-4 fade-in-up">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">Giỏ hàng của bạn</h5>
            </div>
            <div class="card-body">
                <?php if (empty($cart)): ?>
                    <p class="text-muted text-center my-4">Chưa có sản phẩm nào trong giỏ hàng.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Sản phẩm</th>
                                    <th class="text-end">Đơn giá</th>
                                    <th class="text-center">SL</th>
                                    <th class="text-end">Thành tiền</th>
                                    <th class="text-center">Xóa</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cart as $item): ?>
                                    <?php $lineTotal = ((float) $item['price']) * ((int) $item['quantity']); ?>
                                    <tr class="cart-row">
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <img src="assets/images/<?= htmlspecialchars($item['image'] ?? 'keyboard.jpg', ENT_QUOTES, 'UTF-8') ?>"
                                                     class="cart-thumb"
                                                     alt="<?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?>">
                                                <span><?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?></span>
                                            </div>
                                        </td>
                                        <td class="text-end">
                                            <?= number_format((float) $item['price'], 0, ',', '.') ?>đ
                                        </td>
                                        <td class="text-center"><?= (int) $item['quantity'] ?></td>
                                        <td class="text-end fw-semibold">
                                            <?= number_format($lineTotal, 0, ',', '.') ?>đ
                                        </td>
                                        <td class="text-center">
                                            <a href="index.php?action=remove&id=<?= (int) $item['id'] ?>"
                                               class="btn btn-outline-danger btn-sm"
                                               onclick="return confirm('Xóa sản phẩm này khỏi giỏ hàng?');">
                                                Xóa
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-end fw-bold">Tổng tiền giỏ hàng:</td>
                                    <td colspan="2" class="text-end total-amount">
                                        <?= number_format($cartTotal, 0, ',', '.') ?>đ
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="card shadow-sm border-0 fade-in-up">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">Thông tin đặt hàng</h5>
            </div>
            <div class="card-body">
                <form id="checkoutForm" action="index.php?action=checkout" method="POST" novalidate>
                    <div class="mb-3">
                        <label for="customer_name" class="form-label fw-semibold">Tên khách hàng</label>
                        <input type="text" id="customer_name" name="customer_name"
                               class="form-control customer-input" placeholder="Nhập họ và tên khách hàng">
                        <div id="customerNameFeedback" class="invalid-feedback">
                            Vui lòng nhập tên khách hàng trước khi đặt hàng.
                        </div>
                    </div>
                    <button type="submit" class="btn btn-success checkout-btn w-100 fw-semibold"
                            <?= empty($cart) ? 'disabled' : '' ?>>
                        Đặt hàng (<?= number_format($cartTotal, 0, ',', '.') ?>đ)
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>