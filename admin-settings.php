<?php
if (!defined('ABSPATH')) exit;

add_action('admin_menu', function () {
    add_options_page('OX Alpha', 'OX Alpha', 'manage_options', 'ox-alpha', 'ox_alpha_settings_page');
});

add_action('admin_init', function () {
    $fields = [
        'ox_alpha_provider'  => ['Provider (openai/claude)', 'select', ['openai' => 'OpenAI', 'claude' => 'Anthropic Claude']],
        'ox_alpha_api_key'   => ['LLM API Key', 'password'],
        'ox_alpha_search_key'=> ['Tavily Search API Key (optional)', 'password'],
        'ox_alpha_websearch' => ['Enable Web Search', 'checkbox'],
        'ox_alpha_floating'  => ['Show Floating Widget', 'checkbox'],
        'ox_alpha_title'     => ['Widget Title', 'text'],
        'ox_alpha_greeting'  => ['Greeting Message', 'text'],
    ];
    foreach (fieldsasfields asfieldsasname => $conf) {
        register_setting('ox_alpha_group', $name);
    }
});

function ox_alpha_settings_page() { ?>
    <div class="wrap">
        <h1>🤖 OX Alpha Assistant Settings</h1>
        <form method="post" action="options.php">
            <?php settings_fields('ox_alpha_group'); ?>
            <table class="form-table">
                <tr><th>Provider</th><td>
                    <select name="ox_alpha_provider">
                        <option value="openai" <?php selected(get_option('ox_alpha_provider'), 'openai'); ?>>OpenAI</option>
                        <option value="claude" <?php selected(get_option('ox_alpha_provider'), 'claude'); ?>>Anthropic Claude</option>
                    </select></td></tr>
                <tr><th>LLM API Key</th><td><input type="password" name="ox_alpha_api_key" value="<?php echo esc_attr(get_option('ox_alpha_api_key')); ?>" class="regular-text"></td></tr>
                <tr><th>Tavily Search Key</th><td><input type="password" name="ox_alpha_search_key" value="<?php echo esc_attr(get_option('ox_alpha_search_key')); ?>" class="regular-text"> <em>(free tier at tavily.com)</em></td></tr>
                <tr><th>Enable Web Search</th><td><input type="checkbox" name="ox_alpha_websearch" value="yes" <?php checked(get_option('ox_alpha_websearch'), 'yes'); ?>></td></tr>
                <tr><th>Floating Widget</th><td><input type="checkbox" name="ox_alpha_floating" value="yes" <?php checked(get_option('ox_alpha_floating'), 'yes'); ?>></td></tr>
                <tr><th>Widget Title</th><td><input type="text" name="ox_alpha_title" value="<?php echo esc_attr(get_option('ox_alpha_title', 'OX Alpha Assistant')); ?>"></td></tr>
                <tr><th>Greeting</th><td><input type="text" name="ox_alpha_greeting" value="<?php echo esc_attr(get_option('ox_alpha_greeting', 'Hi! How can I help you today?')); ?>" class="regular-text"></td></tr>
            </table>
            <?php submit_button(); ?>
        </form>
        <p><strong>Embed via shortcode:</strong> <code>[ox_alpha_chat]</code></p>
    </div>
<?php }
