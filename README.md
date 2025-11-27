# Car Rental Form System

A PHP-based Single Page Application (SPA) for managing car rental forms (Used, New, PDI) with draft saving and PDF generation capabilities.

## Features
- **No JavaScript**: All logic is handled server-side using PHP.
- **Draft Saving**: Forms automatically save progress when switching tabs or clicking "Save Draft".
- **PDF Generation**: Generates professional PDFs using mPDF.
- **Image Uploads**: Supports image uploads for each form type.

## Requirements
- PHP 7.4 or higher
- Composer

## Setup

1.  **Install Dependencies**:
    Run the following command in the project root to install mPDF:
    ```bash
    composer install
    ```

2.  **Database Setup**:
    -   Create a MySQL database (e.g., `carrental_db`).
    -   Import the `database.sql` file into your database.
    -   Open `db.php` and update the database credentials (`DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`).

3.  **Directory Permissions**:
    Ensure the following directories are writable by the web server:
    -   `uploads/`
    -   `pdf/`

4.  **Run the Application**:
    You can use the built-in PHP server for testing:
    ```bash
    php -S localhost:8000
    ```
    Then open `http://localhost:8000` in your browser.

## Usage
1.  **Navigation**: Use the tabs at the top to switch between forms. Your current data is saved automatically.
2.  **Save Draft**: Click "Save Draft" to manually save your progress.
3.  **Submit**: Click "Submit & Generate PDF" to finalize the form and download the PDF report.
