<?php

if (!defined('ABSPATH')) {
    exit;
}

class SnapValid_API {

    /**
     * Base API URL
     */
    private $base_url = 'https://api.snapvalid.com/api/v1';

    /**
     * Get stored API key
     */
    private function get_api_key() {
        return get_option('snapvalid_api_key');
    }

    /**
     * Verify Email
     */
    public function verify_email($email) {

        $api_key = $this->get_api_key();
    
        if (!$api_key) {
            return true; // allow if no API key
        }
    
        $url = 'https://app.snapvalid.com/public/api/v1/verify?apikey=' 
            . urlencode($api_key) 
            . '&email=' 
            . urlencode($email);
    
        $response = wp_remote_get($url, [
            'timeout' => 15,
        ]);
    
        if (is_wp_error($response)) {
            return false;
        }
    
        $body = json_decode(
            wp_remote_retrieve_body($response),
            true
        );
    
        if (!isset($body['success']) || $body['success'] !== true) {
            return false;
        }
    
        if ($body['result'] !== 'deliverable') {
            return false;
        }
    
        if ($body['disposable'] == 1 || $body['spamtrap'] == 1) {
            return false;
        }
    
        return true;
    }

    /**
     * Get Credit Usage
     */
    public function get_credits() {

        $api_key = $this->get_api_key();
    
        if (!$api_key) {
            return false;
        }
    
        // Check cache first
        $cached = get_transient('snapvalid_credit_cache');
    
        if ($cached !== false) {
            return $cached;
        }
    
        $url = 'https://app.snapvalid.com/public/api/v1/credit-balance?apikey=' . urlencode($api_key);
    
        $response = wp_remote_get(
            $url,
            [
                'timeout' => 15,
            ]
        );
    
        if (is_wp_error($response)) {
            return false;
        }
    
        $body = json_decode(
            wp_remote_retrieve_body($response),
            true
        );
    
        if ($body && isset($body['status']) && $body['status'] == 200) {
    
            // Cache for 1 hour
            set_transient('snapvalid_credit_cache', $body, HOUR_IN_SECONDS);
    
            return $body;
        }
    
        return false;
    }
}