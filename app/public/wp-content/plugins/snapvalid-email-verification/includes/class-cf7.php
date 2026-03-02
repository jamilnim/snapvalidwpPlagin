<?php

if (!defined('ABSPATH')) {
    exit;
}

class SnapValid_CF7 {

    public function __construct() {

        // Validate required email field
        add_filter('wpcf7_validate_email*', [$this, 'validate_email'], 20, 2);

        // Validate optional email field
        add_filter('wpcf7_validate_email', [$this, 'validate_email'], 20, 2);
    }

    public function validate_email($result, $tag) {

        $tag = new WPCF7_FormTag($tag);

        if ($tag->basetype !== 'email') {
            return $result;
        }

        $name = $tag->name;

        if (!isset($_POST[$name])) {
            return $result;
        }

        $email = sanitize_email($_POST[$name]);

        if (!$email) {
            return $result;
        }

        $api = new SnapValid_API();
        $is_valid = $api->verify_email($email);

        if (!$is_valid) {
            $result->invalidate($tag, "Invalid email address.");
        }

        return $result;
    }
}