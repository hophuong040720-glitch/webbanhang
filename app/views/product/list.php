<?php

/** @var stdClass $products */

include __DIR__ . '/../shares/header.php';

?>

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h1 class="fw-bold text-primary">
            Danh sách sản phẩm
        </h1>

        <a href="/webbanhang/public/Product/add"
           class="btn btn-success">

            + Thêm sản phẩm
        </a>

    </div>

    <div class="row">

        <?php foreach ($products as $product): ?>

            <div class="col-md-4 mb-4">

                <div class="card h-100 shadow border-0 rounded-lg">

                    <?php if ($product->image): ?>

                        <img
                            src="/webbanhang/public/<?php echo $product->image; ?>"
                            class="card-img-top"
                            style="height:250px; object-fit:cover;"
                            alt="Product Image">

                    <?php else: ?>

                        <img
                            src="https://via.placeholder.com/300x250"
                            class="card-img-top"
                            alt="No Image">

                    <?php endif; ?>

                    <div class="card-body d-flex flex-column">

                        <h4 class="card-title text-dark">

                            <?php
                            echo htmlspecialchars(
                                $product->name,
                                ENT_QUOTES,
                                'UTF-8'
                            );
                            ?>

                        </h4>

                        <p class="text-muted">

                            <?php
                            echo htmlspecialchars(
                                $product->description,
                                ENT_QUOTES,
                                'UTF-8'
                            );
                            ?>

                        </p>

                        <h5 class="text-danger fw-bold mb-3">

                            <?php
                            echo number_format($product->price, 0, ',', '.');
                            ?>

                            VND
                        </h5>

                        <p>

                            <span class="badge bg-primary">

                                <?php
                                echo htmlspecialchars(
                                    $product->category_name,
                                    ENT_QUOTES,
                                    'UTF-8'
                                );
                                ?>

                            </span>

                        </p>

                        <div class="mt-auto">

                            <a href="/webbanhang/public/Product/show/<?php echo $product->id; ?>"
                               class="btn btn-info btn-sm">

                                Chi tiết
                            </a>

                            <a href="/webbanhang/public/Product/edit/<?php echo $product->id; ?>"
                               class="btn btn-warning btn-sm">

                                Sửa
                            </a>

                            <a href="/webbanhang/public/Product/delete/<?php echo $product->id; ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Bạn có chắc muốn xóa?');">

                                Xóa
                            </a>

                            <a href="/webbanhang/public/Product/addToCart/<?php echo $product->id; ?>"
                               class="btn btn-success btn-sm">

                                🛒 Giỏ hàng
                            </a>

                        </div>

                    </div>

                </div>

            </div>

        <?php endforeach; ?>

    </div>

</div>

<?php include __DIR__ . '/../shares/footer.php'; ?>