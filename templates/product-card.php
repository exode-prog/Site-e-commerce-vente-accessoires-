<div class="product-card" data-product-id="<?php echo $product['id']; ?>">
    <div class="product-image">
        <img src="assets/images/products/<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>" />
        
        <!-- Badges -->
        <div class="product-badges">
            <?php if($product['new_arrival']): ?>
                <span class="badge badge-new">Nouveau</span>
            <?php endif; ?>
            <?php if($product['promo_price']): ?>
                <span class="badge badge-sale">Promo</span>
            <?php endif; ?>
        </div>
        
        <!-- Actions rapides -->
        <div class="product-actions">
            <button class="quick-view-btn" data-product-id="<?php echo $product['id']; ?>">
                <i class="far fa-eye"></i>
            </button>
            <button class="wishlist-btn">
                <i class="far fa-heart"></i>
            </button>
        </div>
        
        <!-- Ajout panier -->
        <button class="add-to-cart-btn">
            <i class="fas fa-shopping-bag"></i>
            Ajouter au panier
        </button>
    </div>
    
    <div class="product-info">
        <h3 class="product-name"><?php echo $product['name']; ?></h3>
        <p class="product-brand"><?php echo $product['brand']; ?></p>



<div class="product-price">
    <span class="current-price"><?php echo number_format($product['price'], 0, ',', ' '); ?> FCFA</span>
</div>


   <!--div class="product-price"> // cette partie c est pour barrer un ancien prix et mettre un nouveau
    <?php /* 
	if(isset($product['compare_price']) && $product['compare_price'] > $product['price']): ?>
        <span class="current-price"><?php echo number_format($product['price'], 0, ',', ' '); ?> FCFA</span>
        <span class="original-price"><?php echo number_format($product['compare_price'], 0, ',', ' '); ?> FCFA</span>
    <?php else: ?>
        <span class="current-price"><?php echo number_format($product['price'], 0, ',', ' '); ?> FCFA</span>
    <?php endif;*/ ?>
</div-->
    </div>
</div>
