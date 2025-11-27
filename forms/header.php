<header>
    <img src="https://carinspectionexpert.com/wp-content/uploads/2025/03/Black-and-Red-Modern-Car-Services-Logo-2-e1742534862460.png"
        alt="Car Inspection Expert Logo" class="logo">
    <h1>CAR INSPECTION REPORT</h1>
    <div class="tabs">
        <?php
        $tabs = [
            'used_car' => 'Used Car Inspection Report',
            'new_car' => 'PDI New Car',
            'pdi_car' => 'PDI EV'
        ];

        foreach ($tabs as $key => $label) {
            $active_class = ($active_tab === $key) ? 'active' : '';
            // We use type="submit" to submit the form (saving current draft) and switch tab
            echo "<button type='submit' name='target_tab' value='{$key}' class='tab-button {$active_class}'>";
            echo $label;
            echo "</button>";
        }
        ?>
        <!-- Hidden input to tell the backend we are switching tabs -->
        <input type="hidden" name="action" value="switch_tab">
    </div>
</header>