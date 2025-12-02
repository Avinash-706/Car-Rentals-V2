<h2>New Car Delivery Form</h2>

<div class="form-group">
    <label for="customer_name">Customer Name</label>
    <input type="text" name="customer_name" id="customer_name"
        value="<?php echo htmlspecialchars($current_draft['customer_name'] ?? ''); ?>">
</div>

<div class="form-group">
    <label for="model">Car Model</label>
    <input type="text" name="model" id="model" value="<?php echo htmlspecialchars($current_draft['model'] ?? ''); ?>">
</div>

<div class="form-group">
    <label for="delivery_date">Delivery Date</label>
    <input type="date" name="delivery_date" id="delivery_date"
        value="<?php echo htmlspecialchars($current_draft['delivery_date'] ?? ''); ?>">
</div>

<div class="form-group">
    <label for="vin">VIN</label>
    <input type="text" name="vin" id="vin" value="<?php echo htmlspecialchars($current_draft['vin'] ?? ''); ?>">
</div>

<div class="form-group">
    <label for="signature_image">Customer Signature (Image)</label>
    <div class="file-upload">
        <input type="file" name="signature_image" id="signature_image" accept="image/*">
        <label for="signature_image" class="file-label">
            <span class="camera-icon">📷</span>
            <span class="file-text">Choose Image</span>
        </label>
        <?php if (!empty($current_draft['signature_image'])): ?>
            <div class="preview-image">
                <img src="uploads/<?php echo $current_draft['signature_image']; ?>" alt="Signature" style="width: 100%;">
                <small>Current: <?php echo $current_draft['signature_image']; ?></small>
            </div>
        <?php endif; ?>
    </div>
</div>