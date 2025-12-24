<?php
/**
 * Plugin Name: WTR Resume Builder
 * Plugin URI: https://yoursite.com
 * Description: A step-by-step resume builder for WordPress
 * Version: 1.0.0
 * Author: Your Name
 * Text Domain: wtr-resume-builder
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Plugin Constants
 */
define('WTR_RESUME_BUILDER_VERSION', '1.0.0');
define('WTR_RESUME_BUILDER_PATH', plugin_dir_path(__FILE__));
define('WTR_RESUME_BUILDER_URL', plugin_dir_url(__FILE__));

/**
 * Main Plugin Class
 */
class WTR_Resume_Builder {

    public function __construct() {

        // Frontend assets
        add_action('wp_enqueue_scripts', array($this, 'enqueue_assets'));

        // Shortcode
        add_shortcode('wtr_resume_builder', array($this, 'resume_builder_shortcode'));

        // AJAX actions
        add_action('wp_ajax_wtr_save_resume_data', array($this, 'save_resume_data'));
        add_action('wp_ajax_nopriv_wtr_save_resume_data', array($this, 'save_resume_data'));

        add_action('wp_ajax_wtr_generate_resume_pdf', array($this, 'generate_resume_pdf'));
        add_action('wp_ajax_nopriv_wtr_generate_resume_pdf', array($this, 'generate_resume_pdf'));

        // Custom post type
        add_action('init', array($this, 'register_resume_post_type'));
    }

    /**
     * Enqueue CSS & JS
     */
    public function enqueue_assets() {

        if (!is_singular()) {
            return;
        }

        global $post;
        if (!$post || !has_shortcode($post->post_content, 'wtr_resume_builder')) {
            return;
        }

        wp_enqueue_style(
            'wtr-resume-builder-css',
            WTR_RESUME_BUILDER_URL . 'assets/css/resume-builder.css',
            array(),
            WTR_RESUME_BUILDER_VERSION
        );

        wp_enqueue_script(
            'wtr-resume-builder-js',
            WTR_RESUME_BUILDER_URL . 'assets/js/resume-builder.js',
            array('jquery'),
            WTR_RESUME_BUILDER_VERSION,
            true
        );

        wp_localize_script(
            'wtr-resume-builder-js',
            'wtrResumeBuilder',
            array(
                'ajaxurl' => admin_url('admin-ajax.php'),
                'nonce'   => wp_create_nonce('wtr_resume_builder_nonce'),
            )
        );
    }

    /**
     * Register Resume CPT
     */
    public function register_resume_post_type() {

        register_post_type('wtr_resume', array(
            'labels' => array(
                'name'          => __('Resumes', 'wtr-resume-builder'),
                'singular_name' => __('Resume', 'wtr-resume-builder'),
            ),
            'public'        => false,
            'show_ui'       => true,
            'show_in_menu'  => true,
            'supports'      => array('title'),
            'menu_icon'     => 'dashicons-media-document',
        ));
    }

    /**
     * Shortcode Output
     */
    public function resume_builder_shortcode() {
        ob_start();
        include WTR_RESUME_BUILDER_PATH . 'templates/resume-builder-form.php';
        return ob_get_clean();
    }

    /**
     * Save Resume Data (AJAX)
     */
    public function save_resume_data() {

        check_ajax_referer('wtr_resume_builder_nonce', 'nonce');

        $resume_data = isset($_POST['resume_data']) ? $_POST['resume_data'] : array();
        $resume_data = $this->sanitize_resume_data($resume_data);

        if (is_user_logged_in()) {
            update_user_meta(get_current_user_id(), '_wtr_resume_data', $resume_data);
        } else {
            if (!session_id()) {
                session_start();
            }
            $_SESSION['wtr_resume_data'] = $resume_data;
        }

        wp_send_json_success(array(
            'message' => __('Resume data saved successfully.', 'wtr-resume-builder')
        ));
    }

    /**
     * Sanitize Resume Data
     */
    private function sanitize_resume_data($data) {

        if (!is_array($data)) {
            return sanitize_text_field($data);
        }

        $clean = array();

        foreach ($data as $key => $value) {
            $clean[$key] = is_array($value)
                ? $this->sanitize_resume_data($value)
                : sanitize_text_field($value);
        }

        return $clean;
    }

    /**
     * Generate Resume PDF (Placeholder)
     */
    public function generate_resume_pdf() {

        check_ajax_referer('wtr_resume_builder_nonce', 'nonce');

        // PDF generation logic (TCPDF / Dompdf) goes here
        wp_send_json_success(array(
            'pdf_url' => '#'
        ));
    }
}

/**
 * Init Plugin
 */
new WTR_Resume_Builder();
