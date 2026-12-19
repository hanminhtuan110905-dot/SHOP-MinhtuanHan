<?php
function quantityControl(string $name, int $quantity, int $maximum, string $label = 'Số lượng'): void
{
    ?>
    <div class="quantity-stepper">
        <button type="button" data-step="-1" aria-label="Giảm số lượng">−</button>
        <input type="number" inputmode="numeric" name="<?= e($name) ?>" aria-label="<?= e($label) ?>"
               min="1" max="<?= $maximum ?>" value="<?= $quantity ?>" required>
        <button type="button" data-step="1" aria-label="Tăng số lượng">+</button>
    </div>
    <?php
}
