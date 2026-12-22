<?php
// Heading
$_['heading_title'] = 'Meta Pixel';

// Text
$_['text_extension']   = 'Extensions';
$_['text_success']     = 'Success: You have changed Meta Pixel!';
$_['text_edit']        = 'Settings';
$_['text_product_id']  = 'Product number';
$_['text_model']       = 'Product code (model)';
$_['text_purchase']    = 'Purchases only';
$_['text_every']       = 'Everything the browser sends';
$_['text_tested']      = 'Meta received the test. Look in Events Manager > Test events.';
$_['text_server_help'] = 'The Conversions API sends events from the shop\'s server, so sales count when the browser blocks the pixel. It needs an access token.';

// Tab
$_['tab_general'] = 'Meta Pixel';
$_['tab_server']  = 'Conversions API';

// Entry
$_['entry_store']   = 'Store';
$_['entry_status']  = 'Status';
$_['entry_pixel']   = 'Pixel ID';
$_['entry_item_id'] = 'Product ID';
$_['entry_token']   = 'Access token';
$_['entry_server']  = 'Send from the server';
$_['entry_test']    = 'Test event code';

// Help
$_['help_pixel']   = 'The number of your pixel (dataset). In Meta Events Manager: Data sources.';
$_['help_item_id'] = 'The id of products in the events. It must be the same as in your product feed.';
$_['help_token']   = 'In Meta Events Manager: your pixel > Settings > Conversions API > Generate access token.';
$_['help_server']  = 'The same event has the same id from the browser and from the server, so it counts once.';
$_['help_test']    = 'Only while you test: all events go to the test page. Empty it afterwards, or your sales do not count.';

// Button
$_['button_test'] = 'Send a test purchase';

// Error
$_['error_permission'] = 'Warning: You do not have permission to change Meta Pixel!';
$_['error_warning']    = 'Warning: Please check the form carefully for errors!';
$_['error_pixel']      = 'A pixel ID is a number with 10 digits or more!';
$_['error_test']       = 'Save the pixel ID, the access token and a test event code first!';
