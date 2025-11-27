<h2>Used Car Inspection Form</h2>
<div class="form-group">
    <label for="vehicle_no">Vehicle Number</label>
    <input type="text" name="vehicle_no" id="vehicle_no"
        value="<?php echo htmlspecialchars($current_draft['vehicle_no'] ?? ''); ?>">
</div>
<div class="form-group">
    <label for="mileage">Mileage (km)</label>
    <input type="number" name="mileage" id="mileage"
        value="<?php echo htmlspecialchars($current_draft['mileage'] ?? ''); ?>">
</div>
<div class="form-group">
    <label for="condition_notes">Condition Notes</label>
    <textarea name="condition_notes" id="condition_notes"
        rows="4"><?php echo htmlspecialchars($current_draft['condition_notes'] ?? ''); ?></textarea>
</div>
<div class="form-group">
    <label for="front_image">Front View Image</label>
    <input type="file" name="front_image" id="front_image" accept="image/*">
    <?php if (!empty($current_draft['front_image'])): ?>
        <div class="preview-image">
            <img src="uploads/<?php echo $current_draft['front_image']; ?>" alt="Front View" style="width: 100%;">
            <small>Current: <?php echo $current_draft['front_image']; ?></small>
        </div>
    <?php endif; ?>
</div>
<div class="form-group">
    <label for="interior_image">Interior Image</label>
    <input type="file" name="interior_image" id="interior_image" accept="image/*">
    <?php if (!empty($current_draft['interior_image'])): ?>
        <div class="preview-image">
            <img src="uploads/<?php echo $current_draft['interior_image']; ?>" alt="Interior" style="width: 100%;">
            <small>Current: <?php echo $current_draft['interior_image']; ?></small>
        </div>
    <?php endif; ?>
</div>