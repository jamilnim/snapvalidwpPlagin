<?php

if (!defined('ABSPATH')) {
    exit;
}

class SnapValid_Validation {

    public function __construct() {

        // WordPress registration validation
        add_filter('registration_errors', [$this, 'validate_registration'], 10, 3);

        // WooCommerce checkout validation
        add_action('woocommerce_checkout_process', [$this, 'validate_woocommerce_checkout']);

        // Bulk verification AJAX (ADMIN ONLY)
        add_action('wp_ajax_snapvalid_bulk_check', [$this, 'bulk_check']);
    }

    /**
     * Validate WordPress registration
     */
    public function validate_registration($errors, $username, $email) {

        if (!get_option('snapvalid_api_key')) {
            return $errors;
        }

        $api = new SnapValid_API();
        $valid = $api->verify_email($email);

        if (!$valid) {
            $errors->add(
                'snapvalid_invalid_email',
                __('Invalid email address. Please use a valid email.', 'snapvalid')
            );
        }

        return $errors;
    }

    /**
     * Validate WooCommerce checkout
     */
    public function validate_woocommerce_checkout() {

        if (!class_exists('WooCommerce')) {
            return;
        }

        if (!get_option('snapvalid_api_key')) {
            return;
        }

        $email = isset($_POST['billing_email'])
            ? sanitize_email(wp_unslash($_POST['billing_email']))
            : '';

        if (empty($email) || !is_email($email)) {
            return;
        }

        $api = new SnapValid_API();
        $valid = $api->verify_email($email);

        if (!$valid) {
            wc_add_notice(
                __('Invalid email address. Please use a valid email.', 'snapvalid'),
                'error'
            );
        }
    }

    /**
     * Bulk Email Verification (Admin AJAX)
     */
    public function bulk_check() {

        check_ajax_referer('snapvalid_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error();
        }

        $emails_raw = isset($_POST['emails']) ? wp_unslash($_POST['emails']) : '';

        $emails = array_filter(array_map('trim', explode("\n", $emails_raw)));

        $api = new SnapValid_API();

        $results = [];

        foreach ($emails as $email) {

            $email = sanitize_email($email);

            if (!$email) {
                continue;
            }

            $results[] = [
                'email' => $email,
                'valid' => $api->verify_email($email)
            ];
        }

        wp_send_json_success($results);
    }
}