<?php
$enable_medicine = session()->get('business.enable_medicine');
return [

    /*
    |--------------------------------------------------------------------------
    | Product Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines are used for Product related operations.
    |
    */

    'exc_of_tax' => 'Exc. tax',
    'inc_of_tax' => 'Inc. tax',
    'profit_percent' => 'x Margin(%)',
    'add_new_product' => $enable_medicine ? 'Add new medicine' : 'Add new product',
    'add_product_for_labels' => 'Add products to generate Labels',
    'product_type' => $enable_medicine ? 'Medicine Type' : 'Product Type',
    'category' => 'Category',
    'sub_category' => $enable_medicine ? 'Generic Name' : 'Sub category',
    'unit' => 'Unit',
    'brand' => 'Brand',
    'tax' => 'Tax',
    'sku' => 'SKU',
    'alert_quantity' => 'Alert quantity',
    'product_name' => $enable_medicine ? 'Medicine Name' : 'Product Name',
    'auto_generate' => 'Auto generate',
    'manage_stock' => 'Manage Stock?',
    'enable_stock_help' => $enable_medicine ? 'Enable stock management at medicine level' : 'Enable stock management at product level',
    'barcode_type' => 'Barcode Type',
    'applicable_tax' => 'Applicable Tax',
    'selling_price_tax_type' => 'Selling Price Tax Type',
    'inclusive' => 'Inclusive',
    'exclusive' => 'Exclusive',
    'edit_product' => $enable_medicine ? 'Edit Medicine' : 'Edit Product',
    'default_purchase_price' => 'Default Purchase Price',
    'default_selling_price' => 'Default Selling Price',
    'value' => 'Value',
    'variation_name' => 'Variation Name',
    'variation_values' => 'Variation Values',
    'use_template' => 'Use Template',
    'variation_values' => 'Variation Values',
    'add_variation' => 'Add Variation',
    'product_added_success' => $enable_medicine ? 'Medicine added successfully' : 'Product added successfully',
    'product_updated_success' => $enable_medicine ? 'Medicine updated successfully' : 'Product updated successfully',
    'enable_product_expiry' => $enable_medicine ? 'Enable Medicine Expiry' : 'Enable Product Expiry',
    'expiry_period' => 'Expiry Period',
    'expires_in' => 'Expires in',
    'not_applicable' => 'Not Applicable',
    'months' => 'Months',
    'days' => 'Days',
    'mfg_date' => 'MFG Date',
    'exp_date' => 'EXP Date',
    'view_product' => $enable_medicine ? 'View Medicine' : 'View Product',
    'add_product' => $enable_medicine ? 'Add Medicine' : 'Add Product',
    'variations' => 'Variations',
    'import_products' => $enable_medicine ? 'Import Medicines' : 'Import Products',
    'file_to_import' => 'File To Import',
    'file_imported_successfully' => 'File imported successfully',
    'dpp_inc_tax' => 'Price Inc. tax',
];
