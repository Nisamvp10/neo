
<?php if (!empty($result)) { ?>

<form method="post" id="cartForm">

    <?php
    $qty = 1;

    foreach ($result as $row) {

        // Get custom product information
        $info = $row['info'] ?? [];

        $datas = [];

        if (is_array($info)) {
            $datas = json_decode($info['cust_datas'] ?? '', true) ?? [];
        } elseif (is_string($info)) {
            $infoData = json_decode($info, true) ?? [];
            $datas = json_decode($infoData['cust_datas'] ?? '', true) ?? [];
        }

        $customText = $datas['custom_text'] ?? '';
        $font       = $datas['font'] ?? '';
        $color      = $datas['color'] ?? '';
        $sizeName   = $datas['size']['size_name'] ?? '';
        $width      = $datas['size']['width'] ?? '';
        $height     = $datas['size']['height'] ?? '';

        $itemTotal = $row['price'] * $row['quantity'];
    ?>

    <div class="cart-card">

        <!-- Product Image -->
        <div class="cart-image">
            <a href="<?= base_url('product-details/'.$row['slug']) ?>">
                <img
                    src="<?= validImg($row['image']) ?>"
                    alt="<?= esc($row['product_title']) ?>">
            </a>
        </div>

        <!-- Product Details -->
        <div class="cart-details">

            <h4 class="product-title">

                <a href="<?= base_url('product-details/'.$row['slug']) ?>">
                    <?= esc($row['product_title']) ?>
                </a>

                <!-- Total Price -->
                <strong>
                    <?= money_format_custom($itemTotal) ?>
                </strong>

            </h4>

            <!-- Custom Product Information -->
            <?php if (!empty($datas) || !empty($row['variant_name']) || (float) ($row['installation_charge'] ?? 0) > 0) { ?>

                <div class="cust_info">

                    <?php if (!empty($row['variant_name'])) { ?>
                        <p>
                            <strong>Variant:</strong>
                            <?= esc($row['variant_name']) ?>
                        </p>
                    <?php } ?>

                    <?php if ((float) ($row['installation_charge'] ?? 0) > 0) { ?>
                        <p>
                            <strong>Installation:</strong>
                            <?= money_format_custom($row['installation_charge']) ?>
                        </p>
                    <?php } ?>

                    <?php if (!empty($customText)) { ?>
                        <p>
                            <strong>Custom Text:</strong>
                            <?= esc($customText) ?>
                        </p>
                    <?php } ?>

                    <?php if (!empty($font)) { ?>
                        <p>
                            <strong>Font:</strong>
                            <?= esc($font) ?>
                        </p>
                    <?php } ?>

                    <?php if (!empty($color)) { ?>
                        <p>
                            <strong>Color:</strong>

                            <span class="custom-color">
                                <span
                                    class="color-preview"
                                    style="background-color: <?= esc($color) ?>">
                                </span>

                                <?= esc($color) ?>
                            </span>
                        </p>
                    <?php } ?>

                    <?php if (!empty($sizeName)) { ?>
                        <p>
                            <strong>Size:</strong>
                            <?= esc($sizeName) ?>
                        </p>
                    <?php } ?>

                    <?php if ($width !== '' || $height !== '') { ?>
                        <p>
                            <strong>W-H:</strong>
                            <?= esc((string)$width) ?> ×
                            <?= esc((string)$height) ?>
                        </p>
                    <?php } ?>

                </div>

            <?php } ?>

            <!-- Cart Footer -->
            <div class="cart-footer d-block mt-0">

                <div class="cart-row">

                    <!-- Remove Product -->
                    <a href="#"
                       class="removeFromCart"
                       data-id="<?= $row['product_id'] ?>">
                        <i class="fa fa-trash"></i>
                    </a>

                    <!-- Quantity -->
                    <div class="plus-minus-input">

                        <button type="button"
                            onclick="minusCartQty(this)"
                            data-field="itemQty<?= $qty ?>">
                            <i class="fa fa-minus"></i>
                        </button>

                        <input
                            class="form-control"
                            type="number"
                            id="itemQty<?= $qty ?>"
                            name="quantity[]"
                            min="1"
                            value="<?= $row['quantity'] ?>">

                        <button type="button"
                            onclick="plusCartQty(this)"
                            data-field="itemQty<?= $qty ?>">
                            <i class="fa fa-plus"></i>
                        </button>

                    </div>

                </div>

            </div>

            <!-- Hidden Inputs -->
            <input type="hidden"
                name="item_id[]"
                value="<?= encryptor($row['id']) ?>">

            <input type="hidden"
                name="product_id[]"
                value="<?= $row['product_id'] ?>">

        </div>

    </div>

    <?php $qty++; } ?>

    <!-- Update Cart -->
    <div class="text-end mt-4 d-none">
        <button class="theme-btn style6" type="submit">
            Update Cart
        </button>
    </div>

</form>

<?php } else { ?>

    <div class="text-center py-5">

        <img src="<?= base_url('assets/images/empty-cart.png') ?>"
             class="img-fluid"
             style="max-width:180px;"
             alt="Empty Cart">

        <h4 class="mt-4">Your Cart is Empty</h4>

    </div>

<?php } ?>
