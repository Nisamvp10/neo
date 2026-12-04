
<?php if ($result) { ?>

<form method="post" id="cartForm">

<?php
$qty = 1;
foreach ($result as $row) {
?>

<div class="cart-card">

    <!-- Product Image -->
    <div class="cart-image">
        <a href="<?= base_url('product-details/'.$row['slug']) ?>">
            <img src="<?= validImg($row['image']) ?>" alt="<?= $row['product_title'] ?>">
        </a>
    </div>

    <!-- Product Details -->
    <div class="cart-details">

        <h4 class="product-title">
            <a href="<?= base_url('product-details/'.$row['slug']) ?>">
                <?= $row['product_title'] ?>
            </a>
             <!-- <strong><?= money_format_custom($row['price']) ?></strong> -->
              <strong> <?= money_format_custom($row['price'] * $row['quantity']) ?> </strong>
        </h4>

        <div class="cart-info">

            <div class="cart-row d-none">
                <strong class="text-success">
                    <?= money_format_custom($row['price'] * $row['quantity']) ?>
                </strong>
            </div>

        </div>

        

        <div class="cart-footer d-block">
            <div class="cart-row">
                
            <a href="#"
                class="removeFromCart"
                data-id="<?= $row['product_id'] ?>">
                <i class="fa fa-trash"></i> 
            </a>
                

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
                        value="<?= $row['quantity'] ?>">

                    <button type="button"
                        onclick="plusCartQty(this)"
                        data-field="itemQty<?= $qty ?>">
                        <i class="fa fa-plus"></i>
                    </button>

                </div>
            </div>



        </div>

        <input type="hidden"
            name="item_id[]"
            value="<?= encryptor($row['id']) ?>">

    </div>

</div>

<?php $qty++; } ?>

<div class="text-end mt-4 d-none">
    <button class="theme-btn style6" type="submit">
        Update Cart
    </button>
</div>

</form>

<?php } else { ?>

<div class="text-center py-5">

    <img src="<?= base_url('assets/images/empty-cart.png') ?>"
         style="width:180px;">

    <h4 class="mt-4">Your Cart is Empty</h4>

</div>

<?php } ?>