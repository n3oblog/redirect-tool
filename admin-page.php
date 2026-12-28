<?php
if(!defined('ABSPATH')) {
    exit;
}
?>
<div class="wrap">
    <h1>Управление редиректами</h1>

    <?php if (!empty($notice)) : ?>
        <div class="notice notice-<?php echo esc_attr($notice['type']); ?> is-dismissible">
            <p><?php echo $notice['html']; ?></p>
        </div>
    <?php endif; ?>

    <form method="post" style="background: #fff; padding: 20px; border: 1px solid #ccd0d4; max-width: 700px; margin-top: 15px;">
        <?php wp_nonce_field('redirect_action', 'redirect_nonce'); ?>
        <table class="form-table" role="presentation">
            <tr>
                <th scope="row"><label for="target_url">Целевой URL</label></th>
                <td>
                    <input name="target_url" type="url" id="target_url" placeholder="https://example.com" class="regular-text" style="width: 100%;" required>
                    <p class="description">Короткий 6-значный код (A-Z, a-z, 0-9) сгенерируется автоматически.</p>
                </td>
            </tr>
        </table>
        <p class="submit">
            <input type="submit" name="save_redirect" class="button button-primary" value="Сгенерировать ссылку">
        </p>
    </form>

    <h2 style="margin-top: 30px;">Сохранённые ссылки</h2>
    <table class="wp-list-table widefat fixed striped" style="max-width: 900px;">
        <thead>
            <tr>
                <th style="width: 110px;">Код</th>
                <th style="width: 290px;">Готовая ссылка</th>
                <th>Куда ведёт</th>
                <th style="width: 90px;">Действие</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($redirects)) : ?>
                <tr><td colspan="4">Ссылок пока нет.</td></tr>
            <?php else : ?>
                <?php foreach (array_reverse($redirects, true) as $code => $url) :
                    $full_link = add_query_arg('redir', $code, $site_url);
                    $del_link  = wp_nonce_url(admin_url('tools.php?page=redirects&delete_code=' . $code), 'delete_' . $code);
                ?>
                    <tr>
                        <td><code><?php echo esc_html($code); ?></code></td>
                        <td><input type="text" value="<?php echo esc_attr($full_link); ?>" readonly style="width: 100%; font-family: monospace;" onclick="this.select();"></td>
                        <td><a href="<?php echo esc_url($url); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html($url); ?></a></td>
                        <td><a href="<?php echo esc_url($del_link); ?>" style="color: #b32d2e;" onclick="return confirm('Удалить ссылку?');">Удалить</a></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>