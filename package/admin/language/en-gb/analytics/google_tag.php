<?php
// Heading
$_['heading_title'] = 'Google Analytics and Ads';

// Text
$_['text_extension']  = 'Extensions';
$_['text_success']    = 'Success: You have changed Google Analytics and Ads!';
$_['text_edit']       = 'Settings';
$_['text_product_id'] = 'Product number';
$_['text_model']      = 'Product code (model)';

// Tab
$_['tab_general'] = 'Google';

// Entry
$_['entry_store']          = 'Store';
$_['entry_status']         = 'Status';
$_['entry_measurement']    = 'Google Analytics 4';
$_['entry_ads']            = 'Google Ads';
$_['entry_purchase_label'] = 'Label of the purchase conversion';
$_['entry_enhanced']       = 'Enhanced conversions';
$_['entry_gtm']            = 'Google Tag Manager';
$_['entry_item_id']        = 'Product ID';

// Help
$_['help_measurement']    = 'The measurement ID, such as G-XXXXXXXXXX. In Google Analytics: Admin > Data streams > your stream.';
$_['help_ads']            = 'The conversion ID, such as AW-123456789. Leave it empty if you do not advertise.';
$_['help_purchase_label'] = 'In Google Ads: Goals > Conversions > your purchase conversion > Tag setup. It is the part after the slash in AW-123456789/AbC-D_efG.';
$_['help_enhanced']       = 'Sends the email and telephone of the order to Google Ads, hashed in the browser, to match more sales with ads. Turn it on in Google Ads too, and mention it in your privacy policy.';
$_['help_gtm']            = 'Only if you use a container such as GTM-XXXXXXX. The shop puts its events in the dataLayer. Do not add Google Analytics in both places, or it counts twice.';
$_['help_item_id']        = 'The id of products in the events. It must be the same as in your product feed.';

// Error
$_['error_permission']     = 'Warning: You do not have permission to change Google Analytics and Ads!';
$_['error_warning']        = 'Warning: Please check the form carefully for errors!';
$_['error_measurement']    = 'A measurement ID looks like G-XXXXXXXXXX!';
$_['error_ads']            = 'A conversion ID looks like AW-123456789!';
$_['error_purchase_label'] = 'This does not look like a conversion label!';
$_['error_gtm']            = 'A container looks like GTM-XXXXXXX!';
$_['error_empty']          = 'Fill in Google Analytics, Google Ads or Tag Manager!';
