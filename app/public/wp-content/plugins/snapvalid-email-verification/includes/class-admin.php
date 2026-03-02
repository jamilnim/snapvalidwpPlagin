<?php

if (!defined('ABSPATH')) {
    exit;
}

class SnapValid_Admin {

    public function __construct() {
        add_action('admin_menu', [$this, 'add_admin_menu']);
        add_action('admin_init', [$this, 'register_settings']);
    }

    // bulk page 

    public function bulk_page() {
        ?>
        <div class="wrap">
            <h1>Bulk Email Verification</h1>
    
            <textarea id="snapvalid-bulk-emails" rows="10" style="width:100%;" placeholder="Enter one email per line"></textarea>
    
            <br><br>
            <button class="button button-primary" id="snapvalid-bulk-check">
                Verify Emails
            </button>
    
            <div id="snapvalid-bulk-results" style="margin-top:20px;"></div>
        </div>
        <?php
    }
    /*
    |--------------------------------------------------------------------------
    | Add Admin Menu
    |--------------------------------------------------------------------------
    */

    public function add_admin_menu() {
        add_menu_page(
            'SnapValid Settings',
            'SnapValid',
            'manage_options',
            'snapvalid-settings',
            [$this, 'settings_page'],
            'dashicons-shield',
            26
        );
// submanue for bulk page 
add_submenu_page(
    'snapvalid-settings',
    'Bulk Verification',
    'Bulk Verify',
    'manage_options',
    'snapvalid-bulk',
    [$this, 'bulk_page']
);
    }

    /*
    |--------------------------------------------------------------------------
    | Register Settings
    |--------------------------------------------------------------------------
    */

    public function register_settings() {
        register_setting(
            'snapvalid_settings_group',
            'snapvalid_api_key',
            [
                'sanitize_callback' => 'sanitize_text_field'
            ]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Settings Page Output
    |--------------------------------------------------------------------------
    */

    public function settings_page() {

        $api_key = get_option('snapvalid_api_key');

        ?>
        <div class="wrap">
            <h1>SnapValid Settings</h1>

            <form method="post" action="options.php">
                <?php settings_fields('snapvalid_settings_group'); ?>

                <table class="form-table">
                    <tr>
                        <th scope="row">API Key</th>
                        <td>
                            <input type="text"
                                   name="snapvalid_api_key"
                                   value="<?php echo esc_attr($api_key); ?>"
                                   class="regular-text"
                                   placeholder="Enter your SnapValid API key" />
                            <p class="description">
                                Enter your SnapValid API key to enable email validation.
                            </p>
                        </td>
                    </tr>
                </table>

                <?php submit_button(); ?>
            </form>

            <?php $this->display_credit_usage(); ?>

        </div>
        <?php
    }

    /*
    |--------------------------------------------------------------------------
    | Credit Usage Section
    |--------------------------------------------------------------------------
    */

    private function display_credit_usage() {

        $api = new SnapValid_API();
        $credits = $api->get_credits();
    
        echo '<hr>';
        echo '<h2>Credit Usage</h2>';
    
        if ($credits && isset($credits['status']) && $credits['status'] == 200) {
    
            echo '<p><strong>Remaining Credits:</strong> ' 
                 . esc_html($credits['credit_balance']) 
                 . '</p>';
    
        } else {
    
            echo '<p>Unable to fetch credit information.</p>';
        }
    }

    
}