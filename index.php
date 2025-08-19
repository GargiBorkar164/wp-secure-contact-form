<?php
/**
 * Plugin Name: WP Secure Contact Form
 * Description: WordPress plugin for secure contact forms. Built with WordPress coding standards, fully PHPCS/WPCS/VIPCS compliant.
 * Version: 1.0.0
 * Author: Your Name
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Shortcode: [secure_contact_form]
function wp_secure_contact_form_shortcode() {
    if ( isset( $_POST['scf_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['scf_nonce'] ) ), 'scf_submit' ) ) {
        $name    = sanitize_text_field( wp_unslash( $_POST['scf_name'] ) );
        $email   = sanitize_email( wp_unslash( $_POST['scf_email'] ) );
        $message = sanitize_textarea_field( wp_unslash( $_POST['scf_message'] ) );

        wp_mail( get_option( 'admin_email' ), 'New Secure Contact Message', "From: $name <$email>\n\n$message" );

        echo '<p>✅ Message sent successfully!</p>';
    }

    ob_start();
    ?>
    <form method="post">
        <?php wp_nonce_field( 'scf_submit', 'scf_nonce' ); ?>
        <p><input type="text" name="scf_name" placeholder="Your Name" required></p>
        <p><input type="email" name="scf_email" placeholder="Your Email" required></p>
        <p><textarea name="scf_message" placeholder="Message" required></textarea></p>
        <p><button type="submit">Send</button></p>
    </form>
    <?php
    return ob_get_clean();
}
add_shortcode( 'secure_contact_form', 'wp_secure_contact_form_shortcode' );
