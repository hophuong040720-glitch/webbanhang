<?php

/** @var stdClass $product */
/** @var array $categories */
/** @var array $errors */

include __DIR__ . '/../shares/header.php';

?>

<div class="container mt-4">

    <div class="card shadow p-4">

        <h1 class="mb-4 text-primary">
            Sửa sản phẩm
        </h1>

        <?php if (!empty($errors)): ?>

            <div class="alert alert-danger">

                <ul class="mb-0">

                    <?php foreach ($errors as $error): ?>

                        <li>
                            <?php
                            echo htmlspecialchars(
                                $error,
                                ENT_QUOTES,
                                'UTF-8'
                            );
                            ?>
                        </li>

                    <?php endforeach; ?>

                </ul>

            </div>

        <?php endif; ?>

        <form
            method="POST"
            action="/webbanhang/public/Product/update"
            enctype="multipart/form-data">

            <input
                type="hidden"
                name="id"
                value="<?php echo $product->id; ?>">

            <div class="mb-3">

                <label
                    for="name"
                    class="form-label">

                    Tên sản phẩm
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    class="form-control"
                    value="<?php
                        echo htmlspecialchars(
                            $product->name,
                            ENT_QUOTES,
                            'UTF-8'
                        );
                    ?>"
                    required>
            </div>

            <div class="mb-3">

                <label
                    for="description"
                    class="form-label">

                    Mô tả
                </label>

                <textarea
                    id="description"
                    name="description"
                    class="form-control"
                    rows="4"
                    required><?php

                        echo htmlspecialchars(
                            $product->description,
                            ENT_QUOTES,
                            'UTF-8'
                        );

                    ?></textarea>
            </div>

            <div class="mb-3">

                <label
                    for="price"
                    class="form-label">

                    Giá
                </label>

                <input
                    type="number"
                    id="price"
                    name="price"
                    class="form-control"
                    step="0.01"
                    value="<?php
                        echo htmlspecialchars(
                            $product->price,
                            ENT_QUOTES,
                            'UTF-8'
                        );
                    ?>"
                    required>
            </div>

            <div class="mb-3">

                <label
                    for="category_id"
                    class="form-label">

                    Danh mục
                </label>

                <select
                    id="category_id"
                    name="category_id"
                    class="form-select"
                    required>

                    <?php foreach ($categories as $category): ?>

                        <option
                            value="<?php echo $category->id; ?>"
                            <?php
                                echo $category->id
                                == $product->category_id
                                ? 'selected'
                                : '';
                            ?>>

                            <?php
                            echo htmlspecialchars(
                                $category->name,
                                ENT_QUOTES,
                                'UTF-8'
                            );
                            ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div class="mb-4">

                <label
                    for="image"
                    class="form-label">

                    Hình ảnh
                </label>

                <input
                    type="file"
                    id="image"
                    name="image"
                    class="form-control">

                <input
                    type="hidden"
                    name="existing_image"
                    value="<?php echo $product->image; ?>">

                <?php if (!empty($product->image)): ?>

                    <div class="mt-3">

                        <p class="fw-bold">
                            Ảnh hiện tại:
                        </p>

                        <img
                            src="/webbanhang/public/<?php echo $product->image; ?>"
                            alt="Product Image"
                            style="
                                width: 180px;
                                border-radius: 12px;
                                border: 1px solid #ccc;
                                padding: 5px;
                                object-fit: cover;
                            ">

                    </div>

                <?php endif; ?>

            </div>

            <button
                type="submit"
                class="btn btn-primary">

                Lưu thay đổi
            </button>

            <a
                href="/webbanhang/public/Product"
                class="btn btn-secondary">

                Quay lại
            </a>

        </form>

    </div>

</div>

<?php include __DIR__ . '/../shares/footer.php'; ?>