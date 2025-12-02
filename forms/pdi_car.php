<h2>Pre-Delivery Inspection (PDI) Form</h2>

<div class="form-group">
    <label for="inspector_name">Inspector Name</label>
    <input type="text" name="inspector_name" id="inspector_name"
        value="<?php echo htmlspecialchars($current_draft['inspector_name'] ?? ''); ?>">
</div>

<div class="form-group">
    <label for="inspection_date">Inspection Date</label>
    <input type="date" name="inspection_date" id="inspection_date"
        value="<?php echo htmlspecialchars($current_draft['inspection_date'] ?? ''); ?>">
</div>

<div class="form-group">
    <label for="checklist_tires">Tires Checked?</label>
    <select name="checklist_tires" id="checklist_tires">
        <option value="">Select...</option>
        <option value="Pass" <?php echo ($current_draft['checklist_tires'] ?? '') === 'Pass' ? 'selected' : ''; ?>>Pass
        </option>
        <option value="Fail" <?php echo ($current_draft['checklist_tires'] ?? '') === 'Fail' ? 'selected' : ''; ?>>Fail
        </option>
    </select>
</div>

<div class="form-group">
    <label for="checklist_lights">Lights Checked?</label>
    <select name="checklist_lights" id="checklist_lights">
        <option value="">Select...</option>
        <option value="Pass" <?php echo ($current_draft['checklist_lights'] ?? '') === 'Pass' ? 'selected' : ''; ?>>Pass
        </option>
        <option value="Fail" <?php echo ($current_draft['checklist_lights'] ?? '') === 'Fail' ? 'selected' : ''; ?>>Fail
        </option>
    </select>
</div>

<div class="form-group">
    <label for="engine_image">Engine Bay Image</label>
    <div class="file-upload">
        <input type="file" name="engine_image" id="engine_image" accept="image/*">
        <label for="engine_image" class="file-label">
            <span class="camera-icon">📷</span>
            <span class="file-text">Choose Image</span>
        </label>
        <?php if (!empty($current_draft['engine_image'])): ?>
            <div class="preview-image">
                <img src="uploads/<?php echo $current_draft['engine_image']; ?>" alt="Engine Bay" style="width: 100%;">
                <small>Current: <?php echo $current_draft['engine_image']; ?></small>
            </div>
        <?php endif; ?>
    </div>
</div>