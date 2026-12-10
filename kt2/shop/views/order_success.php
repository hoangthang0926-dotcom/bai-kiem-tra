<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0 fade-in-up order-success-card">
            <div class="card-body p-4 p-md-5">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="success-badge" aria-hidden="true">&#10003;</div>
                    <div>
                        <h4 class="fw-bold text-success mb-1">Đặt hàng thành công!</h4>
                        <p class="text-muted mb-0">
                            Đơn hàng <strong>#<?= (int) $order['id'] ?></strong> của khách hàng
                            <strong class="text-dark"><?= htmlspecialchars($order['customer_name'], ENT_QUOTES, 'UTF-8') ?></strong>
                            đã được lưu vào hệ thống.
                        </p>
                    </div>
                </div>

                <h5 class="fw-bold mb-3">Chi tiết đơn hàng</h5>
                <div class="table-responsive mb-4">
                    <table class="table table-bordered align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Sản phẩm</th>
                                <th class="text-end">Đơn giá</th>
                                <th class="text-center">SL</th>
                                <th class="text-end">Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($order['items'] as $index => $item): ?>
                                <?php
                                    $lineTotal = ((float) $item['price']) * ((int) $item['quantity']);
                                    $delayMs = min($index * 80, 400);
                                ?>
                                <tr class="order-item-row" style="animation-delay: <?= (int) $delayMs ?>ms;">
                                    <td><?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td class="text-end">
                                        <?= number_format((float) $item['price'], 0, ',', '.') ?>đ
                                    </td>
                                    <td class="text-center"><?= (int) $item['quantity'] ?></td>
                                    <td class="text-end fw-semibold">
                                        <?= number_format($lineTotal, 0, ',', '.') ?>đ
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="text-end fw-bold">Tổng thanh toán:</td>
                                <td class="text-end total-amount">
                                    <?= number_format((float) $order['total_amount'], 0, ',', '.') ?>đ
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <a href="index.php" class="btn btn-primary fw-semibold">
                    Quay lại trang cửa hàng
                </a>
            </div>
        </div>
    </div>
</div>