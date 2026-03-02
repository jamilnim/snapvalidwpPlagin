<?php

if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

delete_option('snapvalid_api_key');
delete_transient('snapvalid_credit_cache');