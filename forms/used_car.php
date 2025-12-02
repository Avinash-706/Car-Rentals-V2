<?php
// Helper functions for value injection
if (!function_exists('val')) {
    function val($name)
    {
    function val($name) {
        global $draft_data;
        return htmlspecialchars($draft_data[$name] ?? '');
    }
}
if (!function_exists('chk')) {
    function chk($name, $val)
    {
    function chk($name, $val) {
        global $draft_data;
        $saved = $draft_data[$name] ?? '';
        if (is_array($saved)) {
            return in_array($val, $saved) ? 'checked' : '';
        }
        return ($saved === $val) ? 'checked' : '';
    }
}
?>
<?php if ($step == 1): ?>
    <div class="step-content">
        INSPECTION DETAILS -->
        <div class="form-step active" data-step="1">
            <h2>⊙ Inspection Details</h2>
            <div class="form-group">
                <label>Enter Booking ID <span class="required">*</span></label>
                <input type="text" name="booking_id" value="<?= val('booking_id') ?>" required>
            </div>
            <div class="form-group">
                <label>Expert ID</label>
                <input type="text" name="expert_id" value="<?= val('expert_id') ?>">
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Customer Name</label>
                    <input type="text" name="customer_name" value="<?= val('customer_name') ?>">
                </div>
                <div class="form-group">
                    <label>Customer Phone</label>
                    <input type="tel" name="customer_phone" value="<?= val('customer_phone') ?>">
                </div>
            </div>
            <div class="form-group">
                <label>Date</label>
                <input type="date" name="inspection_date" value="<?= val('inspection_date') ?>">
            </div>
            <div class="form-group">
                <label>Time</label>
                <input type="time" name="inspection_time" value="<?= val('inspection_time') ?>">
            </div>
            <div class="form-group">
                <label>Inspection Address</label>
                <textarea name="inspection_address" rows="3"
                    placeholder="Provide complete address..."><?= val('inspection_address') ?></textarea>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>OBD Scanning</label>
                    <div class="radio-group">
                        <label class="radio-label">
                            <input type="radio" name="obd_scanning" value="Yes" <?= chk('obd_scanning', 'Yes') ?>> Yes
                        </label>
                        <label class="radio-label">
                            <input type="radio" name="obd_scanning" value="No" <?= chk('obd_scanning', 'No') ?>> No
                        </label>
                    </div>
                </div>
                <div class="form-group">
                    <label>Car</label>
                    <input type="text" name="car" value="<?= val('car') ?>">
                </div>
            </div>
            <div class="form-group">
                <label>Lead Owner</label>
                <input type="text" name="lead_owner" value="<?= val('lead_owner') ?>">
            </div>
            <div class="form-group">
                <label>Pending Amount</label>
                <input type="number" name="pending_amount" value="<?= val('pending_amount') ?>" step="0.01">
            </div>
        </div>
        <div class="form-navigation" style="margin-top: 20px; text-align: center;">
            <button type="submit" name="action" value="save_draft" class="tab-button" formnovalidate
                style="background: #2196F3; color: white; width: auto; display: inline-block;">Save Draft</button>
            <button type="submit" name="action" value="discard_draft" class="tab-button" formnovalidate
                onclick="return confirm('Are you sure?');"
                style="background: #f44336; color: white; width: auto; display: inline-block;">Discard Draft</button>
            <button type="submit" name="action" value="next_step" class="tab-button"
                style="background: #4CAF50; color: white; width: auto; display: inline-block;">Next</button>
        </div>
    </div>
<?php endif; ?>
<?php if ($step == 2): ?>
    <div class="step-content">
        EXPERT DETAILS -->
        <h2>⊙ Expert Details</h2>
        <div class="form-group">
            <label>Inspection 45 Minutes Delayed? <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="inspection_delayed" value="Yes" <?= chk('inspection_delayed', 'Yes') ?>
                        required> Yes
                </label>
                <label class="radio-label">
                    <input type="radio" name="inspection_delayed" value="No" <?= chk('inspection_delayed', 'No') ?>> No
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Your photo with car's number plate <span class="required">*</span></label>
            <div class="file-upload">
                <input type="file" name="car_photo" id="carPhoto" accept="image/*" required>
                <label for="carPhoto" class="file-label">
                    <span class="camera-icon">📷</span>
                    <span class="file-text">Choose Image</span>
                </label>
                <div class="file-preview" id="carPhotoPreview"></div>
            </div>
        </div>
        <div class="form-group">
            <label>Current Location <span class="required">*</span></label>
            <div class="location-help"
                style="background: #e3f2fd; padding: 10px; border-radius: 4px; margin-bottom: 10px; font-size: 13px; color: #1565c0;">
                📍 <strong>Tap "Get Location"</strong> and allow permission when your browser asks. Your coordinates will be
                filled
                automatically.
            </div>
            <div class="location-group">
                <div class="form-row">
                    <input type="text" name="latitude" value="<?= val('latitude') ?>" id="latitude" placeholder="Lat"
                        readonly required>
                    <input type="text" name="longitude" value="<?= val('longitude') ?>" id="longitude" placeholder="Long"
                        readonly required>
                    <button type="button" class="btn-location" id="fetchLocation"
                        title="Click to get your current location">📍 Get
                        Location</button>
                </div>
                <textarea name="location_address" id="locationAddress" rows="2"
                    placeholder="Location where the inspection is happening" readonly
                    required><?= val('location_address') ?></textarea>
                <div class="location-error" id="locationError" style="display: none;"></div>
            </div>
        </div>
        <div class="form-group">
            <label>Date</label>
            <input type="text" name="expert_date" value="<?= val('expert_date') ?>" id="expertDate" readonly>
        </div>
        <div class="form-group">
            <label>Time</label>
            <input type="text" name="expert_time" value="<?= val('expert_time') ?>" id="expertTime" readonly>
        </div>
    </div>
    <div class="form-navigation" style="margin-top: 20px; text-align: center;">
        <button type="submit" name="action" value="prev_step" class="tab-button" formnovalidate
            style="background: #666; color: white; width: auto; display: inline-block;">Previous</button>
        <button type="submit" name="action" value="save_draft" class="tab-button" formnovalidate
            style="background: #2196F3; color: white; width: auto; display: inline-block;">Save Draft</button>
        <button type="submit" name="action" value="discard_draft" class="tab-button" formnovalidate
            onclick="return confirm('Are you sure?');"
            style="background: #f44336; color: white; width: auto; display: inline-block;">Discard Draft</button>
        <button type="submit" name="action" value="next_step" class="tab-button"
            style="background: #4CAF50; color: white; width: auto; display: inline-block;">Next</button>
    </div>
    </div>
<?php endif; ?>
<?php if ($step == 3): ?>
    <div class="step-content">
        CAR DETAILS -->
        <h2>⊙ Car Details</h2>
        <div class="form-group">
            <label>Car Company <span class="required">*</span></label>
            <input type="text" name="car_company" value="<?= val('car_company') ?>" required>
        </div>
        <div class="form-group">
            <label>Car Registration Number <span class="required">*</span></label>
            <input type="text" name="car_registration_number" value="<?= val('car_registration_number') ?>" required>
        </div>
        <div class="form-group">
            <label>Car Registration Year (YYYY) <span class="required">*</span></label>
            <input type="text" name="car_registration_year" value="<?= val('car_registration_year') ?>" required
                pattern="\d{4}" maxlength="4" placeholder="YYYY">
            <small>Enter 4-digit year</small>
        </div>
        <div class="form-group">
            <label>Car Variant <span class="required">*</span></label>
            <input type="text" name="car_variant" value="<?= val('car_variant') ?>" required>
        </div>
        <div class="form-group">
            <label>Car Registered State <span class="required">*</span></label>
            <input type="text" name="car_registered_state" value="<?= val('car_registered_state') ?>" required>
        </div>
        <div class="form-group">
            <label>Car Registered City</label>
            <input type="text" name="car_registered_city" value="<?= val('car_registered_city') ?>">
        </div>
        <div class="form-group">
            <label>Fuel Type <span class="required">*</span></label>
            <div class="checkbox-group">
                <label class="checkbox-label">
                    <input type="checkbox" name="fuel_type[]" value="Petrol" <?= chk('fuel_type', 'Petrol') ?>> Petrol
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="fuel_type[]" value="Diesel" <?= chk('fuel_type', 'Diesel') ?>> Diesel
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="fuel_type[]" value="Electric" <?= chk('fuel_type', 'Electric') ?>> Electric
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="fuel_type[]" value="Hybrid" <?= chk('fuel_type', 'Hybrid') ?>> Hybrid
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="fuel_type[]" value="CNG" <?= chk('fuel_type', 'CNG') ?>> CNG
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Engine Capacity (in CC) <span class="required">*</span></label>
            <input type="number" name="engine_capacity" value="<?= val('engine_capacity') ?>" required min="0">
        </div>
        <div class="form-group">
            <label>Transmission <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="transmission" value="Manual" <?= chk('transmission', 'Manual') ?> required>
                    Manual
                </label>
                <label class="radio-label">
                    <input type="radio" name="transmission" value="Automatic" <?= chk('transmission', 'Automatic') ?>>
                    Automatic
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Car Colour <span class="required">*</span></label>
            <input type="text" name="car_colour" value="<?= val('car_colour') ?>" required>
        </div>
        <div class="form-group">
            <label>Car KM Current Reading <span class="required">*</span></label>
            <input type="number" name="car_km_reading" value="<?= val('car_km_reading') ?>" required min="0">
        </div>
        <div class="form-group">
            <label>Car KM Reading Photo <span class="required">*</span></label>
            <div class="file-upload">
                <input type="file" name="car_km_photo" id="carKmPhoto" accept="image/jpeg,image/jpg,image/png" required>
                <label for="carKmPhoto" class="file-label">
                    <span class="camera-icon">📷</span>
                    <span class="file-text">Choose Image</span>
                </label>
                <div class="file-preview" id="carKmPhotoPreview"></div>
            </div>
        </div>
        <div class="form-group">
            <label>Number of Car Keys Available <span class="required">*</span></label>
            <input type="number" name="car_keys_available" value="<?= val('car_keys_available') ?>" required min="0">
        </div>
        <div class="form-group">
            <label>Chassis Number <span class="required">*</span></label>
            <input type="text" name="chassis_number" value="<?= val('chassis_number') ?>" required>
        </div>
        <div class="form-group">
            <label>Engine Number <span class="required">*</span></label>
            <input type="text" name="engine_number" value="<?= val('engine_number') ?>" required>
        </div>
        <div class="form-group">
            <label>Chassis No Plate <span class="required">*</span></label>
            <div class="file-upload">
                <input type="file" name="chassis_plate_photo" id="chassisPlatePhoto" accept="image/jpeg,image/jpg,image/png"
                    required>
                <label for="chassisPlatePhoto" class="file-label">
                    <span class="camera-icon">📷</span>
                    <span class="file-text">Choose Image</span>
                </label>
                <div class="file-preview" id="chassisPlatePhotoPreview"></div>
            </div>
        </div>
    </div>
    <div class="form-navigation" style="margin-top: 20px; text-align: center;">
        <button type="submit" name="action" value="prev_step" class="tab-button" formnovalidate
            style="background: #666; color: white; width: auto; display: inline-block;">Previous</button>
        <button type="submit" name="action" value="save_draft" class="tab-button" formnovalidate
            style="background: #2196F3; color: white; width: auto; display: inline-block;">Save Draft</button>
        <button type="submit" name="action" value="discard_draft" class="tab-button" formnovalidate
            onclick="return confirm('Are you sure?');"
            style="background: #f44336; color: white; width: auto; display: inline-block;">Discard Draft</button>
        <button type="submit" name="action" value="next_step" class="tab-button"
            style="background: #4CAF50; color: white; width: auto; display: inline-block;">Next</button>
    </div>
    </div>
<?php endif; ?>
<?php if ($step == 4): ?>
    <div class="step-content">
        CAR DOCUMENTS -->
        <h2>⊙ Car Documents</h2>
        <div class="form-group">
            <label>Registration Certificate <span class="required">*</span></label>
            <div class="checkbox-group">
                <label class="checkbox-label">
                    <input type="checkbox" name="registration_certificate[]" value="Available"
                        <?= chk('registration_certificate', 'Available') ?>> Available
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="registration_certificate[]" value="Expired"
                        <?= chk('registration_certificate', 'Expired') ?>> Expired
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="registration_certificate[]" value="Not Available"
                        <?= chk('registration_certificate', 'Not Available') ?>> Not Available
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Car Insurance <span class="required">*</span></label>
            <div class="checkbox-group">
                <label class="checkbox-label">
                    <input type="checkbox" name="car_insurance[]" value="Available" <?= chk('car_insurance', 'Available') ?>>
                    Available
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="car_insurance[]" value="Not Available" <?= chk('car_insurance', 'Not Available') ?>> Not Available
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="car_insurance[]" value="Expired" <?= chk('car_insurance', 'Expired') ?>>
                    Expired
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Car Finance NOC <span class="required">*</span></label>
            <div class="checkbox-group">
                <label class="checkbox-label">
                    <input type="checkbox" name="car_finance_noc[]" value="Available" <?= chk('car_finance_noc', 'Available') ?>>
                    Available
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="car_finance_noc[]" value="Not Available" <?= chk('car_finance_noc', 'Not Available') ?>> Not Available
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="car_finance_noc[]" value="Not Required" <?= chk('car_finance_noc', 'Not Required') ?>> Not Required
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Car Purchase Invoice <span class="required">*</span></label>
            <div class="checkbox-group">
                <label class="checkbox-label">
                    <input type="checkbox" name="car_purchase_invoice[]" value="Available" <?= chk('car_purchase_invoice', 'Available') ?>> Available
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="car_purchase_invoice[]" value="Not Available"
                        <?= chk('car_purchase_invoice', 'Not Available') ?>> Not Available
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="car_purchase_invoice[]" value="Not Required" <?= chk('car_purchase_invoice', 'Not Required') ?>> Not Required
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Bi-Fuel Certification <span class="required">*</span></label>
            <div class="checkbox-group">
                <label class="checkbox-label">
                    <input type="checkbox" name="bifuel_certification[]" value="Available" <?= chk('bifuel_certification', 'Available') ?>> Available
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="bifuel_certification[]" value="Not Required" <?= chk('bifuel_certification', 'Not Required') ?>> Not Required
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="bifuel_certification[]" value="Not Available"
                        <?= chk('bifuel_certification', 'Not Available') ?>> Not Available
                </label>
            </div>
        </div>
    </div>
    <div class="form-navigation" style="margin-top: 20px; text-align: center;">
        <button type="submit" name="action" value="prev_step" class="tab-button" formnovalidate
            style="background: #666; color: white; width: auto; display: inline-block;">Previous</button>
        <button type="submit" name="action" value="save_draft" class="tab-button" formnovalidate
            style="background: #2196F3; color: white; width: auto; display: inline-block;">Save Draft</button>
        <button type="submit" name="action" value="discard_draft" class="tab-button" formnovalidate
            onclick="return confirm('Are you sure?');"
            style="background: #f44336; color: white; width: auto; display: inline-block;">Discard Draft</button>
        <button type="submit" name="action" value="next_step" class="tab-button"
            style="background: #4CAF50; color: white; width: auto; display: inline-block;">Next</button>
    </div>
    </div>
<?php endif; ?>
<?php if ($step == 5): ?>
    <div class="step-content">
        BODY FRAME ACCIDENTAL CHECKLIST -->
        <h2>⊙ Body Frame Accidental Checklist</h2>
        <!-- Radiator Core Support -->
        <div class="form-group">
            <label>Radiator Core Support <span class="required">*</span></label>
            <div class="checkbox-group" data-ok-group="radiator_core">
                <label class="checkbox-label">
                    <input type="checkbox" name="radiator_core[]" value="Accidental" <?= chk('radiator_core', 'Accidental') ?>> Accidental
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="radiator_core[]" value="OK" <?= chk('radiator_core', 'OK') ?>
                        data-ok-checkbox> OK
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="radiator_core[]" value="Rusted" <?= chk('radiator_core', 'Rusted') ?>>
                    Rusted
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Radiator Core Support Image <span class="required">*</span></label>
            <div class="file-upload">
                <input type="file" name="radiator_core_image" id="radiatorCoreImage" accept="image/jpeg,image/jpg,image/png"
                    required>
                <label for="radiatorCoreImage" class="file-label">
                    <span class="camera-icon">📷</span>
                    <span class="file-text">Choose Image</span>
                </label>
                <div class="file-preview" id="radiatorCoreImagePreview"></div>
            </div>
        </div> <!-- Match Chassis No Plate -->
        <div class="form-group">
            <label>Match Chassis No Plate with Real Body <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="match_chassis" value="Matching" <?= chk('match_chassis', 'Matching') ?>
                        required> Matching
                </label>
                <label class="radio-label">
                    <input type="radio" name="match_chassis" value="Not Matching" <?= chk('match_chassis', 'Not Matching') ?>> Not Matching
                </label>
                <label class="radio-label">
                    <input type="radio" name="match_chassis" value="Not Able To Locate" <?= chk('match_chassis', 'Not Able To Locate') ?>> Not Able To Locate
                </label>
            </div>
        </div> <!-- Driver Side Strut Tower Apron -->
        <div class="form-group">
            <label>Driver Side Strut Tower Apron <span class="required">*</span></label>
            <div class="checkbox-group" data-ok-group="driver_strut">
                <label class="checkbox-label">
                    <input type="checkbox" name="driver_strut[]" value="Accidental" <?= chk('driver_strut', 'Accidental') ?>>
                    Accidental
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="driver_strut[]" value="OK" <?= chk('driver_strut', 'OK') ?>
                        data-ok-checkbox> OK
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="driver_strut[]" value="Rusted" <?= chk('driver_strut', 'Rusted') ?>> Rusted
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Driver Side Strut Tower Apron Image <span class="required">*</span></label>
            <div class="file-upload">
                <input type="file" name="driver_strut_image" id="driverStrutImage" accept="image/jpeg,image/jpg,image/png"
                    required>
                <label for="driverStrutImage" class="file-label">
                    <span class="camera-icon">📷</span>
                    <span class="file-text">Choose Image</span>
                </label>
                <div class="file-preview" id="driverStrutImagePreview"></div>
            </div>
        </div> <!-- Passenger Strut Tower Apron -->
        <div class="form-group">
            <label>Passenger Strut Tower Apron <span class="required">*</span></label>
            <div class="checkbox-group" data-ok-group="passenger_strut">
                <label class="checkbox-label">
                    <input type="checkbox" name="passenger_strut[]" value="Accidental" <?= chk('passenger_strut', 'Accidental') ?>> Accidental
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="passenger_strut[]" value="OK" <?= chk('passenger_strut', 'OK') ?>
                        data-ok-checkbox> OK
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="passenger_strut[]" value="Rusted" <?= chk('passenger_strut', 'Rusted') ?>>
                    Rusted
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Passenger Strut Tower Apron Image <span class="required">*</span></label>
            <div class="file-upload">
                <input type="file" name="passenger_strut_image" id="passengerStrutImage"
                    accept="image/jpeg,image/jpg,image/png" required>
                <label for="passengerStrutImage" class="file-label">
                    <span class="camera-icon">📷</span>
                    <span class="file-text">Choose Image</span>
                </label>
                <div class="file-preview" id="passengerStrutImagePreview"></div>
            </div>
        </div> <!-- Front Bonnet UnderBody -->
        <div class="form-group">
            <label>Front Bonnet UnderBody <span class="required">*</span></label>
            <div class="checkbox-group" data-ok-group="front_bonnet">
                <label class="checkbox-label">
                    <input type="checkbox" name="front_bonnet[]" value="Accidental" <?= chk('front_bonnet', 'Accidental') ?>>
                    Accidental
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="front_bonnet[]" value="Scratches" <?= chk('front_bonnet', 'Scratches') ?>>
                    Scratches
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="front_bonnet[]" value="Repainted" <?= chk('front_bonnet', 'Repainted') ?>>
                    Repainted
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="front_bonnet[]" value="Rusted" <?= chk('front_bonnet', 'Rusted') ?>> Rusted
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="front_bonnet[]" value="OK" <?= chk('front_bonnet', 'OK') ?>
                        data-ok-checkbox> OK
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Front Bonnet UnderBody Image <span class="required">*</span></label>
            <div class="file-upload">
                <input type="file" name="front_bonnet_image" id="frontBonnetImage" accept="image/jpeg,image/jpg,image/png"
                    required>
                <label for="frontBonnetImage" class="file-label">
                    <span class="camera-icon">📷</span>
                    <span class="file-text">Choose Image</span>
                </label>
                <div class="file-preview" id="frontBonnetImagePreview"></div>
            </div>
        </div> <!-- Boot Floor -->
        <div class="form-group">
            <label>Boot Floor <span class="required">*</span></label>
            <div class="checkbox-group" data-ok-group="boot_floor">
                <label class="checkbox-label">
                    <input type="checkbox" name="boot_floor[]" value="Scratches" <?= chk('boot_floor', 'Scratches') ?>>
                    Scratches
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="boot_floor[]" value="Rusted" <?= chk('boot_floor', 'Rusted') ?>> Rusted
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="boot_floor[]" value="Accidental" <?= chk('boot_floor', 'Accidental') ?>>
                    Accidental
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="boot_floor[]" value="Repainted" <?= chk('boot_floor', 'Repainted') ?>>
                    Repainted
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="boot_floor[]" value="OK" <?= chk('boot_floor', 'OK') ?> data-ok-checkbox> OK
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Boot Floor Image <span class="required">*</span></label>
            <div class="file-upload">
                <input type="file" name="boot_floor_image" id="bootFloorImage" accept="image/jpeg,image/jpg,image/png"
                    required>
                <label for="bootFloorImage" class="file-label">
                    <span class="camera-icon">📷</span>
                    <span class="file-text">Choose Image</span>
                </label>
                <div class="file-preview" id="bootFloorImagePreview"></div>
            </div>
        </div>
    </div>
    <div class="form-navigation" style="margin-top: 20px; text-align: center;">
        <button type="submit" name="action" value="prev_step" class="tab-button" formnovalidate
            style="background: #666; color: white; width: auto; display: inline-block;">Previous</button>
        <button type="submit" name="action" value="save_draft" class="tab-button" formnovalidate
            style="background: #2196F3; color: white; width: auto; display: inline-block;">Save Draft</button>
        <button type="submit" name="action" value="discard_draft" class="tab-button" formnovalidate
            onclick="return confirm('Are you sure?');"
            style="background: #f44336; color: white; width: auto; display: inline-block;">Discard Draft</button>
        <button type="submit" name="action" value="next_step" class="tab-button"
            style="background: #4CAF50; color: white; width: auto; display: inline-block;">Next</button>
    </div>
    </div>
<?php endif; ?>
<?php if ($step == 6): ?>
    <div class="step-content">
        EXTERIOR BODY -->
        <h2>⊙ Exterior Body</h2>
        <div class="form-group">
            <label>Front Bumper <span class="required">*</span></label>
            <div class="checkbox-group" data-ok-group="front_bumper">
                <label class="checkbox-label">
                    <input type="checkbox" name="front_bumper[]" value="Scratches" <?= chk('front_bumper', 'Scratches') ?>>
                    Scratches
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="front_bumper[]" value="Dent" <?= chk('front_bumper', 'Dent') ?>> Dent
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="front_bumper[]" value="Repainted" <?= chk('front_bumper', 'Repainted') ?>>
                    Repainted
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="front_bumper[]" value="OK" <?= chk('front_bumper', 'OK') ?>
                        data-ok-checkbox> OK
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Rear Bumper <span class="required">*</span></label>
            <div class="checkbox-group" data-ok-group="rear_bumper">
                <label class="checkbox-label">
                    <input type="checkbox" name="rear_bumper[]" value="Scratches" <?= chk('rear_bumper', 'Scratches') ?>>
                    Scratches
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="rear_bumper[]" value="Dent" <?= chk('rear_bumper', 'Dent') ?>> Dent
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="rear_bumper[]" value="Repainted" <?= chk('rear_bumper', 'Repainted') ?>>
                    Repainted
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="rear_bumper[]" value="OK" <?= chk('rear_bumper', 'OK') ?> data-ok-checkbox>
                    OK
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Bonnet <span class="required">*</span></label>
            <div class="checkbox-group" data-ok-group="bonnet">
                <label class="checkbox-label">
                    <input type="checkbox" name="bonnet[]" value="Scratches" <?= chk('bonnet', 'Scratches') ?>> Scratches
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="bonnet[]" value="Dent" <?= chk('bonnet', 'Dent') ?>> Dent
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="bonnet[]" value="Repainted" <?= chk('bonnet', 'Repainted') ?>> Repainted
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="bonnet[]" value="Rusted" <?= chk('bonnet', 'Rusted') ?>> Rusted
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="bonnet[]" value="OK" <?= chk('bonnet', 'OK') ?> data-ok-checkbox> OK
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Roof <span class="required">*</span></label>
            <div class="checkbox-group" data-ok-group="roof">
                <label class="checkbox-label">
                    <input type="checkbox" name="roof[]" value="Scratches" <?= chk('roof', 'Scratches') ?>> Scratches
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="roof[]" value="Dent" <?= chk('roof', 'Dent') ?>> Dent
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="roof[]" value="Repainted" <?= chk('roof', 'Repainted') ?>> Repainted
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="roof[]" value="OK" <?= chk('roof', 'OK') ?> data-ok-checkbox> OK
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Windshield <span class="required">*</span></label>
            <div class="checkbox-group" data-ok-group="windshield">
                <label class="checkbox-label">
                    <input type="checkbox" name="windshield[]" value="Cracked" <?= chk('windshield', 'Cracked') ?>> Cracked
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="windshield[]" value="Scratches" <?= chk('windshield', 'Scratches') ?>>
                    Scratches
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="windshield[]" value="OK" <?= chk('windshield', 'OK') ?> data-ok-checkbox> OK
                </label>
            </div>
        </div>
    </div>
    <div class="form-navigation" style="margin-top: 20px; text-align: center;">
        <button type="submit" name="action" value="prev_step" class="tab-button" formnovalidate
            style="background: #666; color: white; width: auto; display: inline-block;">Previous</button>
        <button type="submit" name="action" value="save_draft" class="tab-button" formnovalidate
            style="background: #2196F3; color: white; width: auto; display: inline-block;">Save Draft</button>
        <button type="submit" name="action" value="discard_draft" class="tab-button" formnovalidate
            onclick="return confirm('Are you sure?');"
            style="background: #f44336; color: white; width: auto; display: inline-block;">Discard Draft</button>
        <button type="submit" name="action" value="next_step" class="tab-button"
            style="background: #4CAF50; color: white; width: auto; display: inline-block;">Next</button>
    </div>
    </div>
<?php endif; ?>
<?php if ($step == 7): ?>
    <div class="step-content">
        ENGINE (BEFORE TEST DRIVE) -->
        <h2>⊙ Engine (Before Test Drive)</h2>
        <div class="form-group">
            <label>Car Start Image <span class="required">*</span></label>
            <div class="file-upload">
                <input type="file" name="car_start_image" id="carStartImage" accept="image/jpeg,image/jpg,image/png"
                    required>
                <label for="carStartImage" class="file-label">
                    <span class="camera-icon">📷</span>
                    <span class="file-text">Choose Image</span>
                </label>
                <div class="file-preview" id="carStartImagePreview"></div>
            </div>
        </div>
        <div class="form-group">
            <label>Car Start <span class="required">*</span></label>
            <div class="checkbox-group" data-ok-group="car_start">
                <label class="checkbox-label">
                    <input type="checkbox" name="car_start[]" value="Ok" <?= chk('car_start', 'Ok') ?> data-ok-checkbox> Ok
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="car_start[]" value="Not Ok" <?= chk('car_start', 'Not Ok') ?>> Not Ok
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Wiring Image <span class="required">*</span></label>
            <div class="file-upload">
                <input type="file" name="wiring_image" id="wiringImage" accept="image/jpeg,image/jpg,image/png" required>
                <label for="wiringImage" class="file-label">
                    <span class="camera-icon">📷</span>
                    <span class="file-text">Choose Image</span>
                </label>
                <div class="file-preview" id="wiringImagePreview"></div>
            </div>
        </div>
        <div class="form-group">
            <label>Wiring <span class="required">*</span></label>
            <div class="checkbox-group" data-ok-group="wiring">
                <label class="checkbox-label">
                    <input type="checkbox" name="wiring[]" value="Ok" <?= chk('wiring', 'Ok') ?> data-ok-checkbox> Ok
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="wiring[]" value="Original Wiring Changed" <?= chk('wiring', 'Original Wiring Changed') ?>> Original Wiring Changed
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="wiring[]" value="Damaged" <?= chk('wiring', 'Damaged') ?>> Damaged
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Engine Oil Quality Image <span class="required">*</span></label>
            <div class="file-upload">
                <input type="file" name="engine_oil_image" id="engineOilImage" accept="image/jpeg,image/jpg,image/png"
                    required>
                <label for="engineOilImage" class="file-label">
                    <span class="camera-icon">📷</span>
                    <span class="file-text">Choose Image</span>
                </label>
                <div class="file-preview" id="engineOilImagePreview"></div>
            </div>
        </div>
        <div class="form-group">
            <label>Engine Oil Quality <span class="required">*</span></label>
            <div class="checkbox-group" data-ok-group="engine_oil">
                <label class="checkbox-label">
                    <input type="checkbox" name="engine_oil[]" value="Low Level" <?= chk('engine_oil', 'Low Level') ?>> Low
                    Level
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="engine_oil[]" value="Oil Change Needed" <?= chk('engine_oil', 'Oil Change Needed') ?>> Oil Change Needed
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="engine_oil[]" value="Tar Found" <?= chk('engine_oil', 'Tar Found') ?>> Tar
                    Found
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="engine_oil[]" value="Clean and Complete" <?= chk('engine_oil', 'Clean and Complete') ?>> Clean and Complete
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Engine Oil Cap <span class="required">*</span></label>
            <div class="checkbox-group" data-ok-group="engine_oil_cap">
                <label class="checkbox-label">
                    <input type="checkbox" name="engine_oil_cap[]" value="Clean" <?= chk('engine_oil_cap', 'Clean') ?>> Clean
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="engine_oil_cap[]" value="Sludge Present" <?= chk('engine_oil_cap', 'Sludge Present') ?>> Sludge Present
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Engine Mounting and Components <span class="required">*</span></label>
            <div class="checkbox-group" data-ok-group="engine_mounting">
                <label class="checkbox-label">
                    <input type="checkbox" name="engine_mounting[]" value="Ok" <?= chk('engine_mounting', 'Ok') ?>
                        data-ok-checkbox>
                    Ok
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="engine_mounting[]" value="Not Ok" <?= chk('engine_mounting', 'Not Ok') ?>>
                    Not Ok
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Coolant Level <span class="required">*</span></label>
            <div class="checkbox-group" data-ok-group="coolant_level">
                <label class="checkbox-label">
                    <input type="checkbox" name="coolant_level[]" value="Ok" <?= chk('coolant_level', 'Ok') ?>
                        data-ok-checkbox> Ok
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="coolant_level[]" value="Not Ok" <?= chk('coolant_level', 'Not Ok') ?>> Not
                    Ok
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Coolant Quality <span class="required">*</span></label>
            <div class="checkbox-group" data-ok-group="coolant_quality">
                <label class="checkbox-label">
                    <input type="checkbox" name="coolant_quality[]" value="Ok" <?= chk('coolant_quality', 'Ok') ?>
                        data-ok-checkbox>
                    Ok
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="coolant_quality[]" value="Oil Present" <?= chk('coolant_quality', 'Oil Present') ?>>
                    Oil Present
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="coolant_quality[]" value="Water Mixed" <?= chk('coolant_quality', 'Water Mixed') ?>>
                    Water Mixed
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Smoke Emission Image <span class="required">*</span></label>
            <div class="file-upload">
                <input type="file" name="smoke_emission_image" id="smokeEmissionImage"
                    accept="image/jpeg,image/jpg,image/png" required>
                <label for="smokeEmissionImage" class="file-label">
                    <span class="camera-icon">📷</span>
                    <span class="file-text">Choose Image</span>
                </label>
                <div class="file-preview" id="smokeEmissionImagePreview"></div>
            </div>
        </div>
        <div class="form-group">
            <label>Smoke Emission <span class="required">*</span></label>
            <div class="checkbox-group" data-ok-group="smoke_emission">
                <label class="checkbox-label">
                    <input type="checkbox" name="smoke_emission[]" value="Present" <?= chk('smoke_emission', 'Present') ?>>
                    Present
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="smoke_emission[]" value="Ok" <?= chk('smoke_emission', 'Ok') ?>
                        data-ok-checkbox> Ok
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Battery <span class="required">*</span></label>
            <div class="checkbox-group" data-ok-group="battery">
                <label class="checkbox-label">
                    <input type="checkbox" name="battery[]" value="Damaged" <?= chk('battery', 'Damaged') ?>> Damaged
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="battery[]" value="Acid Leakage" <?= chk('battery', 'Acid Leakage') ?>> Acid
                    Leakage
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="battery[]" value="Rusted / Dissolved Tray" <?= chk('battery', 'Rusted / Dissolved Tray') ?>> Rusted / Dissolved Tray
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="battery[]" value="Ok" <?= chk('battery', 'Ok') ?> data-ok-checkbox> Ok
                </label>
            </div>
        </div>
    </div>
    <div class="form-navigation" style="margin-top: 20px; text-align: center;">
        <button type="submit" name="action" value="prev_step" class="tab-button" formnovalidate
            style="background: #666; color: white; width: auto; display: inline-block;">Previous</button>
        <button type="submit" name="action" value="save_draft" class="tab-button" formnovalidate
            style="background: #2196F3; color: white; width: auto; display: inline-block;">Save Draft</button>
        <button type="submit" name="action" value="discard_draft" class="tab-button" formnovalidate
            onclick="return confirm('Are you sure?');"
            style="background: #f44336; color: white; width: auto; display: inline-block;">Discard Draft</button>
        <button type="submit" name="action" value="next_step" class="tab-button"
            style="background: #4CAF50; color: white; width: auto; display: inline-block;">Next</button>
    </div>
    </div>
<?php endif; ?>
<?php if ($step == 8): ?>
    <div class="step-content">
        OBD SCAN -->
        <h2>⊙ OBD Scan</h2>
        <div class="form-group">
            <label>Any Fault Codes Present? <span class="required">*</span></label>
            <div class="checkbox-group">
                <label class="checkbox-label">
                    <input type="checkbox" name="fault_codes[]" value="Yes" <?= chk('fault_codes', 'Yes') ?>> Yes
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="fault_codes[]" value="No" <?= chk('fault_codes', 'No') ?>> No
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="fault_codes[]" value="Port Not Working" <?= chk('fault_codes', 'Port Not Working') ?>> Port Not Working
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="fault_codes[]" value="Not Checked" <?= chk('fault_codes', 'Not Checked') ?>>
                    Not Checked
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>OBD Scan Photo <span class="required">*</span></label>
            <div class="file-upload">
                <input type="file" name="obd_scan_photo" id="obdScanPhoto" accept="image/jpeg,image/jpg,image/png" required>
                <label for="obdScanPhoto" class="file-label">
                    <span class="camera-icon">📷</span>
                    <span class="file-text">Choose Image</span>
                </label>
                <div class="file-preview" id="obdScanPhotoPreview"></div>
            </div>
        </div>
    </div>
    <div class="form-navigation" style="margin-top: 20px; text-align: center;">
        <button type="submit" name="action" value="prev_step" class="tab-button" formnovalidate
            style="background: #666; color: white; width: auto; display: inline-block;">Previous</button>
        <button type="submit" name="action" value="save_draft" class="tab-button" formnovalidate
            style="background: #2196F3; color: white; width: auto; display: inline-block;">Save Draft</button>
        <button type="submit" name="action" value="discard_draft" class="tab-button" formnovalidate
            onclick="return confirm('Are you sure?');"
            style="background: #f44336; color: white; width: auto; display: inline-block;">Discard Draft</button>
        <button type="submit" name="action" value="next_step" class="tab-button"
            style="background: #4CAF50; color: white; width: auto; display: inline-block;">Next</button>
    </div>
    </div>
<?php endif; ?>
<?php if ($step == 9): ?>
    <div class="step-content">
        ELECTRICAL AND INTERIOR -->
        <h2>⊙ Electrical and Interior</h2>
        <div class="form-group">
            <label>Central Lock Working <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="central_lock" value="Ok" <?= chk('central_lock', 'Ok') ?> required> Ok
                </label>
                <label class="radio-label">
                    <input type="radio" name="central_lock" value="Not Ok" <?= chk('central_lock', 'Not Ok') ?> required> Not
                    Ok
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Ignition Switch / Push Button <span class="required">*</span></label>
            <small>Start the car engine</small>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="ignition_switch" value="Ok" <?= chk('ignition_switch', 'Ok') ?> required> Ok
                </label>
                <label class="radio-label">
                    <input type="radio" name="ignition_switch" value="Not Ok" <?= chk('ignition_switch', 'Not Ok') ?>
                        required>
                    Not Ok
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Driver - Front Indicator <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="driver_front_indicator" value="Working" <?= chk('driver_front_indicator', 'Working') ?> required> Working
                </label>
                <label class="radio-label">
                    <input type="radio" name="driver_front_indicator" value="Not Working" <?= chk('driver_front_indicator', 'Not Working') ?> required> Not Working
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Passenger - Front Indicator <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="passenger_front_indicator" value="Working" <?= chk('passenger_front_indicator', 'Working') ?> required> Working
                </label>
                <label class="radio-label">
                    <input type="radio" name="passenger_front_indicator" value="Not Working"
                        <?= chk('passenger_front_indicator', 'Not Working') ?> required> Not Working
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Driver Headlight <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="driver_headlight" value="Working" <?= chk('driver_headlight', 'Working') ?>
                        required>
                    Working
                </label>
                <label class="radio-label">
                    <input type="radio" name="driver_headlight" value="Not Working" <?= chk('driver_headlight', 'Not Working') ?> required> Not Working
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Driver Headlight Highbeam <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="driver_headlight_highbeam" value="Working" <?= chk('driver_headlight_highbeam', 'Working') ?> required> Working
                </label>
                <label class="radio-label">
                    <input type="radio" name="driver_headlight_highbeam" value="Not Working"
                        <?= chk('driver_headlight_highbeam', 'Not Working') ?> required> Not Working
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Passenger Headlight <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="passenger_headlight" value="Working" <?= chk('passenger_headlight', 'Working') ?> required> Working
                </label>
                <label class="radio-label">
                    <input type="radio" name="passenger_headlight" value="Not Working" <?= chk('passenger_headlight', 'Not Working') ?> required> Not Working
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Passenger Headlight Highbeam <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="passenger_headlight_highbeam" value="Working"
                        <?= chk('passenger_headlight_highbeam', 'Working') ?> required> Working
                </label>
                <label class="radio-label">
                    <input type="radio" name="passenger_headlight_highbeam" value="Not Working"
                        <?= chk('passenger_headlight_highbeam', 'Not Working') ?> required> Not Working
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Front Number Plate Light <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="front_number_plate_light" value="Working" <?= chk('front_number_plate_light', 'Working') ?> required> Working
                </label>
                <label class="radio-label">
                    <input type="radio" name="front_number_plate_light" value="Not Working"
                        <?= chk('front_number_plate_light', 'Not Working') ?> required> Not Working
                </label>
                <label class="radio-label">
                    <input type="radio" name="front_number_plate_light" value="Not Available"
                        <?= chk('front_number_plate_light', 'Not Available') ?> required> Not Available
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Driver Back Indicator <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="driver_back_indicator" value="Working" <?= chk('driver_back_indicator', 'Working') ?> required> Working
                </label>
                <label class="radio-label">
                    <input type="radio" name="driver_back_indicator" value="Not Working" <?= chk('driver_back_indicator', 'Not Working') ?> required> Not Working
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Passenger Back Indicator <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="passenger_back_indicator" value="Working" <?= chk('passenger_back_indicator', 'Working') ?> required> Working
                </label>
                <label class="radio-label">
                    <input type="radio" name="passenger_back_indicator" value="Not Working"
                        <?= chk('passenger_back_indicator', 'Not Working') ?> required> Not Working
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Back Number Plate Light <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="back_number_plate_light" value="Working" <?= chk('back_number_plate_light', 'Working') ?> required> Working
                </label>
                <label class="radio-label">
                    <input type="radio" name="back_number_plate_light" value="Not Working" <?= chk('back_number_plate_light', 'Not Working') ?> required> Not Working
                </label>
                <label class="radio-label">
                    <input type="radio" name="back_number_plate_light" value="Not Available"
                        <?= chk('back_number_plate_light', 'Not Available') ?> required> Not Available
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Brake Light Driver <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="brake_light_driver" value="Working" <?= chk('brake_light_driver', 'Working') ?>
                        required> Working
                </label>
                <label class="radio-label">
                    <input type="radio" name="brake_light_driver" value="Not Working" <?= chk('brake_light_driver', 'Not Working') ?> required> Not Working
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Brake Light Passenger <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="brake_light_passenger" value="Working" <?= chk('brake_light_passenger', 'Working') ?> required> Working
                </label>
                <label class="radio-label">
                    <input type="radio" name="brake_light_passenger" value="Not Working" <?= chk('brake_light_passenger', 'Not Working') ?> required> Not Working
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Driver Tail Light <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="driver_tail_light" value="Working" <?= chk('driver_tail_light', 'Working') ?>
                        required>
                    Working
                </label>
                <label class="radio-label">
                    <input type="radio" name="driver_tail_light" value="Not Working" <?= chk('driver_tail_light', 'Not Working') ?> required> Not Working
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Passenger Tail Light <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="passenger_tail_light" value="Working" <?= chk('passenger_tail_light', 'Working') ?> required> Working
                </label>
                <label class="radio-label">
                    <input type="radio" name="passenger_tail_light" value="Not Working" <?= chk('passenger_tail_light', 'Not Working') ?> required> Not Working
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Steering Wheel Condition <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="steering_wheel_condition" value="Ok" <?= chk('steering_wheel_condition', 'Ok') ?> required> Ok
                </label>
                <label class="radio-label">
                    <input type="radio" name="steering_wheel_condition" value="Not Ok" <?= chk('steering_wheel_condition', 'Not Ok') ?> required> Not Ok
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Steering Mounted Controls <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="steering_mounted_controls" value="Working" <?= chk('steering_mounted_controls', 'Working') ?> required> Working
                </label>
                <label class="radio-label">
                    <input type="radio" name="steering_mounted_controls" value="Not Working"
                        <?= chk('steering_mounted_controls', 'Not Working') ?> required> Not Working
                </label>
                <label class="radio-label">
                    <input type="radio" name="steering_mounted_controls" value="Not Applicable"
                        <?= chk('steering_mounted_controls', 'Not Applicable') ?> required> Not Applicable
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Back Camera <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="back_camera" value="Working" <?= chk('back_camera', 'Working') ?> required>
                    Working
                </label>
                <label class="radio-label">
                    <input type="radio" name="back_camera" value="Not Working" <?= chk('back_camera', 'Not Working') ?>
                        required> Not
                    Working
                </label>
                <label class="radio-label">
                    <input type="radio" name="back_camera" value="Not Applicable" <?= chk('back_camera', 'Not Applicable') ?>
                        required> Not Applicable
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Reverse Parking Sensor <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="reverse_parking_sensor" value="Working" <?= chk('reverse_parking_sensor', 'Working') ?> required> Working
                </label>
                <label class="radio-label">
                    <input type="radio" name="reverse_parking_sensor" value="Not Working" <?= chk('reverse_parking_sensor', 'Not Working') ?> required> Not Working
                </label>
                <label class="radio-label">
                    <input type="radio" name="reverse_parking_sensor" value="Not Applicable"
                        <?= chk('reverse_parking_sensor', 'Not Applicable') ?> required> Not Applicable
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Multi Function Display <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="multi_function_display" value="Working" <?= chk('multi_function_display', 'Working') ?> required> Working
                </label>
                <label class="radio-label">
                    <input type="radio" name="multi_function_display" value="Not Working" <?= chk('multi_function_display', 'Not Working') ?> required> Not Working
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Multi Function Display Image <span class="required">*</span></label>
            <div class="file-upload">
                <input type="file" name="multi_function_display_image" id="multiFunctionDisplayImage"
                    accept="image/jpeg,image/jpg,image/png" required>
                <label for="multiFunctionDisplayImage" class="file-label">
                    <span class="camera-icon">📷</span>
                    <span class="file-text">Choose Image</span>
                </label>
                <div class="file-preview" id="multiFunctionDisplayImagePreview"></div>
            </div>
        </div>
        <div class="form-group">
            <label>In Car Start</label>
            <input type="text" name="in_car_start" value="<?= val('in_car_start') ?>">
        </div>
        <div class="form-group">
            <label>Car Horn <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="car_horn" value="Working" <?= chk('car_horn', 'Working') ?> required> Working
                </label>
                <label class="radio-label">
                    <input type="radio" name="car_horn" value="Not Working" <?= chk('car_horn', 'Not Working') ?> required>
                    Not
                    Working
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Entertainment System <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="entertainment_system" value="Working" <?= chk('entertainment_system', 'Working') ?> required> Working
                </label>
                <label class="radio-label">
                    <input type="radio" name="entertainment_system" value="Not Working" <?= chk('entertainment_system', 'Not Working') ?> required> Not Working
                </label>
                <label class="radio-label">
                    <input type="radio" name="entertainment_system" value="Not Applicable" <?= chk('entertainment_system', 'Not Applicable') ?> required> Not Applicable
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Cruise Control <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="cruise_control" value="Working" <?= chk('cruise_control', 'Working') ?>
                        required>
                    Working
                </label>
                <label class="radio-label">
                    <input type="radio" name="cruise_control" value="Not Working" <?= chk('cruise_control', 'Not Working') ?>
                        required> Not Working
                </label>
                <label class="radio-label">
                    <input type="radio" name="cruise_control" value="Not Applicable" <?= chk('cruise_control', 'Not Applicable') ?> required> Not Applicable
                </label>
                <label class="radio-label">
                    <input type="radio" name="cruise_control" value="Not Able to Check" <?= chk('cruise_control', 'Not Able to Check') ?> required> Not Able to Check
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Interior Lights <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="interior_lights" value="Working" <?= chk('interior_lights', 'Working') ?>
                        required>
                    Working
                </label>
                <label class="radio-label">
                    <input type="radio" name="interior_lights" value="Not Working" <?= chk('interior_lights', 'Not Working') ?> required> Not Working
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Sun Roof <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="sun_roof" value="Working" <?= chk('sun_roof', 'Working') ?> required> Working
                </label>
                <label class="radio-label">
                    <input type="radio" name="sun_roof" value="Not Working" <?= chk('sun_roof', 'Not Working') ?> required>
                    Not
                    Working
                </label>
                <label class="radio-label">
                    <input type="radio" name="sun_roof" value="Not Applicable" <?= chk('sun_roof', 'Not Applicable') ?>
                        required> Not
                    Applicable
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Bonnet Release Operation <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="bonnet_release_operation" value="Working" <?= chk('bonnet_release_operation', 'Working') ?> required> Working
                </label>
                <label class="radio-label">
                    <input type="radio" name="bonnet_release_operation" value="Not Working"
                        <?= chk('bonnet_release_operation', 'Not Working') ?> required> Not Working
                </label>
                <label class="radio-label">
                    <input type="radio" name="bonnet_release_operation" value="Not Applicable"
                        <?= chk('bonnet_release_operation', 'Not Applicable') ?> required> Not Applicable
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Fuel Cap Release Operation <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="fuel_cap_release_operation" value="Working"
                        <?= chk('fuel_cap_release_operation', 'Working') ?> required> Working
                </label>
                <label class="radio-label">
                    <input type="radio" name="fuel_cap_release_operation" value="Not Working"
                        <?= chk('fuel_cap_release_operation', 'Not Working') ?> required> Not Working
                </label>
                <label class="radio-label">
                    <input type="radio" name="fuel_cap_release_operation" value="Not Applicable"
                        <?= chk('fuel_cap_release_operation', 'Not Applicable') ?> required> Not Applicable
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Check Onboard Computer AdBlue Level – Diesel Cars <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="adblue_level" value="Working" <?= chk('adblue_level', 'Working') ?> required>
                    Working
                </label>
                <label class="radio-label">
                    <input type="radio" name="adblue_level" value="Not Working" <?= chk('adblue_level', 'Not Working') ?>
                        required>
                    Not Working
                </label>
                <label class="radio-label">
                    <input type="radio" name="adblue_level" value="Not Applicable" <?= chk('adblue_level', 'Not Applicable') ?> required> Not Applicable
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Window Safety Lock <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="window_safety_lock" value="Working" <?= chk('window_safety_lock', 'Working') ?>
                        required> Working
                </label>
                <label class="radio-label">
                    <input type="radio" name="window_safety_lock" value="Not Working" <?= chk('window_safety_lock', 'Not Working') ?> required> Not Working
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Driver ORVM Controls <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="driver_orvm_controls" value="Ok" <?= chk('driver_orvm_controls', 'Ok') ?>
                        required> Ok
                </label>
                <label class="radio-label">
                    <input type="radio" name="driver_orvm_controls" value="Not Ok" <?= chk('driver_orvm_controls', 'Not Ok') ?> required> Not Ok
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Passenger ORVM Controls <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="passenger_orvm_controls" value="Ok" <?= chk('passenger_orvm_controls', 'Ok') ?>
                        required> Ok
                </label>
                <label class="radio-label">
                    <input type="radio" name="passenger_orvm_controls" value="Not Ok" <?= chk('passenger_orvm_controls', 'Not Ok') ?> required> Not Ok
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Glove Box <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="glove_box" value="Ok" <?= chk('glove_box', 'Ok') ?> required> Ok
                </label>
                <label class="radio-label">
                    <input type="radio" name="glove_box" value="Not Ok" <?= chk('glove_box', 'Not Ok') ?> required> Not Ok
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Wiper <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="wiper" value="Ok" <?= chk('wiper', 'Ok') ?> required> Ok
                </label>
                <label class="radio-label">
                    <input type="radio" name="wiper" value="Not Ok" <?= chk('wiper', 'Not Ok') ?> required> Not Ok
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Rear View Mirror <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="rear_view_mirror" value="Ok" <?= chk('rear_view_mirror', 'Ok') ?> required> Ok
                </label>
                <label class="radio-label">
                    <input type="radio" name="rear_view_mirror" value="Not Ok" <?= chk('rear_view_mirror', 'Not Ok') ?>
                        required> Not
                    Ok
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Dashboard Condition <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="dashboard_condition" value="Ok" <?= chk('dashboard_condition', 'Ok') ?>
                        required> Ok
                </label>
                <label class="radio-label">
                    <input type="radio" name="dashboard_condition" value="Not Ok" <?= chk('dashboard_condition', 'Not Ok') ?>
                        required> Not Ok
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Car Roof From Inside <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="car_roof_from_inside" value="Ok" <?= chk('car_roof_from_inside', 'Ok') ?>
                        required> Ok
                </label>
                <label class="radio-label">
                    <input type="radio" name="car_roof_from_inside" value="Not Ok" <?= chk('car_roof_from_inside', 'Not Ok') ?> required> Not Ok
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Car Roof From Inside Image <span class="required">*</span></label>
            <div class="file-upload">
                <input type="file" name="car_roof_inside_image" id="carRoofInsideImage"
                    accept="image/jpeg,image/jpg,image/png" required>
                <label for="carRoofInsideImage" class="file-label">
                    <span class="camera-icon">📷</span>
                    <span class="file-text">Choose Image</span>
                </label>
                <div class="file-preview" id="carRoofInsideImagePreview"></div>
            </div>
        </div>
        <div class="form-group">
            <label>Seat Adjustment Driver Side <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="seat_adjustment_driver" value="Working" <?= chk('seat_adjustment_driver', 'Working') ?> required> Working
                </label>
                <label class="radio-label">
                    <input type="radio" name="seat_adjustment_driver" value="Not Working" <?= chk('seat_adjustment_driver', 'Not Working') ?> required> Not Working
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Seat Adjustment Driver Rear Side <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="seat_adjustment_driver_rear" value="Working"
                        <?= chk('seat_adjustment_driver_rear', 'Working') ?> required> Working
                </label>
                <label class="radio-label">
                    <input type="radio" name="seat_adjustment_driver_rear" value="Not Working"
                        <?= chk('seat_adjustment_driver_rear', 'Not Working') ?> required> Not Working
                </label>
                <label class="radio-label">
                    <input type="radio" name="seat_adjustment_driver_rear" value="Not Applicable"
                        <?= chk('seat_adjustment_driver_rear', 'Not Applicable') ?> required> Not Applicable
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Front Driver Side Seat Condition <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="front_driver_seat_condition" value="Ok" <?= chk('front_driver_seat_condition', 'Ok') ?> required> Ok
                </label>
                <label class="radio-label">
                    <input type="radio" name="front_driver_seat_condition" value="Not Ok"
                        <?= chk('front_driver_seat_condition', 'Not Ok') ?> required> Not Ok
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Front Driver Side Floor <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="front_driver_floor" value="Ok" <?= chk('front_driver_floor', 'Ok') ?> required>
                    Ok
                </label>
                <label class="radio-label">
                    <input type="radio" name="front_driver_floor" value="Not Ok" <?= chk('front_driver_floor', 'Not Ok') ?>
                        required>
                    Not Ok
                </label>
                <label class="radio-label">
                    <input type="radio" name="front_driver_floor" value="Covered - Not Able To See"
                        <?= chk('front_driver_floor', 'Covered - Not Able To See') ?> required> Covered - Not Able To See
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Front Driver Side Seat Belt <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="front_driver_seat_belt" value="Ok" <?= chk('front_driver_seat_belt', 'Ok') ?>
                        required>
                    Ok
                </label>
                <label class="radio-label">
                    <input type="radio" name="front_driver_seat_belt" value="Not Ok" <?= chk('front_driver_seat_belt', 'Not Ok') ?> required> Not Ok
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Front Passenger Side Seat Condition <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="front_passenger_seat_condition" value="Ok"
                        <?= chk('front_passenger_seat_condition', 'Ok') ?> required> Ok
                </label>
                <label class="radio-label">
                    <input type="radio" name="front_passenger_seat_condition" value="Not Ok"
                        <?= chk('front_passenger_seat_condition', 'Not Ok') ?> required> Not Ok
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Front Passenger Side Floor <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="front_passenger_floor" value="Ok" <?= chk('front_passenger_floor', 'Ok') ?>
                        required>
                    Ok
                </label>
                <label class="radio-label">
                    <input type="radio" name="front_passenger_floor" value="Not Ok" <?= chk('front_passenger_floor', 'Not Ok') ?> required> Not Ok
                </label>
                <label class="radio-label">
                    <input type="radio" name="front_passenger_floor" value="Covered - Not Able To See"
                        <?= chk('front_passenger_floor', 'Covered - Not Able To See') ?> required> Covered - Not Able To See
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Front Passenger Side Seat Belt <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="front_passenger_seat_belt" value="Ok" <?= chk('front_passenger_seat_belt', 'Ok') ?> required> Ok
                </label>
                <label class="radio-label">
                    <input type="radio" name="front_passenger_seat_belt" value="Not Ok" <?= chk('front_passenger_seat_belt', 'Not Ok') ?> required> Not Ok
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Seat Adjustment Passenger Side <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="seat_adjustment_passenger" value="Working" <?= chk('seat_adjustment_passenger', 'Working') ?> required> Working
                </label>
                <label class="radio-label">
                    <input type="radio" name="seat_adjustment_passenger" value="Not Working"
                        <?= chk('seat_adjustment_passenger', 'Not Working') ?> required> Not Working
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Window Driver Side <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="window_driver_side" value="Working" <?= chk('window_driver_side', 'Working') ?>
                        required> Working
                </label>
                <label class="radio-label">
                    <input type="radio" name="window_driver_side" value="Not Working" <?= chk('window_driver_side', 'Not Working') ?> required> Not Working
                </label>
                <label class="radio-label">
                    <input type="radio" name="window_driver_side" value="Not Applicable" <?= chk('window_driver_side', 'Not Applicable') ?> required> Not Applicable
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Window Passenger Side <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="window_passenger_side" value="Working" <?= chk('window_passenger_side', 'Working') ?> required> Working
                </label>
                <label class="radio-label">
                    <input type="radio" name="window_passenger_side" value="Not Working" <?= chk('window_passenger_side', 'Not Working') ?> required> Not Working
                </label>
                <label class="radio-label">
                    <input type="radio" name="window_passenger_side" value="Not Applicable" <?= chk('window_passenger_side', 'Not Applicable') ?> required> Not Applicable
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Window Passenger Rear Side <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="window_passenger_rear" value="Working" <?= chk('window_passenger_rear', 'Working') ?> required> Working
                </label>
                <label class="radio-label">
                    <input type="radio" name="window_passenger_rear" value="Not Working" <?= chk('window_passenger_rear', 'Not Working') ?> required> Not Working
                </label>
                <label class="radio-label">
                    <input type="radio" name="window_passenger_rear" value="Not Applicable" <?= chk('window_passenger_rear', 'Not Applicable') ?> required> Not Applicable
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Window Driver Rear Side <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="window_driver_rear" value="Working" <?= chk('window_driver_rear', 'Working') ?>
                        required> Working
                </label>
                <label class="radio-label">
                    <input type="radio" name="window_driver_rear" value="Not Working" <?= chk('window_driver_rear', 'Not Working') ?> required> Not Working
                </label>
                <label class="radio-label">
                    <input type="radio" name="window_driver_rear" value="Not Applicable" <?= chk('window_driver_rear', 'Not Applicable') ?> required> Not Applicable
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Back Driver Side Floor <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="back_driver_floor" value="Ok" <?= chk('back_driver_floor', 'Ok') ?> required>
                    Ok
                </label>
                <label class="radio-label">
                    <input type="radio" name="back_driver_floor" value="Not Ok" <?= chk('back_driver_floor', 'Not Ok') ?>
                        required>
                    Not Ok
                </label>
                <label class="radio-label">
                    <input type="radio" name="back_driver_floor" value="Covered - Not Able To See"
                        <?= chk('back_driver_floor', 'Covered - Not Able To See') ?> required> Covered - Not Able To See
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Back Driver Side Seat Belt <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="back_driver_seat_belt" value="Ok" <?= chk('back_driver_seat_belt', 'Ok') ?>
                        required>
                    Ok
                </label>
                <label class="radio-label">
                    <input type="radio" name="back_driver_seat_belt" value="Not Ok" <?= chk('back_driver_seat_belt', 'Not Ok') ?> required> Not Ok
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Back Driver Side Seat Condition <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="back_driver_seat_condition" value="Ok" <?= chk('back_driver_seat_condition', 'Ok') ?> required> Ok
                </label>
                <label class="radio-label">
                    <input type="radio" name="back_driver_seat_condition" value="Not Ok"
                        <?= chk('back_driver_seat_condition', 'Not Ok') ?> required> Not Ok
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Seat Adjustment Passenger Rear Side <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="seat_adjustment_passenger_rear" value="Working"
                        <?= chk('seat_adjustment_passenger_rear', 'Working') ?> required> Working
                </label>
                <label class="radio-label">
                    <input type="radio" name="seat_adjustment_passenger_rear" value="Not Working"
                        <?= chk('seat_adjustment_passenger_rear', 'Not Working') ?> required> Not Working
                </label>
                <label class="radio-label">
                    <input type="radio" name="seat_adjustment_passenger_rear" value="Not Applicable"
                        <?= chk('seat_adjustment_passenger_rear', 'Not Applicable') ?> required> Not Applicable
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Back Passenger Side Floor <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="back_passenger_floor" value="Ok" <?= chk('back_passenger_floor', 'Ok') ?>
                        required> Ok
                </label>
                <label class="radio-label">
                    <input type="radio" name="back_passenger_floor" value="Not Ok" <?= chk('back_passenger_floor', 'Not Ok') ?> required> Not Ok
                </label>
                <label class="radio-label">
                    <input type="radio" name="back_passenger_floor" value="Covered - Not Able To See"
                        <?= chk('back_passenger_floor', 'Covered - Not Able To See') ?> required> Covered - Not Able To See
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Back Passenger Side Seat Condition <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="back_passenger_seat_condition" value="Ok"
                        <?= chk('back_passenger_seat_condition', 'Ok') ?> required> Ok
                </label>
                <label class="radio-label">
                    <input type="radio" name="back_passenger_seat_condition" value="Not Ok"
                        <?= chk('back_passenger_seat_condition', 'Not Ok') ?> required> Not Ok
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Back Passenger Side Seat Belt <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="back_passenger_seat_belt" value="Ok" <?= chk('back_passenger_seat_belt', 'Ok') ?> required> Ok
                </label>
                <label class="radio-label">
                    <input type="radio" name="back_passenger_seat_belt" value="Not Ok" <?= chk('back_passenger_seat_belt', 'Not Ok') ?> required> Not Ok
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Rear Side Floor – 7 Seater <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="rear_side_floor_7seater" value="Ok" <?= chk('rear_side_floor_7seater', 'Ok') ?>
                        required> Ok
                </label>
                <label class="radio-label">
                    <input type="radio" name="rear_side_floor_7seater" value="Not Ok" <?= chk('rear_side_floor_7seater', 'Not Ok') ?> required> Not Ok
                </label>
                <label class="radio-label">
                    <input type="radio" name="rear_side_floor_7seater" value="Covered - Not Able To See"
                        <?= chk('rear_side_floor_7seater', 'Covered - Not Able To See') ?> required> Covered - Not Able To
                    See
                </label>
                <label class="radio-label">
                    <input type="radio" name="rear_side_floor_7seater" value="Not Applicable"
                        <?= chk('rear_side_floor_7seater', 'Not Applicable') ?> required> Not Applicable
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Rear Seat Condition – 7 Seater <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="rear_seat_condition_7seater" value="Ok" <?= chk('rear_seat_condition_7seater', 'Ok') ?> required> Ok
                </label>
                <label class="radio-label">
                    <input type="radio" name="rear_seat_condition_7seater" value="Not Ok"
                        <?= chk('rear_seat_condition_7seater', 'Not Ok') ?> required> Not Ok
                </label>
                <label class="radio-label">
                    <input type="radio" name="rear_seat_condition_7seater" value="Not Applicable"
                        <?= chk('rear_seat_condition_7seater', 'Not Applicable') ?> required> Not Applicable
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Rear Seat Belt – 7 Seater <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="rear_seat_belt_7seater" value="Ok" <?= chk('rear_seat_belt_7seater', 'Ok') ?>
                        required>
                    Ok
                </label>
                <label class="radio-label">
                    <input type="radio" name="rear_seat_belt_7seater" value="Not Ok" <?= chk('rear_seat_belt_7seater', 'Not Ok') ?> required> Not Ok
                </label>
                <label class="radio-label">
                    <input type="radio" name="rear_seat_belt_7seater" value="Not Applicable"
                        <?= chk('rear_seat_belt_7seater', 'Not Applicable') ?> required> Not Applicable
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Child Safety Lock <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="child_safety_lock" value="Working" <?= chk('child_safety_lock', 'Working') ?>
                        required>
                    Working
                </label>
                <label class="radio-label">
                    <input type="radio" name="child_safety_lock" value="Not Working" <?= chk('child_safety_lock', 'Not Working') ?> required> Not Working
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Check All Buttons</label>
            <small>Mention if anything is not working</small>
            <textarea name="check_all_buttons" rows="3"
                placeholder="Mention if anything is not working"><?= val('check_all_buttons') ?></textarea>
        </div>
    </div>
    <div class="form-navigation" style="margin-top: 20px; text-align: center;">
        <button type="submit" name="action" value="prev_step" class="tab-button" formnovalidate
            style="background: #666; color: white; width: auto; display: inline-block;">Previous</button>
        <button type="submit" name="action" value="save_draft" class="tab-button" formnovalidate
            style="background: #2196F3; color: white; width: auto; display: inline-block;">Save Draft</button>
        <button type="submit" name="action" value="discard_draft" class="tab-button" formnovalidate
            onclick="return confirm('Are you sure?');"
            style="background: #f44336; color: white; width: auto; display: inline-block;">Discard Draft</button>
        <button type="submit" name="action" value="next_step" class="tab-button"
            style="background: #4CAF50; color: white; width: auto; display: inline-block;">Next</button>
    </div>
    </div>
<?php endif; ?>
<?php if ($step == 10): ?>
    <div class="step-content">
        WARNING LIGHTS -->
        <h2>⊙ Step 10: Warning Lights</h2>
        <div class="form-group">
            <label>Check Engine <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="check_engine" value="Present" <?= chk('check_engine', 'Present') ?> required>
                    Present
                </label>
                <label class="radio-label">
                    <input type="radio" name="check_engine" value="Not Present" <?= chk('check_engine', 'Not Present') ?>
                        required> Not Present
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Power Steering Problem <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="power_steering_problem" value="Present" <?= chk('power_steering_problem', 'Present') ?> required> Present
                </label>
                <label class="radio-label">
                    <input type="radio" name="power_steering_problem" value="Not Present" <?= chk('power_steering_problem', 'Not Present') ?> required> Not Present
                </label>
                <label class="radio-label">
                    <input type="radio" name="power_steering_problem" value="NA" <?= chk('power_steering_problem', 'NA') ?>
                        required> NA
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>ABS Sensor Problem <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="abs_sensor_problem" value="Present" <?= chk('abs_sensor_problem', 'Present') ?>
                        required> Present
                </label>
                <label class="radio-label">
                    <input type="radio" name="abs_sensor_problem" value="Not Present" <?= chk('abs_sensor_problem', 'Not Present') ?> required> Not Present
                </label>
                <label class="radio-label">
                    <input type="radio" name="abs_sensor_problem" value="NA" <?= chk('abs_sensor_problem', 'NA') ?> required>
                    NA
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Airbag Sensor Problem <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="airbag_sensor_problem" value="Present" <?= chk('airbag_sensor_problem', 'Present') ?> required> Present
                </label>
                <label class="radio-label">
                    <input type="radio" name="airbag_sensor_problem" value="Not Present" <?= chk('airbag_sensor_problem', 'Not Present') ?> required> Not Present
                </label>
                <label class="radio-label">
                    <input type="radio" name="airbag_sensor_problem" value="NA" <?= chk('airbag_sensor_problem', 'NA') ?>
                        required>
                    NA
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Battery Problem <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="battery_problem" value="Present" <?= chk('battery_problem', 'Present') ?>
                        required>
                    Present
                </label>
                <label class="radio-label">
                    <input type="radio" name="battery_problem" value="Not Present" <?= chk('battery_problem', 'Not Present') ?> required> Not Present
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Low Engine Oil <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="low_engine_oil" value="Present" <?= chk('low_engine_oil', 'Present') ?>
                        required>
                    Present
                </label>
                <label class="radio-label">
                    <input type="radio" name="low_engine_oil" value="Not Present" <?= chk('low_engine_oil', 'Not Present') ?>
                        required> Not Present
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Low Coolant / Overheating <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="low_coolant_overheating" value="Present" <?= chk('low_coolant_overheating', 'Present') ?> required> Present
                </label>
                <label class="radio-label">
                    <input type="radio" name="low_coolant_overheating" value="Not Present" <?= chk('low_coolant_overheating', 'Not Present') ?> required> Not Present
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Brake System Warning <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="brake_system_warning" value="Present" <?= chk('brake_system_warning', 'Present') ?> required> Present
                </label>
                <label class="radio-label">
                    <input type="radio" name="brake_system_warning" value="Not Present" <?= chk('brake_system_warning', 'Not Present') ?> required> Not Present
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Any Other Lights Found? <span class="required">*</span></label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="any_other_lights" value="Present" <?= chk('any_other_lights', 'Present') ?>
                        required>
                    Present
                </label>
                <label class="radio-label">
                    <input type="radio" name="any_other_lights" value="Not Present" <?= chk('any_other_lights', 'Not Present') ?> required> Not Present
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Control Lights Present</label>
            <textarea name="control_lights_present" rows="3"
                placeholder="Not Found"><?= val('control_lights_present') ?></textarea>
        </div>
    </div>
    <div class="form-navigation" style="margin-top: 20px; text-align: center;">
        <button type="submit" name="action" value="prev_step" class="tab-button" formnovalidate
            style="background: #666; color: white; width: auto; display: inline-block;">Previous</button>
        <button type="submit" name="action" value="save_draft" class="tab-button" formnovalidate
            style="background: #2196F3; color: white; width: auto; display: inline-block;">Save Draft</button>
        <button type="submit" name="action" value="discard_draft" class="tab-button" formnovalidate
            onclick="return confirm('Are you sure?');"
            style="background: #f44336; color: white; width: auto; display: inline-block;">Discard Draft</button>
        <button type="submit" name="action" value="next_step" class="tab-button"
            style="background: #4CAF50; color: white; width: auto; display: inline-block;">Next</button>
    </div>
    </div>
<?php endif; ?>
<?php if ($step == 11): ?>
    <div class="step-content">
        AIR CONDITIONING -->

        <h2> Air Conditioning</h2 <div class="form-group">
        <label>Air Conditioning Turning On <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="ac_turning_on" value="Ok" <?= chk('ac_turning_on', 'Ok') ?> required> Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="ac_turning_on" value="Not Ok" <?= chk('ac_turning_on', 'Not Ok') ?> required> Not
                Ok
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>AC Cool Temperature <span class="required">*</span></label>
        <input type="text" name="ac_cool_temperature" value="<?= val('ac_cool_temperature') ?>" required
            placeholder="Enter temperature">
    </div>
    <div class="form-group">
        <label>AC Hot Temperature <span class="required">*</span></label>
        <input type="text" name="ac_hot_temperature" value="<?= val('ac_hot_temperature') ?>" required
            placeholder="Enter temperature">
    </div>
    <div class="form-group">
        <label>Air Conditioning Direction Mode Working <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="ac_direction_mode" value="Ok" <?= chk('ac_direction_mode', 'Ok') ?> required> Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="ac_direction_mode" value="Not Ok" <?= chk('ac_direction_mode', 'Not Ok') ?>
                    required>
                Not Ok
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Defogger Front Vent Working <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="defogger_front" value="Ok" <?= chk('defogger_front', 'Ok') ?> required> Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="defogger_front" value="Not Ok" <?= chk('defogger_front', 'Not Ok') ?> required> Not
                Ok
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Defogger Rear Vent Working <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="defogger_rear" value="Ok" <?= chk('defogger_rear', 'Ok') ?> required> Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="defogger_rear" value="Not Ok" <?= chk('defogger_rear', 'Not Ok') ?> required> Not
                Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="defogger_rear" value="Not Applicable" <?= chk('defogger_rear', 'Not Applicable') ?>
                    required> Not Applicable
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Air Conditioning All Vents <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="ac_all_vents" value="Ok" <?= chk('ac_all_vents', 'Ok') ?> required> Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="ac_all_vents" value="Not Ok" <?= chk('ac_all_vents', 'Not Ok') ?> required> Not Ok
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>AC Abnormal Vibration <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="ac_vibration" value="Present" <?= chk('ac_vibration', 'Present') ?> required>
                Present
            </label>
            <label class="radio-label">
                <input type="radio" name="ac_vibration" value="Not Present" <?= chk('ac_vibration', 'Not Present') ?>
                    required>
                Not Present
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>AC Cool Mode Temperature Image <span class="required">*</span></label>
        <div class="file-upload">
            <input type="file" name="ac_cool_image" id="Accoolimage" accept="image/jpeg,image/jpg,image/png" required>
            <label for="Accoolimage" class="file-label">
                <span class="camera-icon"></span>
                <span class="file-text">Choose Image</span>
            </label>
            <div class="file-preview" id="AccoolimagePreview"></div>
        </div>
    </div>
    <div class="form-group">
        <label>AC Hot Mode Temperature Image <span class="required">*</span></label>
        <div class="file-upload">
            <input type="file" name="ac_hot_image" id="Achotimage" accept="image/jpeg,image/jpg,image/png" required>
            <label for="Achotimage" class="file-label">
                <span class="camera-icon"></span>
                <span class="file-text">Choose Image</span>
            </label>
            <div class="file-preview" id="AchotimagePreview"></div>
        </div>
    </div>
    </div <div class="form-navigation" style="margin-top: 20px; text-align: center;">
    <button type="submit" name="action" value="prev_step" class="tab-button" formnovalidate
        style="background: #666; color: white; width: auto; display: inline-block;">Previous</button>
    <button type="submit" name="action" value="save_draft" class="tab-button" formnovalidate
        style="background: #2196F3; color: white; width: auto; display: inline-block;">Save Draft</button>
    <button type="submit" name="action" value="discard_draft" class="tab-button" formnovalidate
        onclick="return confirm('Are you sure?');"
        style="background: #f44336; color: white; width: auto; display: inline-block;">Discard Draft</button>
    <button type="submit" name="action" value="next_step" class="tab-button"
        style="background: #4CAF50; color: white; width: auto; display: inline-block;">Next</button>
    </div>
    </div>
<?php endif; ?>
<?php if ($step == 12): ?>
    <div class="step-content">
        TYRES -->
        <h2> Tyres</h2 <div class="form-group">
        <label>Tyre Size <span class="required">*</span></label>
        <input type="text" name="tyre_size" value="<?= val('tyre_size') ?>" required>
    </div>
    <div class="form-group">
        <label>Tyre Type <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="tyre_type" value="With Tube" <?= chk('tyre_type', 'With Tube') ?> required> With
                Tube
            </label>
            <label class="radio-label">
                <input type="radio" name="tyre_type" value="Tubeless" <?= chk('tyre_type', 'Tubeless') ?> required> Tubeless
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Rim Type <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="rim_type" value="Normal" <?= chk('rim_type', 'Normal') ?> required> Normal
            </label>
            <label class="radio-label">
                <input type="radio" name="rim_type" value="Alloy" <?= chk('rim_type', 'Alloy') ?> required> Alloy
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Driver Front Tyre Depth Check <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="driver_front_tyre_depth" value="Good" <?= chk('driver_front_tyre_depth', 'Good') ?>
                    required> Good
            </label>
            <label class="radio-label">
                <input type="radio" name="driver_front_tyre_depth" value="Average" <?= chk('driver_front_tyre_depth', 'Average') ?> required> Average
            </label>
            <label class="radio-label">
                <input type="radio" name="driver_front_tyre_depth" value="Bad" <?= chk('driver_front_tyre_depth', 'Bad') ?>
                    required> Bad
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Driver Front Tyre Tread Depth <span class="required">*</span></label>
        <div class="file-upload">
            <input type="file" name="driver_front_tyre_image" id="Driverfronttyreimage"
                accept="image/jpeg,image/jpg,image/png" required>
            <label for="Driverfronttyreimage" class="file-label">
                <span class="camera-icon"></span>
                <span class="file-text">Choose Image</span>
            </label>
            <div class="file-preview" id="DriverfronttyreimagePreview"></div>
        </div>
    </div>
    <div class="form-group">
        <label>Driver Front Tyre Manufacturing Date <span class="required">*</span></label>
        <input type="text" name="driver_front_tyre_date" value="<?= val('driver_front_tyre_date') ?>" required
            placeholder="MM/YYYY">
    </div>
    <div class="form-group">
        <label>Driver Front Tyre Shape <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="driver_front_tyre_shape" value="Ok" <?= chk('driver_front_tyre_shape', 'Ok') ?>
                    required> Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="driver_front_tyre_shape" value="Damaged" <?= chk('driver_front_tyre_shape', 'Damaged') ?> required> Damaged
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Driver Back Tyre Depth Check <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="driver_back_tyre_depth" value="Good" <?= chk('driver_back_tyre_depth', 'Good') ?>
                    required> Good
            </label>
            <label class="radio-label">
                <input type="radio" name="driver_back_tyre_depth" value="Average" <?= chk('driver_back_tyre_depth', 'Average') ?> required> Average
            </label>
            <label class="radio-label">
                <input type="radio" name="driver_back_tyre_depth" value="Bad" <?= chk('driver_back_tyre_depth', 'Bad') ?>
                    required> Bad
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Driver Back Tyre Tread Depth <span class="required">*</span></label>
        <div class="file-upload">
            <input type="file" name="driver_back_tyre_image" id="Driverbacktyreimage"
                accept="image/jpeg,image/jpg,image/png" required>
            <label for="Driverbacktyreimage" class="file-label">
                <span class="camera-icon"></span>
                <span class="file-text">Choose Image</span>
            </label>
            <div class="file-preview" id="DriverbacktyreimagePreview"></div>
        </div>
    </div>
    <div class="form-group">
        <label>Driver Back Tyre Manufacturing Date <span class="required">*</span></label>
        <input type="text" name="driver_back_tyre_date" value="<?= val('driver_back_tyre_date') ?>" required
            placeholder="MM/YYYY">
    </div>
    <div class="form-group">
        <label>Driver Back Tyre Shape <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="driver_back_tyre_shape" value="Ok" <?= chk('driver_back_tyre_shape', 'Ok') ?>
                    required>
                Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="driver_back_tyre_shape" value="Damaged" <?= chk('driver_back_tyre_shape', 'Damaged') ?> required> Damaged
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Passenger Back Tyre Depth Check <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="passenger_back_tyre_depth" value="Good" <?= chk('passenger_back_tyre_depth', 'Good') ?> required> Good
            </label>
            <label class="radio-label">
                <input type="radio" name="passenger_back_tyre_depth" value="Average" <?= chk('passenger_back_tyre_depth', 'Average') ?> required> Average
            </label>
            <label class="radio-label">
                <input type="radio" name="passenger_back_tyre_depth" value="Bad" <?= chk('passenger_back_tyre_depth', 'Bad') ?> required> Bad
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Passenger Back Tyre Tread Depth <span class="required">*</span></label>
        <div class="file-upload">
            <input type="file" name="passenger_back_tyre_image" id="Passengerbacktyreimage"
                accept="image/jpeg,image/jpg,image/png" required>
            <label for="Passengerbacktyreimage" class="file-label">
                <span class="camera-icon"></span>
                <span class="file-text">Choose Image</span>
            </label>
            <div class="file-preview" id="PassengerbacktyreimagePreview"></div>
        </div>
    </div>
    <div class="form-group">
        <label>Passenger Back Tyre Manufacturing Date <span class="required">*</span></label>
        <input type="text" name="passenger_back_tyre_date" value="<?= val('passenger_back_tyre_date') ?>" required
            placeholder="MM/YYYY">
    </div>
    <div class="form-group">
        <label>Passenger Back Tyre Shape <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="passenger_back_tyre_shape" value="Ok" <?= chk('passenger_back_tyre_shape', 'Ok') ?>
                    required> Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="passenger_back_tyre_shape" value="Damaged" <?= chk('passenger_back_tyre_shape', 'Damaged') ?> required> Damaged
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Passenger Front Tyre Depth Check <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="passenger_front_tyre_depth" value="Good" <?= chk('passenger_front_tyre_depth', 'Good') ?> required> Good
            </label>
            <label class="radio-label">
                <input type="radio" name="passenger_front_tyre_depth" value="Average" <?= chk('passenger_front_tyre_depth', 'Average') ?> required> Average
            </label>
            <label class="radio-label">
                <input type="radio" name="passenger_front_tyre_depth" value="Bad" <?= chk('passenger_front_tyre_depth', 'Bad') ?> required> Bad
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Passenger Front Tyre Tread Depth <span class="required">*</span></label>
        <div class="file-upload">
            <input type="file" name="passenger_front_tyre_image" id="Passengerfronttyreimage"
                accept="image/jpeg,image/jpg,image/png" required>
            <label for="Passengerfronttyreimage" class="file-label">
                <span class="camera-icon"></span>
                <span class="file-text">Choose Image</span>
            </label>
            <div class="file-preview" id="PassengerfronttyreimagePreview"></div>
        </div>
    </div>
    <div class="form-group">
        <label>Passenger Front Tyre Manufacturing Date <span class="required">*</span></label>
        <input type="text" name="passenger_front_tyre_date" value="<?= val('passenger_front_tyre_date') ?>" required
            placeholder="MM/YYYY">
    </div>
    <div class="form-group">
        <label>Passenger Front Tyre Shape <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="passenger_front_tyre_shape" value="Ok" <?= chk('passenger_front_tyre_shape', 'Ok') ?> required> Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="passenger_front_tyre_shape" value="Damaged" <?= chk('passenger_front_tyre_shape', 'Damaged') ?> required> Damaged
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Stepney Tyre Depth Check <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="stepney_tyre_depth" value="Good" <?= chk('stepney_tyre_depth', 'Good') ?> required>
                Good
            </label>
            <label class="radio-label">
                <input type="radio" name="stepney_tyre_depth" value="Average" <?= chk('stepney_tyre_depth', 'Average') ?>
                    required> Average
            </label>
            <label class="radio-label">
                <input type="radio" name="stepney_tyre_depth" value="Bad" <?= chk('stepney_tyre_depth', 'Bad') ?> required>
                Bad
            </label>
            <label class="radio-label">
                <input type="radio" name="stepney_tyre_depth" value="Stepney Not Available" <?= chk('stepney_tyre_depth', 'Stepney Not Available') ?> required> Stepney Not Available
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Stepney Tyre Tread Depth <span class="required">*</span></label>
        <div class="file-upload">
            <input type="file" name="stepney_tyre_image" id="Stepneytyreimage" accept="image/jpeg,image/jpg,image/png"
                required>
            <label for="Stepneytyreimage" class="file-label">
                <span class="camera-icon"></span>
                <span class="file-text">Choose Image</span>
            </label>
            <div class="file-preview" id="StepneytyreimagePreview"></div>
        </div>
    </div>
    <div class="form-group">
        <label>Stepney Tyre Manufacturing Date <span class="required">*</span></label>
        <input type="text" name="stepney_tyre_date" value="<?= val('stepney_tyre_date') ?>" required placeholder="MM/YYYY">
    </div>
    <div class="form-group">
        <label>Stepney Tyre Shape <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="stepney_tyre_shape" value="Ok" <?= chk('stepney_tyre_shape', 'Ok') ?> required> Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="stepney_tyre_shape" value="Damaged" <?= chk('stepney_tyre_shape', 'Damaged') ?>
                    required> Damaged
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Signs of Camber Issue <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="camber_issue" value="Present" <?= chk('camber_issue', 'Present') ?> required>
                Present
            </label>
            <label class="radio-label">
                <input type="radio" name="camber_issue" value="Not Present" <?= chk('camber_issue', 'Not Present') ?>
                    required>
                Not Present
            </label>
        </div>
    </div>
    </div <div class="form-navigation" style="margin-top: 20px; text-align: center;">
    <button type="submit" name="action" value="prev_step" class="tab-button" formnovalidate
        style="background: #666; color: white; width: auto; display: inline-block;">Previous</button>
    <button type="submit" name="action" value="save_draft" class="tab-button" formnovalidate
        style="background: #2196F3; color: white; width: auto; display: inline-block;">Save Draft</button>
    <button type="submit" name="action" value="discard_draft" class="tab-button" formnovalidate
        onclick="return confirm('Are you sure?');"
        style="background: #f44336; color: white; width: auto; display: inline-block;">Discard Draft</button>
    <button type="submit" name="action" value="next_step" class="tab-button"
        style="background: #4CAF50; color: white; width: auto; display: inline-block;">Next</button>
    </div>
    </div>
<?php endif; ?>
<?php if ($step == 13): ?>
    <div class="step-content">
        TRANSMISSION & CLUTCH PEDAL -->
        <h2> Transmission & Clutch Pedal</h2>
        <small>During Test Drive</small <div class="form-group">
        <label>Check Gear Box / Transmission Shifting <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="gearbox_shifting" value="Ok" <?= chk('gearbox_shifting', 'Ok') ?> required> Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="gearbox_shifting" value="Not Ok" <?= chk('gearbox_shifting', 'Not Ok') ?> required>
                Not Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="gearbox_shifting" value="Not Smooth" <?= chk('gearbox_shifting', 'Not Smooth') ?>
                    required> Not Smooth
            </label>
            <label class="radio-label">
                <input type="radio" name="gearbox_shifting" value="Not Able to Check" <?= chk('gearbox_shifting', 'Not Able to Check') ?> required> Not Able to Check
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Check 4x4 Shifting <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="check_4x4" value="Ok" <?= chk('check_4x4', 'Ok') ?> required> Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="check_4x4" value="Not Ok" <?= chk('check_4x4', 'Not Ok') ?> required> Not Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="check_4x4" value="Not Applicable" <?= chk('check_4x4', 'Not Applicable') ?>
                    required>
                Not Applicable
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Clutch Pedal <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="clutch_pedal" value="Ok" <?= chk('clutch_pedal', 'Ok') ?> required> Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="clutch_pedal" value="Not Ok" <?= chk('clutch_pedal', 'Not Ok') ?> required> Not Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="clutch_pedal" value="Not Applicable" <?= chk('clutch_pedal', 'Not Applicable') ?>
                    required> Not Applicable
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Clutch Engagement - RPM Downgrade <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="clutch_rpm_downgrade" value="Ok" <?= chk('clutch_rpm_downgrade', 'Ok') ?> required>
                Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="clutch_rpm_downgrade" value="Not Ok" <?= chk('clutch_rpm_downgrade', 'Not Ok') ?>
                    required> Not Ok
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Clutch Engagement - RPM Upgrade <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="clutch_rpm_upgrade" value="Ok" <?= chk('clutch_rpm_upgrade', 'Ok') ?> required> Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="clutch_rpm_upgrade" value="Not Ok" <?= chk('clutch_rpm_upgrade', 'Not Ok') ?>
                    required>
                Not Ok
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Clutch Engagement - RPM With Acceleration <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="clutch_rpm_acceleration" value="Ok" <?= chk('clutch_rpm_acceleration', 'Ok') ?>
                    required> Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="clutch_rpm_acceleration" value="Not Ok" <?= chk('clutch_rpm_acceleration', 'Not Ok') ?> required> Not Ok
            </label>
        </div>
    </div>
    </div <div class="form-navigation" style="margin-top: 20px; text-align: center;">
    <button type="submit" name="action" value="prev_step" class="tab-button" formnovalidate
        style="background: #666; color: white; width: auto; display: inline-block;">Previous</button>
    <button type="submit" name="action" value="save_draft" class="tab-button" formnovalidate
        style="background: #2196F3; color: white; width: auto; display: inline-block;">Save Draft</button>
    <button type="submit" name="action" value="discard_draft" class="tab-button" formnovalidate
        onclick="return confirm('Are you sure?');"
        style="background: #f44336; color: white; width: auto; display: inline-block;">Discard Draft</button>
    <button type="submit" name="action" value="next_step" class="tab-button"
        style="background: #4CAF50; color: white; width: auto; display: inline-block;">Next</button>
    </div>
    </div>
<?php endif; ?>
<?php if ($step == 14): ?>
    <div class="step-content">
        AXLE -->
        <h2> Axle</h2>
        <small>During Test Drive</small <div class="form-group">
        <label>Left Axle <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="left_axle" value="Ok" <?= chk('left_axle', 'Ok') ?> required> Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="left_axle" value="Not Ok" <?= chk('left_axle', 'Not Ok') ?> required> Not Ok
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Right Axle <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="right_axle" value="Ok" <?= chk('right_axle', 'Ok') ?> required> Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="right_axle" value="Not Ok" <?= chk('right_axle', 'Not Ok') ?> required> Not Ok
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Abnormal Noise <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="abnormal_noise" value="Present" <?= chk('abnormal_noise', 'Present') ?> required>
                Present
            </label>
            <label class="radio-label">
                <input type="radio" name="abnormal_noise" value="Not Present" <?= chk('abnormal_noise', 'Not Present') ?>
                    required> Not Present
            </label>
        </div>
    </div>
    </div <div class="form-navigation" style="margin-top: 20px; text-align: center;">
    <button type="submit" name="action" value="prev_step" class="tab-button" formnovalidate
        style="background: #666; color: white; width: auto; display: inline-block;">Previous</button>
    <button type="submit" name="action" value="save_draft" class="tab-button" formnovalidate
        style="background: #2196F3; color: white; width: auto; display: inline-block;">Save Draft</button>
    <button type="submit" name="action" value="discard_draft" class="tab-button" formnovalidate
        onclick="return confirm('Are you sure?');"
        style="background: #f44336; color: white; width: auto; display: inline-block;">Discard Draft</button>
    <button type="submit" name="action" value="next_step" class="tab-button"
        style="background: #4CAF50; color: white; width: auto; display: inline-block;">Next</button>
    </div>
    </div>
<?php endif; ?>
<?php if ($step == 15): ?>
    <div class="step-content">
        ENGINE (AFTER TEST DRIVE) -->
        <h2> Engine (After Test Drive)</h2 <div class="form-group">
        <label>Check for Oil Leaks Near Engine <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="oil_leaks_engine" value="Present" <?= chk('oil_leaks_engine', 'Present') ?>
                    required> Present
            </label>
            <label class="radio-label">
                <input type="radio" name="oil_leaks_engine" value="Not Present" <?= chk('oil_leaks_engine', 'Not Present') ?>
                    required> Not Present
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Oil Leak Near Engine Image <span class="required">*</span></label>
        <div class="file-upload">
            <input type="file" name="oil_leak_image" id="Oilleakimage" accept="image/jpeg,image/jpg,image/png" required>
            <label for="Oilleakimage" class="file-label">
                <span class="camera-icon"></span>
                <span class="file-text">Choose Image</span>
            </label>
            <div class="file-preview" id="OilleakimagePreview"></div>
        </div>
    </div>
    <div class="form-group">
        <label>Radiator Fan <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="radiator_fan" value="Working" <?= chk('radiator_fan', 'Working') ?> required>
                Working
            </label>
            <label class="radio-label">
                <input type="radio" name="radiator_fan" value="Not Working" <?= chk('radiator_fan', 'Not Working') ?>
                    required>
                Not Working
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Radiator Condition <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="radiator_condition" value="Ok" <?= chk('radiator_condition', 'Ok') ?> required> Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="radiator_condition" value="Not Ok" <?= chk('radiator_condition', 'Not Ok') ?>
                    required>
                Not Ok
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Smoke from Dipstick Point <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="smoke_dipstick" value="Present" <?= chk('smoke_dipstick', 'Present') ?> required>
                Present
            </label>
            <label class="radio-label">
                <input type="radio" name="smoke_dipstick" value="Not Present" <?= chk('smoke_dipstick', 'Not Present') ?>
                    required> Not Present
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Transmission Oil Leakage <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="transmission_oil_leakage" value="Present" <?= chk('transmission_oil_leakage', 'Present') ?> required> Present
            </label>
            <label class="radio-label">
                <input type="radio" name="transmission_oil_leakage" value="Not Present" <?= chk('transmission_oil_leakage', 'Not Present') ?> required> Not Present
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Engine Noise <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="engine_noise" value="Present" <?= chk('engine_noise', 'Present') ?> required>
                Present
            </label>
            <label class="radio-label">
                <input type="radio" name="engine_noise" value="Not Present" <?= chk('engine_noise', 'Not Present') ?>
                    required>
                Not Present
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Engine Vibration <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="engine_vibration" value="Present" <?= chk('engine_vibration', 'Present') ?>
                    required>
                Present
            </label>
            <label class="radio-label">
                <input type="radio" name="engine_vibration" value="Not Present" <?= chk('engine_vibration', 'Not Present') ?>
                    required> Not Present
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Hoses <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="hoses" value="Ok" <?= chk('hoses', 'Ok') ?> required> Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="hoses" value="Not Ok" <?= chk('hoses', 'Not Ok') ?> required> Not Ok
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Exhaust Sound <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="exhaust_sound" value="Present" <?= chk('exhaust_sound', 'Present') ?> required>
                Present
            </label>
            <label class="radio-label">
                <input type="radio" name="exhaust_sound" value="Not Present" <?= chk('exhaust_sound', 'Not Present') ?>
                    required>
                Not Present
            </label>
        </div>
    </div>
    </div <div class="form-navigation" style="margin-top: 20px; text-align: center;">
    <button type="submit" name="action" value="prev_step" class="tab-button" formnovalidate
        style="background: #666; color: white; width: auto; display: inline-block;">Previous</button>
    <button type="submit" name="action" value="save_draft" class="tab-button" formnovalidate
        style="background: #2196F3; color: white; width: auto; display: inline-block;">Save Draft</button>
    <button type="submit" name="action" value="discard_draft" class="tab-button" formnovalidate
        onclick="return confirm('Are you sure?');"
        style="background: #f44336; color: white; width: auto; display: inline-block;">Discard Draft</button>
    <button type="submit" name="action" value="next_step" class="tab-button"
        style="background: #4CAF50; color: white; width: auto; display: inline-block;">Next</button>
    </div>
    </div>
<?php endif; ?>
<?php if ($step == 16): ?>
    <div class="step-content">
        BRAKES -->
        <h2>⊙ Brakes</h2>
        <small>After Test Drive</small <div class="form-group">
        <label>Brake Pads Front Driver Side <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="brake_pads_front_driver" value="Ok" <?= chk('brake_pads_front_driver', 'Ok') ?>
                    required> Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="brake_pads_front_driver" value="Not Ok" <?= chk('brake_pads_front_driver', 'Not Ok') ?> required> Not Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="brake_pads_front_driver" value="Not Applicable" <?= chk('brake_pads_front_driver', 'Not Applicable') ?> required> Not Applicable
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Brake Discs Front Driver Side <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="brake_discs_front_driver" value="Ok" <?= chk('brake_discs_front_driver', 'Ok') ?>
                    required> Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="brake_discs_front_driver" value="Not Ok" <?= chk('brake_discs_front_driver', 'Not Ok') ?> required> Not Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="brake_discs_front_driver" value="Not Applicable"
                    <?= chk('brake_discs_front_driver', 'Not Applicable') ?> required> Not Applicable
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Brake Calipers Front Driver Side <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="brake_calipers_front_driver" value="Ok" <?= chk('brake_calipers_front_driver', 'Ok') ?> required> Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="brake_calipers_front_driver" value="Not Ok" <?= chk('brake_calipers_front_driver', 'Not Ok') ?> required> Not Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="brake_calipers_front_driver" value="Not Able To Check"
                    <?= chk('brake_calipers_front_driver', 'Not Able To Check') ?> required> Not Able To Check
            </label>
            <label class="radio-label">
                <input type="radio" name="brake_calipers_front_driver" value="Not Applicable"
                    <?= chk('brake_calipers_front_driver', 'Not Applicable') ?> required> Not Applicable
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Brake Pads Front Passenger Side <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="brake_pads_front_passenger" value="Ok" <?= chk('brake_pads_front_passenger', 'Ok') ?> required> Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="brake_pads_front_passenger" value="Not Ok" <?= chk('brake_pads_front_passenger', 'Not Ok') ?> required> Not Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="brake_pads_front_passenger" value="Not Applicable"
                    <?= chk('brake_pads_front_passenger', 'Not Applicable') ?> required> Not Applicable
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Brake Discs Front Passenger Side <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="brake_discs_front_passenger" value="Ok" <?= chk('brake_discs_front_passenger', 'Ok') ?> required> Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="brake_discs_front_passenger" value="Not Ok" <?= chk('brake_discs_front_passenger', 'Not Ok') ?> required> Not Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="brake_discs_front_passenger" value="Not Applicable"
                    <?= chk('brake_discs_front_passenger', 'Not Applicable') ?> required> Not Applicable
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Brake Calipers Front Passenger Side <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="brake_calipers_front_passenger" value="Ok"
                    <?= chk('brake_calipers_front_passenger', 'Ok') ?> required> Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="brake_calipers_front_passenger" value="Not Ok"
                    <?= chk('brake_calipers_front_passenger', 'Not Ok') ?> required> Not Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="brake_calipers_front_passenger" value="Not Able To Check"
                    <?= chk('brake_calipers_front_passenger', 'Not Able To Check') ?> required> Not Able To Check
            </label>
            <label class="radio-label">
                <input type="radio" name="brake_calipers_front_passenger" value="Not Applicable"
                    <?= chk('brake_calipers_front_passenger', 'Not Applicable') ?> required> Not Applicable
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Brake Pads Back Passenger Side <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="brake_pads_back_passenger" value="Ok" <?= chk('brake_pads_back_passenger', 'Ok') ?>
                    required> Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="brake_pads_back_passenger" value="Not Ok" <?= chk('brake_pads_back_passenger', 'Not Ok') ?> required> Not Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="brake_pads_back_passenger" value="Not Applicable"
                    <?= chk('brake_pads_back_passenger', 'Not Applicable') ?> required> Not Applicable
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Brake Discs Back Passenger Side <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="brake_discs_back_passenger" value="Ok" <?= chk('brake_discs_back_passenger', 'Ok') ?> required> Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="brake_discs_back_passenger" value="Not Ok" <?= chk('brake_discs_back_passenger', 'Not Ok') ?> required> Not Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="brake_discs_back_passenger" value="Not Applicable"
                    <?= chk('brake_discs_back_passenger', 'Not Applicable') ?> required> Not Applicable
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Brake Calipers Back Passenger Side <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="brake_calipers_back_passenger" value="Ok" <?= chk('brake_calipers_back_passenger', 'Ok') ?> required> Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="brake_calipers_back_passenger" value="Not Ok"
                    <?= chk('brake_calipers_back_passenger', 'Not Ok') ?> required> Not Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="brake_calipers_back_passenger" value="Not Able To Check"
                    <?= chk('brake_calipers_back_passenger', 'Not Able To Check') ?> required> Not Able To Check
            </label>
            <label class="radio-label">
                <input type="radio" name="brake_calipers_back_passenger" value="Not Applicable"
                    <?= chk('brake_calipers_back_passenger', 'Not Applicable') ?> required> Not Applicable
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Brake Pads Back Driver Side <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="brake_pads_back_driver" value="Ok" <?= chk('brake_pads_back_driver', 'Ok') ?>
                    required>
                Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="brake_pads_back_driver" value="Not Ok" <?= chk('brake_pads_back_driver', 'Not Ok') ?> required> Not Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="brake_pads_back_driver" value="Not Applicable" <?= chk('brake_pads_back_driver', 'Not Applicable') ?> required> Not Applicable
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Brake Discs Back Driver Side <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="brake_discs_back_driver" value="Ok" <?= chk('brake_discs_back_driver', 'Ok') ?>
                    required> Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="brake_discs_back_driver" value="Not Ok" <?= chk('brake_discs_back_driver', 'Not Ok') ?> required> Not Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="brake_discs_back_driver" value="Not Applicable" <?= chk('brake_discs_back_driver', 'Not Applicable') ?> required> Not Applicable
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Brake Calipers Back Driver Side <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="brake_calipers_back_driver" value="Ok" <?= chk('brake_calipers_back_driver', 'Ok') ?> required> Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="brake_calipers_back_driver" value="Not Ok" <?= chk('brake_calipers_back_driver', 'Not Ok') ?> required> Not Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="brake_calipers_back_driver" value="Not Able To Check"
                    <?= chk('brake_calipers_back_driver', 'Not Able To Check') ?> required> Not Able To Check
            </label>
            <label class="radio-label">
                <input type="radio" name="brake_calipers_back_driver" value="Not Applicable"
                    <?= chk('brake_calipers_back_driver', 'Not Applicable') ?> required> Not Applicable
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Brake Fluid Reservoir <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="brake_fluid_reservoir" value="Ok" <?= chk('brake_fluid_reservoir', 'Ok') ?>
                    required>
                Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="brake_fluid_reservoir" value="Not Ok" <?= chk('brake_fluid_reservoir', 'Not Ok') ?>
                    required> Not Ok
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Brake Fluid Cap <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="brake_fluid_cap" value="Ok" <?= chk('brake_fluid_cap', 'Ok') ?> required> Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="brake_fluid_cap" value="Not Ok" <?= chk('brake_fluid_cap', 'Not Ok') ?> required>
                Not
                Ok
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Parking Hand Brake <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="parking_hand_brake" value="Ok" <?= chk('parking_hand_brake', 'Ok') ?> required> Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="parking_hand_brake" value="Not Ok" <?= chk('parking_hand_brake', 'Not Ok') ?>
                    required>
                Not Ok
            </label>
        </div>
    </div>
    </div <div class="form-navigation" style="margin-top: 20px; text-align: center;">
    <button type="submit" name="action" value="prev_step" class="tab-button" formnovalidate
        style="background: #666; color: white; width: auto; display: inline-block;">Previous</button>
    <button type="submit" name="action" value="save_draft" class="tab-button" formnovalidate
        style="background: #2196F3; color: white; width: auto; display: inline-block;">Save Draft</button>
    <button type="submit" name="action" value="discard_draft" class="tab-button" formnovalidate
        onclick="return confirm('Are you sure?');"
        style="background: #f44336; color: white; width: auto; display: inline-block;">Discard Draft</button>
    <button type="submit" name="action" value="next_step" class="tab-button"
        style="background: #4CAF50; color: white; width: auto; display: inline-block;">Next</button>
    </div>
    </div>
<?php endif; ?>
<?php if ($step == 17): ?>
    <div class="step-content">
        SUSPENSION -->
        <h2> Suspension</h2 <div class="form-group">
        <label>Car Height <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="car_height" value="Ok" <?= chk('car_height', 'Ok') ?> required> Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="car_height" value="Not Ok" <?= chk('car_height', 'Not Ok') ?> required> Not Ok
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Shocker Bounce Test <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="shocker_bounce_test" value="Ok" <?= chk('shocker_bounce_test', 'Ok') ?> required>
                Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="shocker_bounce_test" value="Not Ok" <?= chk('shocker_bounce_test', 'Not Ok') ?>
                   required> Not Ok
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Driver Side Suspension Assembly <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="driver_suspension_assembly" value="Ok" <?= chk('driver_suspension_assembly', 'Ok') ?> required> Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="driver_suspension_assembly" value="Not Ok" <?= chk('driver_suspension_assembly', 'Not Ok') ?> required> Not Ok
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Driver Side Shocker Leakage <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="driver_shocker_leakage" value="Present" <?= chk('driver_shocker_leakage', 'Present') ?> required> Present
            </label>
            <label class="radio-label">
                <input type="radio" name="driver_shocker_leakage" value="Not Present" <?= chk('driver_shocker_leakage', 'Not Present') ?> required> Not Present
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Passenger Side Suspension Assembly <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="passenger_suspension_assembly" value="Ok" <?= chk('passenger_suspension_assembly', 'Ok') ?> required> Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="passenger_suspension_assembly" value="Not Ok"
                    <?= chk('passenger_suspension_assembly', 'Not Ok') ?> required> Not Ok
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Passenger Side Shocker Leakage <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="passenger_shocker_leakage" value="Present" <?= chk('passenger_shocker_leakage', 'Present') ?> required> Present
            </label>
            <label class="radio-label">
                <input type="radio" name="passenger_shocker_leakage" value="Not Present" <?= chk('passenger_shocker_leakage', 'Not Present') ?> required> Not Present
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Driver Side Front Shocker Photo <span class="required">*</span></label>
        <div class="file-upload">
            <input type="file" name="driver_front_shocker_photo" id="Driverfrontshockerphoto"
                accept="image/jpeg,image/jpg,image/png" required>
            <label for="Driverfrontshockerphoto" class="file-label">
                <span class="camera-icon"></span>
                <span class="file-text">Choose Image</span>
            </label>
            <div class="file-preview" id="DriverfrontshockerphotoPreview"></div>
        </div>
    </div>
    <div class="form-group">
        <label>Passenger Side Front Shocker Photo <span class="required">*</span></label>
        <div class="file-upload">
            <input type="file" name="passenger_front_shocker_photo" id="Passengerfrontshockerphoto"
                accept="image/jpeg,image/jpg,image/png" required>
            <label for="Passengerfrontshockerphoto" class="file-label">
                <span class="camera-icon"></span>
                <span class="file-text">Choose Image</span>
            </label>
            <div class="file-preview" id="PassengerfrontshockerphotoPreview"></div>
        </div>
    </div>
    <div class="form-group">
        <label>Driver Side Rear Shocker Photo <span class="required">*</span></label>
        <div class="file-upload">
            <input type="file" name="driver_rear_shocker_photo" id="Driverrearshockerphoto"
                accept="image/jpeg,image/jpg,image/png" required>
            <label for="Driverrearshockerphoto" class="file-label">
                <span class="camera-icon"></span>
                <span class="file-text">Choose Image</span>
            </label>
            <div class="file-preview" id="DriverrearshockerphotoPreview"></div>
        </div>
    </div>
    <div class="form-group">
        <label>Passenger Side Rear Shocker Photo <span class="required">*</span></label>
        <div class="file-upload">
            <input type="file" name="passenger_rear_shocker_photo" id="Passengerrearshockerphoto"
                accept="image/jpeg,image/jpg,image/png" required>
            <label for="Passengerrearshockerphoto" class="file-label">
                <span class="camera-icon"></span>
                <span class="file-text">Choose Image</span>
            </label>
            <div class="file-preview" id="PassengerrearshockerphotoPreview"></div>
        </div>
    </div>
    </div <div class="form-navigation" style="margin-top: 20px; text-align: center;">
    <button type="submit" name="action" value="prev_step" class="tab-button" formnovalidate
        style="background: #666; color: white; width: auto; display: inline-block;">Previous</button>
    <button type="submit" name="action" value="save_draft" class="tab-button" formnovalidate
        style="background: #2196F3; color: white; width: auto; display: inline-block;">Save Draft</button>
    <button type="submit" name="action" value="discard_draft" class="tab-button" formnovalidate
        onclick="return confirm('Are you sure?');"
        style="background: #f44336; color: white; width: auto; display: inline-block;">Discard Draft</button>
    <button type="submit" name="action" value="next_step" class="tab-button"
        style="background: #4CAF50; color: white; width: auto; display: inline-block;">Next</button>
    </div>
    </div>
<?php endif; ?>
<?php if ($step == 18): ?>
    <div class="step-content">
        BRAKES & STEERING (TEST DRIVE) -->
        <h2> Brakes & Steering</h2>
        <small>During Test Drive</small <div class="form-group">
        <label>Brake Pedal <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="brake_pedal" value="Ok" <?= chk('brake_pedal', 'Ok') ?> required> Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="brake_pedal" value="Not Ok" <?= chk('brake_pedal', 'Not Ok') ?> required> Not Ok
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Steering Rotating Smoothly <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="steering_rotating_smoothly" value="Ok" <?= chk('steering_rotating_smoothly', 'Ok') ?> required> Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="steering_rotating_smoothly" value="Not Ok" <?= chk('steering_rotating_smoothly', 'Not Ok') ?> required> Not Ok
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Steering Coming Back While Driving <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="steering_coming_back" value="Ok" <?= chk('steering_coming_back', 'Ok') ?> required>
                Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="steering_coming_back" value="Not Ok" <?= chk('steering_coming_back', 'Not Ok') ?>
                    required> Not Ok
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Steering Weird Noise <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="steering_weird_noise" value="Present" <?= chk('steering_weird_noise', 'Present') ?>
                    required> Present
            </label>
            <label class="radio-label">
                <input type="radio" name="steering_weird_noise" value="Not Present" <?= chk('steering_weird_noise', 'Not Present') ?> required> Not Present
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Alignment <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="alignment" value="Ok" <?= chk('alignment', 'Ok') ?> required> Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="alignment" value="Not Ok" <?= chk('alignment', 'Not Ok') ?> required> Not Ok
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Bubbling <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="bubbling" value="Present" <?= chk('bubbling', 'Present') ?> required> Present
            </label>
            <label class="radio-label">
                <input type="radio" name="bubbling" value="Not Present" <?= chk('bubbling', 'Not Present') ?> required> Not
                Present
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Steering Vibration <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="steering_vibration" value="Present" <?= chk('steering_vibration', 'Present') ?>
                    required> Present
            </label>
            <label class="radio-label">
                <input type="radio" name="steering_vibration" value="Not Present" <?= chk('steering_vibration', 'Not Present') ?> required> Not Present
            </label>
        </div>
    </div>
    </div <div class="form-navigation" style="margin-top: 20px; text-align: center;">
    <button type="submit" name="action" value="prev_step" class="tab-button" formnovalidate
        style="background: #666; color: white; width: auto; display: inline-block;">Previous</button>
    <button type="submit" name="action" value="save_draft" class="tab-button" formnovalidate
        style="background: #2196F3; color: white; width: auto; display: inline-block;">Save Draft</button>
    <button type="submit" name="action" value="discard_draft" class="tab-button" formnovalidate
        onclick="return confirm('Are you sure?');"
        style="background: #f44336; color: white; width: auto; display: inline-block;">Discard Draft</button>
    <button type="submit" name="action" value="next_step" class="tab-button"
        style="background: #4CAF50; color: white; width: auto; display: inline-block;">Next</button>
    </div>
    </div>
<?php endif; ?>
<?php if ($step == 19): ?>
    <div class="step-content">
        UNDERBODY -->
        <h2> Underbody</h2 <div class="form-group">
        <label>Driver Side Body Chasis <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="driver_body_chasis" value="Not Ok" <?= chk('driver_body_chasis', 'Not Ok') ?>
                    required> Not Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="driver_body_chasis" value="Rusted" <?= chk('driver_body_chasis', 'Rusted') ?>
                    required> Rusted
            </label>
            <label class="radio-label">
                <input type="radio" name="driver_body_chasis" value="Accidental" <?= chk('driver_body_chasis', 'Accidental') ?> required> Accidental
            </label>
            <label class="radio-label">
                <input type="radio" name="driver_body_chasis" value="Not able to check" <?= chk('driver_body_chasis', 'Not able to check') ?> required> Not able to check
            </label>
            <label class="radio-label">
                <input type="radio" name="driver_body_chasis" value="Ok" <?= chk('driver_body_chasis', 'Ok') ?> required> Ok
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Passenger Side Body Chasis <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="passenger_body_chasis" value="Not Ok" <?= chk('passenger_body_chasis', 'Not Ok') ?>
                    required> Not Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="passenger_body_chasis" value="Rusted" <?= chk('passenger_body_chasis', 'Rusted') ?>
                    required> Rusted
            </label>
            <label class="radio-label">
                <input type="radio" name="passenger_body_chasis" value="Accidental" <?= chk('passenger_body_chasis', 'Accidental') ?> required> Accidental
            </label>
            <label class="radio-label">
                <input type="radio" name="passenger_body_chasis" value="Not able to check" <?= chk('passenger_body_chasis', 'Not able to check') ?> required> Not able to check
            </label>
            <label class="radio-label">
                <input type="radio" name="passenger_body_chasis" value="Ok" <?= chk('passenger_body_chasis', 'Ok') ?>
                    required>
                Ok
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Rear Subframe <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="rear_subframe" value="Not Ok" <?= chk('rear_subframe', 'Not Ok') ?> required> Not
                Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="rear_subframe" value="Rusted" <?= chk('rear_subframe', 'Rusted') ?> required>
                Rusted
            </label>
            <label class="radio-label">
                <input type="radio" name="rear_subframe" value="Accidental" <?= chk('rear_subframe', 'Accidental') ?>
                    required>
                Accidental
            </label>
            <label class="radio-label">
                <input type="radio" name="rear_subframe" value="Not able to check" <?= chk('rear_subframe', 'Not able to check') ?> required> Not able to check
            </label>
            <label class="radio-label">
                <input type="radio" name="rear_subframe" value="Ok" <?= chk('rear_subframe', 'Ok') ?> required> Ok
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Engine Damage UnderBody <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="engine_damage_underbody" value="Not Ok" <?= chk('engine_damage_underbody', 'Not Ok') ?> required> Not Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="engine_damage_underbody" value="Rusted" <?= chk('engine_damage_underbody', 'Rusted') ?> required> Rusted
            </label>
            <label class="radio-label">
                <input type="radio" name="engine_damage_underbody" value="Accidental" <?= chk('engine_damage_underbody', 'Accidental') ?> required> Accidental
            </label>
            <label class="radio-label">
                <input type="radio" name="engine_damage_underbody" value="Not Able to check"
                    <?= chk('engine_damage_underbody', 'Not Able to check') ?> required> Not Able to check
            </label>
            <label class="radio-label">
                <input type="radio" name="engine_damage_underbody" value="Ok" <?= chk('engine_damage_underbody', 'Ok') ?>
                    required> Ok
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Under Trays <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="under_trays" value="Ok" <?= chk('under_trays', 'Ok') ?> required> Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="under_trays" value="Not Ok" <?= chk('under_trays', 'Not Ok') ?> required> Not Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="under_trays" value="Not Applicable" <?= chk('under_trays', 'Not Applicable') ?>
                    required> Not Applicable
            </label>
            <label class="radio-label">
                <input type="radio" name="under_trays" value="Not able to check" <?= chk('under_trays', 'Not able to check') ?> required> Not able to check
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Front Protection Cover <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="front_protection_cover" value="Ok" <?= chk('front_protection_cover', 'Ok') ?>
                    required>
                Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="front_protection_cover" value="Not Ok" <?= chk('front_protection_cover', 'Not Ok') ?> required> Not Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="front_protection_cover" value="Not Applicable" <?= chk('front_protection_cover', 'Not Applicable') ?> required> Not Applicable
            </label>
            <label class="radio-label">
                <input type="radio" name="front_protection_cover" value="Not able to check" <?= chk('front_protection_cover', 'Not able to check') ?> required> Not able to check
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Rear Protection Cover <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="rear_protection_cover" value="Ok" <?= chk('rear_protection_cover', 'Ok') ?>
                    required>
                Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="rear_protection_cover" value="Not Ok" <?= chk('rear_protection_cover', 'Not Ok') ?>
                    required> Not Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="rear_protection_cover" value="Not Applicable" <?= chk('rear_protection_cover', 'Not Applicable') ?> required> Not Applicable
            </label>
            <label class="radio-label">
                <input type="radio" name="rear_protection_cover" value="Not able to check" <?= chk('rear_protection_cover', 'Not able to check') ?> required> Not able to check
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Silencer <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="silencer" value="Ok" <?= chk('silencer', 'Ok') ?> required> Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="silencer" value="Not Ok" <?= chk('silencer', 'Not Ok') ?> required> Not Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="silencer" value="Rusted" <?= chk('silencer', 'Rusted') ?> required> Rusted
            </label>
            <label class="radio-label">
                <input type="radio" name="silencer" value="Not Able to check" <?= chk('silencer', 'Not Able to check') ?>
                    required> Not Able to check
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Fuel Tank <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="fuel_tank" value="Ok" <?= chk('fuel_tank', 'Ok') ?> required> Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="fuel_tank" value="Not Ok" <?= chk('fuel_tank', 'Not Ok') ?> required> Not Ok
            </label>
            <label class="radio-label">
                <input type="radio" name="fuel_tank" value="Rusted" <?= chk('fuel_tank', 'Rusted') ?> required> Rusted
            </label>
            <label class="radio-label">
                <input type="radio" name="fuel_tank" value="Not Able to check" <?= chk('fuel_tank', 'Not Able to check') ?>
                    required> Not Able to check
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Any Fluid Leaks Under Body <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="fluid_leaks_underbody" value="Present" <?= chk('fluid_leaks_underbody', 'Present') ?> required> Present
            </label>
            <label class="radio-label">
                <input type="radio" name="fluid_leaks_underbody" value="Not Present" <?= chk('fluid_leaks_underbody', 'Not Present') ?> required> Not Present
            </label>
            <label class="radio-label">
                <input type="radio" name="fluid_leaks_underbody" value="Not able to check" <?= chk('fluid_leaks_underbody', 'Not able to check') ?> required> Not able to check
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Underbody Left <span class="required">*</span></label>
        <div class="file-upload">
            <input type="file" name="underbody_left" id="Underbodyleft" accept="image/jpeg,image/jpg,image/png" required>
            <label for="Underbodyleft" class="file-label">
                <span class="camera-icon"></span>
                <span class="file-text">Choose Image</span>
            </label>
            <div class="file-preview" id="UnderbodyleftPreview"></div>
        </div>
    </div>
    <div class="form-group">
        <label>Underbody Rear <span class="required">*</span></label>
        <div class="file-upload">
            <input type="file" name="underbody_rear" id="Underbodyrear" accept="image/jpeg,image/jpg,image/png" required>
            <label for="Underbodyrear" class="file-label">
                <span class="camera-icon"></span>
                <span class="file-text">Choose Image</span>
            </label>
            <div class="file-preview" id="UnderbodyrearPreview"></div>
        </div>
    </div>
    <div class="form-group">
        <label>Underbody Right <span class="required">*</span></label>
        <div class="file-upload">
            <input type="file" name="underbody_right" id="Underbodyright" accept="image/jpeg,image/jpg,image/png" required>
            <label for="Underbodyright" class="file-label">
                <span class="camera-icon"></span>
                <span class="file-text">Choose Image</span>
            </label>
            <div class="file-preview" id="UnderbodyrightPreview"></div>
        </div>
    </div>
    <div class="form-group">
        <label>Underbody Front <span class="required">*</span></label>
        <div class="file-upload">
            <input type="file" name="underbody_front" id="Underbodyfront" accept="image/jpeg,image/jpg,image/png" required>
            <label for="Underbodyfront" class="file-label">
                <span class="camera-icon"></span>
                <span class="file-text">Choose Image</span>
            </label>
            <div class="file-preview" id="UnderbodyfrontPreview"></div>
        </div>
    </div>
    </div <div class="form-navigation" style="margin-top: 20px; text-align: center;">
    <button type="submit" name="action" value="prev_step" class="tab-button" formnovalidate
        style="background: #666; color: white; width: auto; display: inline-block;">Previous</button>
    <button type="submit" name="action" value="save_draft" class="tab-button" formnovalidate
        style="background: #2196F3; color: white; width: auto; display: inline-block;">Save Draft</button>
    <button type="submit" name="action" value="discard_draft" class="tab-button" formnovalidate
        onclick="return confirm('Are you sure?');"
        style="background: #f44336; color: white; width: auto; display: inline-block;">Discard Draft</button>
    <button type="submit" name="action" value="next_step" class="tab-button"
        style="background: #4CAF50; color: white; width: auto; display: inline-block;">Next</button>
    </div>
    </div>
<?php endif; ?>
<?php if ($step == 20): ?>
    <div class="step-content">
        EQUIPMENTS -->
        <h2> Equipments</h2 <div class="form-group">
        <label>Tool Kit <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="tool_kit" value="Present" <?= chk('tool_kit', 'Present') ?> required> Present
            </label>
            <label class="radio-label">
                <input type="radio" name="tool_kit" value="Not Present" <?= chk('tool_kit', 'Not Present') ?> required> Not
                Present
            </label>
        </div>
    </div>
    <div class="form-group">
        <label>Tool Kit Image <span class="required">*</span></label>
        <div class="file-upload">
            <input type="file" name="tool_kit_image" id="Toolkitimage" accept="image/jpeg,image/jpg,image/png" required>
            <label for="Toolkitimage" class="file-label">
                <span class="camera-icon"></span>
                <span class="file-text">Choose Image</span>
            </label>
            <div class="file-preview" id="ToolkitimagePreview"></div>
        </div>
    </div>
    </div <div class="form-navigation" style="margin-top: 20px; text-align: center;">
    <button type="submit" name="action" value="prev_step" class="tab-button" formnovalidate
        style="background: #666; color: white; width: auto; display: inline-block;">Previous</button>
    <button type="submit" name="action" value="save_draft" class="tab-button" formnovalidate
        style="background: #2196F3; color: white; width: auto; display: inline-block;">Save Draft</button>
    <button type="submit" name="action" value="discard_draft" class="tab-button" formnovalidate
        onclick="return confirm('Are you sure?');"
        style="background: #f44336; color: white; width: auto; display: inline-block;">Discard Draft</button>
    <button type="submit" name="action" value="next_step" class="tab-button"
        style="background: #4CAF50; color: white; width: auto; display: inline-block;">Next</button>
    </div>
    </div>
<?php endif; ?>
<?php if ($step == 21): ?>
    <div class="step-content">
        FINAL CAR RESULT -->
        <h2> Final Car Result</h2 <div class="form-group">
        <label>Any Issues Found in the Car? <span class="required">*</span></label>
        <textarea name="issues_found" rows="4" required
            placeholder="Describe any issues found"><?= val('issues_found') ?></textarea>
    </div>
    <div class="form-group">
        <label>Photos of Issues</label>
        <div class="file-upload">
            <input type="file" name="issues_photo" id="Issuesphoto" accept="image/jpeg,image/jpg,image/png">
            <label for="Issuesphoto" class="file-label">
                <span class="camera-icon"></span>
                <span class="file-text">Choose Image</span>
            </label>
            <div class="file-preview" id="IssuesphotoPreview"></div>
        </div>
    </div>
    </div <div class="form-navigation" style="margin-top: 20px; text-align: center;">
    <button type="submit" name="action" value="prev_step" class="tab-button" formnovalidate
        style="background: #666; color: white; width: auto; display: inline-block;">Previous</button>
    <button type="submit" name="action" value="save_draft" class="tab-button" formnovalidate
        style="background: #2196F3; color: white; width: auto; display: inline-block;">Save Draft</button>
    <button type="submit" name="action" value="discard_draft" class="tab-button" formnovalidate
        onclick="return confirm('Are you sure?');"
        style="background: #f44336; color: white; width: auto; display: inline-block;">Discard Draft</button>
    <button type="submit" name="action" value="next_step" class="tab-button"
        style="background: #4CAF50; color: white; width: auto; display: inline-block;">Next</button>
    </div>
    </div>
<?php endif; ?>
<?php if ($step == 22): ?>
    <div class="step-content">
        CAR IMAGES FROM ALL DIRECTIONS -->
        <h2> Car Images From All Directions</h2 <div class="form-group">
        <label>Front <span class="required">*</span></label>
        <div class="file-upload">
            <input type="file" name="car_front" id="Carfront" accept="image/jpeg,image/jpg,image/png" required>
            <label for="Carfront" class="file-label">
                <span class="camera-icon"></span>
                <span class="file-text">Choose Image</span>
            </label>
            <div class="file-preview" id="CarfrontPreview"></div>
        </div>
    </div>
    <div class="form-group">
        <label>Corner Front - Driver <span class="required">*</span></label>
        <div class="file-upload">
            <input type="file" name="car_corner_front_driver" id="Carcornerfrontdriver"
                accept="image/jpeg,image/jpg,image/png" required>
            <label for="Carcornerfrontdriver" class="file-label">
                <span class="camera-icon"></span>
                <span class="file-text">Choose Image</span>
            </label>
            <div class="file-preview" id="CarcornerfrontdriverPreview"></div>
        </div>
    </div>
    <div class="form-group">
        <label>Driver Side <span class="required">*</span></label>
        <div class="file-upload">
            <input type="file" name="car_driver_side" id="Cardriverside" accept="image/jpeg,image/jpg,image/png" required>
            <label for="Cardriverside" class="file-label">
                <span class="camera-icon"></span>
                <span class="file-text">Choose Image</span>
            </label>
            <div class="file-preview" id="CardriversidePreview"></div>
        </div>
    </div>
    <div class="form-group">
        <label>Corner Back - Driver <span class="required">*</span></label>
        <div class="file-upload">
            <input type="file" name="car_corner_back_driver" id="Carcornerbackdriver"
                accept="image/jpeg,image/jpg,image/png" required>
            <label for="Carcornerbackdriver" class="file-label">
                <span class="camera-icon"></span>
                <span class="file-text">Choose Image</span>
            </label>
            <div class="file-preview" id="CarcornerbackdriverPreview"></div>
        </div>
    </div>
    <div class="form-group">
        <label>Back <span class="required">*</span></label>
        <div class="file-upload">
            <input type="file" name="car_back" id="Carback" accept="image/jpeg,image/jpg,image/png" required>
            <label for="Carback" class="file-label">
                <span class="camera-icon"></span>
                <span class="file-text">Choose Image</span>
            </label>
            <div class="file-preview" id="CarbackPreview"></div>
        </div>
    </div>
    <div class="form-group">
        <label>Corner Back - Passenger <span class="required">*</span></label>
        <div class="file-upload">
            <input type="file" name="car_corner_back_passenger" id="Carcornerbackpassenger"
                accept="image/jpeg,image/jpg,image/png" required>
            <label for="Carcornerbackpassenger" class="file-label">
                <span class="camera-icon"></span>
                <span class="file-text">Choose Image</span>
            </label>
            <div class="file-preview" id="CarcornerbackpassengerPreview"></div>
        </div>
    </div>
    <div class="form-group">
        <label>Passenger Side <span class="required">*</span></label>
        <div class="file-upload">
            <input type="file" name="car_passenger_side" id="Carpassengerside" accept="image/jpeg,image/jpg,image/png"
                required>
            <label for="Carpassengerside" class="file-label">
                <span class="camera-icon"></span>
                <span class="file-text">Choose Image</span>
            </label>
            <div class="file-preview" id="CarpassengersidePreview"></div>
        </div>
    </div>
    <div class="form-group">
        <label>Corner Front - Passenger <span class="required">*</span></label>
        <div class="file-upload">
            <input type="file" name="car_corner_front_passenger" id="Carcornerfrontpassenger"
                accept="image/jpeg,image/jpg,image/png" required>
            <label for="Carcornerfrontpassenger" class="file-label">
                <span class="camera-icon"></span>
                <span class="file-text">Choose Image</span>
            </label>
            <div class="file-preview" id="CarcornerfrontpassengerPreview"></div>
        </div>
    </div>
    <div class="form-group">
        <label>Front Interior <span class="required">*</span></label>
        <div class="file-upload">
            <input type="file" name="car_front_interior" id="Carfrontinterior" accept="image/jpeg,image/jpg,image/png"
                required>
            <label for="Carfrontinterior" class="file-label">
                <span class="camera-icon"></span>
                <span class="file-text">Choose Image</span>
            </label>
            <div class="file-preview" id="CarfrontinteriorPreview"></div>
        </div>
    </div>
    <div class="form-group">
        <label>Rear Interior <span class="required">*</span></label>
        <div class="file-upload">
            <input type="file" name="car_rear_interior" id="Carrearinterior" accept="image/jpeg,image/jpg,image/png"
                required>
            <label for="Carrearinterior" class="file-label">
                <span class="camera-icon"></span>
                <span class="file-text">Choose Image</span>
            </label>
            <div class="file-preview" id="CarrearinteriorPreview"></div>
        </div>
    </div>
    <div class="form-group">
        <label>4 Way Switch Driver Side <span class="required">*</span></label>
        <div class="file-upload">
            <input type="file" name="car_4way_switch" id="Car4wayswitch" accept="image/jpeg,image/jpg,image/png" required>
            <label for="Car4wayswitch" class="file-label">
                <span class="camera-icon"></span>
                <span class="file-text">Choose Image</span>
            </label>
            <div class="file-preview" id="Car4wayswitchPreview"></div>
        </div>
    </div>
    <div class="form-group">
        <label>Trunk Open <span class="required">*</span></label>
        <div class="file-upload">
            <input type="file" name="car_trunk_open" id="Cartrunkopen" accept="image/jpeg,image/jpg,image/png" required>
            <label for="Cartrunkopen" class="file-label">
                <span class="camera-icon"></span>
                <span class="file-text">Choose Image</span>
            </label>
            <div class="file-preview" id="CartrunkopenPreview"></div>
        </div>
    </div>
    <div class="form-group">
        <label>Car KM Reading <span class="required">*</span></label>
        <div class="file-upload">
            <input type="file" name="car_km_reading_final" id="Carkmreadingfinal" accept="image/jpeg,image/jpg,image/png"
                required>
            <label for="Carkmreadingfinal" class="file-label">
                <span class="camera-icon"></span>
                <span class="file-text">Choose Image</span>
            </label>
            <div class="file-preview" id="CarkmreadingfinalPreview"></div>
        </div>
    </div>
    </div <div class="form-navigation" style="margin-top: 20px; text-align: center;">
    <button type="submit" name="action" value="prev_step" class="tab-button" formnovalidate
        style="background: #666; color: white; width: auto; display: inline-block;">Previous</button>
    <button type="submit" name="action" value="save_draft" class="tab-button" formnovalidate
        style="background: #2196F3; color: white; width: auto; display: inline-block;">Save Draft</button>
    <button type="submit" name="action" value="discard_draft" class="tab-button" formnovalidate
        onclick="return confirm('Are you sure?');"
        style="background: #f44336; color: white; width: auto; display: inline-block;">Discard Draft</button>
    <button type="submit" name="action" value="next_step" class="tab-button"
        style="background: #4CAF50; color: white; width: auto; display: inline-block;">Next</button>
    </div>
    </div>
<?php endif; ?>
<?php if ($step == 23): ?>
    <div class="step-content">
        PAYMENT DETAILS -->
        <h2> Payment Details</h2 <div class="form-group">
        <label>Taking Payment <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="taking_payment" value="Yes" <?= chk('taking_payment', 'Yes') ?> required> Yes
            </label>
            <label class="radio-label">
                <input type="radio" name="taking_payment" value="No" <?= chk('taking_payment', 'No') ?> required> No
            </label>
        </div>
    </div> <!-- OTHER IMAGES (Optional) - 5 separate image fields -->
    <div class="form-group">
        <label>Other Images (Optional - Max 5)</label>
        <!-- Other Image 1 -->
        <div class="form-group">
            <label for="other_image_1">Other Image 1</label>
            <div class="file-upload">
                <input type="file" name="other_image_1" id="other_image_1" accept="image/*" capture="camera">
                <label for="other_image_1" class="file-label">
                    <span class="camera-icon">📷</span>
                    <span class="file-text">Choose Image</span>
                </label>
                <div class="file-preview" id="other_image_1Preview"></div>
            </div>
        </div>
        <!-- Other Image 2 -->
        <div class="form-group">
            <label for="other_image_2">Other Image 2</label>
            <div class="file-upload">
                <input type="file" name="other_image_2" id="other_image_2" accept="image/*" capture="camera">
                <label for="other_image_2" class="file-label">
                    <span class="camera-icon">📷</span>
                    <span class="file-text">Choose Image</span>
                </label>
                <div class="file-preview" id="other_image_2Preview"></div>
            </div>
        </div>
        <!-- Other Image 3 -->
        <div class="form-group">
            <label for="other_image_3">Other Image 3</label>
            <div class="file-upload">
                <input type="file" name="other_image_3" id="other_image_3" accept="image/*" capture="camera">
                <label for="other_image_3" class="file-label">
                    <span class="camera-icon">📷</span>
                    <span class="file-text">Choose Image</span>
                </label>
                <div class="file-preview" id="other_image_3Preview"></div>
            </div>
        </div>
        <!-- Other Image 4 -->
        <div class="form-group">
            <label for="other_image_4">Other Image 4</label>
            <div class="file-upload">
                <input type="file" name="other_image_4" id="other_image_4" accept="image/*" capture="camera">
                <label for="other_image_4" class="file-label">
                    <span class="camera-icon">📷</span>
                    <span class="file-text">Choose Image</span>
                </label>
                <div class="file-preview" id="other_image_4Preview"></div>
            </div>
        </div>
        <!-- Other Image 5 -->
        <div class="form-group">
            <label for="other_image_5">Other Image 5</label>
            <div class="file-upload">
                <input type="file" name="other_image_5" id="other_image_5" accept="image/*" capture="camera">
                <label for="other_image_5" class="file-label">
                    <span class="camera-icon">📷</span>
                    <span class="file-text">Choose Image</span>
                </label>
                <div class="file-preview" id="other_image_5Preview"></div>
            </div>
        </div>
        <small class="form-text">Upload 0 to 5 additional images (optional)</small>
    </div>
    </div <div class="form-navigation" style="margin-top: 20px; text-align: center;">
    <button type="submit" name="action" value="prev_step" class="tab-button" formnovalidate
        style="background: #666; color: white; width: auto; display: inline-block;">Previous</button>
    <button type="submit" name="action" value="save_draft" class="tab-button" formnovalidate
        style="background: #2196F3; color: white; width: auto; display: inline-block;">Save Draft</button>
    <button type="submit" name="action" value="discard_draft" class="tab-button" formnovalidate
        onclick="return confirm('Are you sure?');"
        style="background: #f44336; color: white; width: auto; display: inline-block;">Discard Draft</button>
    <button type="submit" name="action" value="submit_pdf" class="tab-button"
        style="background: #4CAF50; color: white; width: auto; display: inline-block;">Submit Inspection</button>
    </div>
    </div>
<?php endif; ?>