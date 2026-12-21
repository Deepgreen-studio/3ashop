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

    'exc_of_tax' => 'ট্যাক্স ছাড়া',
    'inc_of_tax' => 'ট্যাক্স সহ',
    'profit_percent' => 'এক্স মার্জিন (%)',
    'add_new_product' => 'নতুন পণ্য যুক্ত করুন',
    'add_product_for_labels' => 'লেবেল তৈরি করতে পণ্য যুক্ত করুন',
    'product_type' => 'পণ্যের ধরন',
    'category' => 'বিভাগ',
    'sub_category' => $enable_medicine ? 'জেনেরিক নাম' : 'সাব বিভাগ',
    'unit' => 'ইউনিট',
    'brand' => 'ব্র্যান্ড',
    'tax' => 'ট্যাক্স',
    'sku' => 'sku',
    'alert_quantity' => 'সতর্কতা পরিমাণ',
    'product_name' => 'পণ্যের নাম',
    'auto_generate' => 'অটো জেনারেট',
    'manage_stock' => 'স্টক পরিচালনা?',
    'enable_stock_help' => 'পণ্য স্তরে স্টক পরিচালনা সক্ষম করুন',
    'barcode_type' => 'বারকোড টাইপ',
    'applicable_tax' => 'প্রযোজ্য কর',
    'selling_price_tax_type' => 'মূল্য করের ধরণ বিক্রয়',
    'inclusive' => 'অন্তর্ভুক্ত',
    'exclusive' => 'এক্সক্লুসিভ',
    'edit_product' => 'পণ্য সম্পাদনা করুন',
    'default_purchase_price' => 'ক্রয় মূল্য',
    'default_selling_price' => 'বিক্রয় মূল্য',
    'value' => 'মান',
    'variation_name' => 'বৈচিত্রের নাম',
    'variation_values' => 'বিভিন্নতা মান',
    'use_template' => 'টেমপ্লেট ব্যবহার করুন',
    'variation_values' => 'বিভিন্নতা মান',
    'add_variation' => 'প্রকরণ যোগ করুন',
    'product_added_success' => 'পণ্য সফলভাবে যুক্ত',
    'product_updated_success' => 'পণ্য সফলভাবে আপডেট হয়েছে',
    'enable_product_expiry' => 'পণ্য মেয়াদোত্তীর্ণ সক্ষম করুন',
    'expiry_period' => 'মেয়াদোত্তীর্ণ সময়কাল',
    'expires_in' => 'মেয়াদ শেষ',
    'not_applicable' => 'প্রযোজ্য নয়',
    'months' => 'মাস',
    'days' => 'দিন',
    'mfg_date' => 'উৎপাদন তারিখ',
    'exp_date' => 'শেষ দিন',
    'view_product' => 'পণ্য দেখুন',
    'add_product' => 'পণ্য যুক্ত করুন',
    'variations' => 'বিভিন্নতা',
    'import_products' => 'পণ্য আমদানি',
    'file_to_import' => 'আমদানি করতে ফাইল',
    'file_imported_successfully' => 'ফাইল সফলভাবে আমদানি করা',
];
