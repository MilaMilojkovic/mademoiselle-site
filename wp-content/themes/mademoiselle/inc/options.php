<?php

function mademoiselle_contact_info() {
    register_setting('mademoiselle_contact_data', 'mademoiselle_address');
    register_setting('mademoiselle_contact_data', 'mademoiselle_phone');
    register_setting('mademoiselle_contact_data', 'mademoiselle_email');
}

add_action('init', 'mademoiselle_contact_info');

function mademoiselle_info_page() {
    add_menu_page(
            'Contact Info Options',
            'Contact Info',
            'manage_options',
            'mademoiselle_contact_page',
            'mademoiselle_data_page',
            'dashicons-id',
            17);
}

add_action('admin_menu', 'mademoiselle_info_page');

function mademoiselle_data_page() {
    ?>
    <div class="wrap">
        <form method="post" action="options.php">
            <?php
            settings_fields('mademoiselle_contact_data');
            do_settings_sections('mademoiselle_contact_data');
            ?>
            <table class="form-table">
                <tr>
                    <th> Address:</th>
                    <td>
                        <input type="text" name="mademoiselle_address" value="<?php echo esc_attr(get_option('mademoiselle_address')); ?>">
                    </td>
                </tr>
                <tr>
                    <th> Phone:</th>
                    <td>
                        <input type="text" name="mademoiselle_phone" value="<?php echo esc_attr(get_option('mademoiselle_phone')); ?>">
                    </td>
                </tr>
                <tr>
                    <th> Email:</th>
                    <td>
                        <input type="text" name="mademoiselle_email" value="<?php echo esc_attr(get_option('mademoiselle_email')); ?>">
                    </td>
                </tr>
            </table>
            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}
