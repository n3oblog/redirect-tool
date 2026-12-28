<?php
/**
 * Plugin Name: Redirect Tool
 * Description: Constant redirect links with timer
 * Version: 1.3
 * Author: N3oBlog
 */

if ( ! defined('ABSPATH') ) exit;

class Redirect_Tool {
    private $option_name = 'redirects_list';

    public function __construct() {
        add_action( 'admin_menu', [ $this,'add_admin_menu'] );
        add_action('template_redirect', [ $this,'handle_redirect'], 1 );
    }
    public function add_admin_menu() {
        add_management_page(
            'Редиректы',
            'Редиректы',
            'manage_options',
            'redirects',
            [$this, 'render_admin_page']
        );
    }
    public function generate_unique_code($existing_redirects) {
        $chars = 'QWERTYUIOPASDFGHJKLZXCVBNM0123456789qwertyuiopasdfghjklzxcvbnm';
        $max_index = strlen($chars) - 1;

        do {
            $code = '';
            for($i = 0;$i<6;$i++) { 
                $code .= $chars[random_int(0, $max_index)];
            }
        } while (isset($existing_redirects  [$code]));
        return $code;
    }

    public function is_valid_code($code) {
        return is_string( $code ) && preg_match('/^[a-zA-Z0-9]{6}$/', $code ) === 1;
    }

    public function render_admin_page() {
        if(!current_user_can('manage_options')) {
            return;
        }
        $redirects = get_option($this->option_name, []);
        if(!is_array($redirects)) {
            $redirects = [];
        }
        $notice = null;

        if(isset($_POST['save_redirect']) && check_admin_referer( 'redirect_action', 'redirect_nonce' )) {
            $url = esc_url_raw(trim($_POST['target_url'] ?? ''));

            if($url !== '' && filter_var($url, FILTER_VALIDATE_URL)) {
                $code = $this->generate_unique_code($redirects);
                $redirects[$code] = $url;
                update_option($this->option_name, $redirects);

                $full_new_link = add_query_arg('redir', $code, home_url('/'));
                $notice = [
                    'type' => 'success',
                    'html' => 'Создана ссылка: <code>' . esc_html($full_new_link) . '</code>',
                ];
            } else {
                $notice = [
                    'type'=> 'error',
                    'html' => 'Введите корректный URL (начинающийся с http:// или https://).',
                ];
            }
        }
        if(isset($_GET['delete_code']) && isset($_GET['_wpnonce'])) {
            $del_code = wp_unslash( $_GET['delete_code'] );
            if ($this->is_valid_code($del_code) && wp_verify_nonce( $_GET['_wpnonce'], 'delete_' . $del_code ) && isset($redirects[$del_code])) {
                unset($redirects[$del_code]);
                update_option($this->option_name, $redirects);
                $notice = [
                    'type'=> 'success',
                    'html'=> 'Ссылка удалена.',
                ];
            }
        }

        $site_url = home_url( '/' );
        require plugin_dir_path(__FILE__) . 'admin-page.php';
    }

    public function handle_redirect() {
        if(!isset($_GET['redir'])) {
            return;
        }

        $code = wp_unslash($_GET['redir']);
        $redirects = get_option($this->option_name, []);

        if(!$this->is_valid_code($code) || !isset($redirects[$code])) {
            wp_die('Ссылка не найдена или была удалена', 'Ошибка 404', ['response' => 404]);
        }
        $target_url = $redirects[$code];

        header('Content-Type: text/html; charset=utf-8');
        header('X-Robots-Tag: noindex, nofollow', true);

        require plugin_dir_path(__FILE__) .'wait-page.php';
        exit;
    }
}

new Redirect_Tool();

?>