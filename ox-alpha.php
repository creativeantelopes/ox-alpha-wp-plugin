<?php
/**
 * Plugin Name: OX Alpha Assistant
 * Description: AI chat assistant with web search, conversation memory, and site-content awareness.
 * Version: 1.0.0
 * Author: Your Name
 * License: GPL-2.0+
 */

if (!defined('ABSPATH')) exit;

define('OX_ALPHA_VERSION', '1.0.0');
define('OX_ALPHA_PATH', plugin_dir_path(__FILE__));
define('OX_ALPHA_URL', plugin_dir_url(__FILE__));

// Includes
require_once OX_ALPHA_PATH . 'admin-settings.php';
require_once OX_ALPHA_PATH . 'includes/class-api.php';
require_once OX_ALPHA_PATH . 'includes/class-chat.php';

class OX_Alpha_Plugin {

    public function __construct() {
        // REST API endpoints
        add_action('rest_api_init', [$this, 'register_routes']);

        // Enqueue widget assets
        add_action('wp_enqueue_scripts', [$this, 'enqueue_assets']);

        // Shortcode: [ox_alpha_chat] — embed anywhere
        add_shortcode('ox_alpha_chat', [$this, 'render_chat']);

        // Floating widget (if enabled in settings)
        add_action('wp_footer', [$this, 'render_floating_widget']);
    }

    public function register_routes() {
        register_rest_route('ox-alpha/v1', '/chat', [
            'methods'             => 'POST',
            'callback'            => [$this, 'handle_chat'],
            'permission_callback' => '__return_true', // add rate limiting!
            'args' => [
                'message'    => ['required' => true, 'type' => 'string', 'sanitize_callback' => 'sanitize_textarea_field'],
                'session_id' => ['required' => true, 'type' => 'string'],
            ],
        ]);
    }

    public function handle_chat(WP_REST_Request $request) {
        // Simple rate limiting (10 msgs / minute per IP)
        ip=ip  =ip=_SERVER['REMOTE_ADDR'] ?? 'unknown';
        key = 'oxa_rl_' . md5(ip);
        hits=(int)gettransient(hits = (int) get_transient(hits=(int)gett​ransient(key);
        if ($hits >= 10) {
            return new WP_REST_Response(['error' => 'Rate limit exceeded. Try again shortly.'], 429);
        }
        set_transient(key,key,key,hits + 1, MINUTE_IN_SECONDS);

        message=message    =message=request->get_param('message');
        sessionid=sanitizekey(session_id = sanitize_key(sessioni​d=sanitizek​ey(request->get_param('session_id'));

        chat=newOXAlphaChat(chat = new OX_Alpha_Chat(chat=newOXA​lphaC​hat(session_id);
        reply=reply =reply=chat->send($message);

        return rest_ensure_response(['reply' => $reply]);
    }

    public function enqueue_assets() {
        wp_enqueue_style('ox-alpha-css', OX_ALPHA_URL . 'assets/chat-widget.css', [], OX_ALPHA_VERSION);
        wp_enqueue_script('ox-alpha-js', OX_ALPHA_URL . 'assets/chat-widget.js', [], OX_ALPHA_VERSION, true);
        wp_localize_script('ox-alpha-js', 'oxAlphaConfig', [
            'restUrl'    => esc_url_raw(rest_url('ox-alpha/v1/chat')),
            'nonce'      => wp_create_nonce('wp_rest'),
            'title'      => get_option('ox_alpha_title', 'OX Alpha Assistant'),
            'greeting'   => get_option('ox_alpha_greeting', 'Hi! How can I help you today?'),
            'floating'   => get_option('ox_alpha_floating', 'yes') === 'yes',
        ]);
    }

    public function render_chat() {
        return '<div id="ox-alpha-chat" class="ox-alpha-embedded"></div>';
    }

    public function render_floating_widget() {
        if (get_option('ox_alpha_floating', 'yes') !== 'yes') return;
        echo '<div id="ox-alpha-float-button" title="Chat with OX Alpha">💬</div>';
        echo '<div id="ox-alpha-floating" class="ox-alpha-hidden"><div class="ox-alpha-header"><span>' .
             esc_html(get_option('ox_alpha_title', 'OX Alpha')) .
             '</span><button id="ox-alpha-close">✕</button></div>' .
             '<div id="ox-alpha-chat" class="ox-alpha-embedded"></div></div>';
    }
}

new OX_Alpha_Plugin();
