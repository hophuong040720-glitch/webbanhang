<?php
/** @var stdClass $product */
/** @var array $categories */
/** @var array $errors */
include __DIR__ . '/../shares/header.php';

?>

<div class="container mt-4">

    <div class="card shadow-lg">

        <div class="card-header bg-primary text-white text-center">
            <h2 class="mb-0">Chi tiết sản phẩm</h2>
        </div>

        <div class="card-body">

            <?php if ($product): ?>

                <div class="row">

                    <div class="col-md-6">

                        <?php if ($product->image): ?>

                            <img
                                src="/webbanhang/public/<?php echo htmlspecialchars($product->image, ENT_QUOTES, 'UTF-8'); ?>"
                                class="img-fluid rounded"
                                alt="<?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>">

                        <?php else: ?>

                            <img
                                src="/webbanhang/public/images/no-image.png"
                                class="img-fluid rounded"
                                alt="Không có ảnh">

                        <?php endif; ?>

                    </div>

                    <div class="col-md-6">

                        <h3 class="card-title">

                            <?php
                            echo htmlspecialchars(
                                $product->name,
                                ENT_QUOTES,
                                'UTF-8'
                            );
                            ?>

                        </h3>

                        <p>

                            <?php
                            echo nl2br(
                                htmlspecialchars(
                                    $product->description,
                                    ENT_QUOTES,
                                    'UTF-8'
                                )
                            );
                            ?>

                        </p>

                        <p class="text-danger h4">

                            <?php
                            echo number_format(
                                $product->price,
                                0,
                                ',',
                                '.'
                            );
                            ?>

                            VND

                        </p>

                        <p>

                            <strong>Danh mục:</strong>

                            <?php
                            echo htmlspecialchars(
                                $product->category_name,
                                ENT_QUOTES,
                                'UTF-8'
                            );
                            ?>

                        </p>

                        <a
                            href="/webbanhang/public/Product"
                            class="btn btn-secondary">

                            Quay lại danh sách

                        </a>

                    </div>

                </div>

            <?php else: ?>

                <div class="alert alert-danger">
                    Không tìm thấy sản phẩm!
                </div>

            <?php endif; ?>

        </div>

    </div>

</div>

<?php include __DIR__ . '/../shares/footer.php'; ?>