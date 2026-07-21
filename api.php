<?php
/**
 * ToolNav - API 端点
 * 处理所有 AJAX 请求
 */
require_once __DIR__ . '/config.php';
init_default_data();

$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {

    // ==================== 前台：点击计数 ====================
    case 'click':
        $id = $_GET['id'] ?? '';
        if (!$id) {
            http_response_code(400);
            exit;
        }

        // 记录点击
        record_click($id);

        // 获取目标 URL 并重定向
        $sites = get_sites();
        foreach ($sites as $site) {
            if ($site['id'] === $id) {
                header('Location: ' . $site['url']);
                exit;
            }
        }

        http_response_code(404);
        exit;

    // ==================== 站点管理 ====================
    case 'site_save':
        require_login();

        $id = $_POST['id'] ?? '';
        $title = trim($_POST['title'] ?? '');
        $url = trim($_POST['url'] ?? '');

        if (!$title || !$url) {
            json_response(['success' => false, 'error' => '名称和网址不能为空']);
        }

        $sites = get_sites();

        $site_data = [
            'title' => $title,
            'url' => $url,
            'description' => trim($_POST['description'] ?? ''),
            'icon' => trim($_POST['icon'] ?? ''),
            'category_id' => trim($_POST['category_id'] ?? ''),
            'is_top' => !empty($_POST['is_top']),
            'sort' => (int)($_POST['sort'] ?? 0),
        ];

        if ($id) {
            // 编辑
            $found = false;
            foreach ($sites as &$site) {
                if ($site['id'] === $id) {
                    $site = array_merge($site, $site_data);
                    $found = true;
                    break;
                }
            }
            if (!$found) {
                json_response(['success' => false, 'error' => '站点不存在']);
            }
        } else {
            // 新增
            $site_data['id'] = generate_id();
            $site_data['click_count'] = 0;
            $site_data['created_at'] = date('Y-m-d H:i:s');
            $sites[] = $site_data;
        }

        save_sites($sites);
        json_response(['success' => true]);

    case 'site_delete':
        require_login();

        $id = $_POST['id'] ?? '';
        if (!$id) {
            json_response(['success' => false, 'error' => '缺少 ID']);
        }

        $sites = get_sites();
        $sites = array_values(array_filter($sites, fn($s) => $s['id'] !== $id));
        save_sites($sites);
        json_response(['success' => true]);

    // ==================== 站点：单项切换隐藏 ====================
    case 'site_toggle_hidden':
        require_login();

        $id = $_POST['id'] ?? '';
        $hide = !empty($_POST['hide']);
        if (!$id) json_response(['success' => false, 'error' => '缺少 ID']);

        $sites = get_sites();
        foreach ($sites as &$site) {
            if ($site['id'] === $id) {
                $site['is_hidden'] = $hide;
                break;
            }
        }
        save_sites($sites);
        json_response(['success' => true]);

    // ==================== 站点：批量操作 ====================
    case 'site_batch':
        require_login();

        $ids = $_POST['ids'] ?? [];
        $batch_action = $_POST['batch_action'] ?? '';
        if (!is_array($ids) || empty($ids)) json_response(['success' => false, 'error' => '请选择至少一项']);

        $sites = get_sites();

        if ($batch_action === 'delete') {
            $sites = array_values(array_filter($sites, fn($s) => !in_array($s['id'], $ids)));
        } elseif ($batch_action === 'hide' || $batch_action === 'show') {
            $hide = ($batch_action === 'hide');
            foreach ($sites as &$site) {
                if (in_array($site['id'], $ids)) {
                    $site['is_hidden'] = $hide;
                }
            }
        } else {
            json_response(['success' => false, 'error' => '未知操作']);
        }

        save_sites($sites);
        json_response(['success' => true, 'count' => count($ids)]);

    // ==================== 分类管理 ====================
    case 'cat_save':
        require_login();

        $id = $_POST['id'] ?? '';
        $name = trim($_POST['name'] ?? '');

        if (!$name) {
            json_response(['success' => false, 'error' => '分类名称不能为空']);
        }

        $categories = get_categories();

        $cat_data = [
            'name' => $name,
            'icon' => trim($_POST['icon'] ?? 'ri-folder-line'),
            'sort' => (int)($_POST['sort'] ?? 0),
        ];

        if ($id) {
            // 编辑
            $found = false;
            foreach ($categories as &$cat) {
                if ($cat['id'] === $id) {
                    $cat = array_merge($cat, $cat_data);
                    $found = true;
                    break;
                }
            }
            if (!$found) {
                json_response(['success' => false, 'error' => '分类不存在']);
            }
        } else {
            // 新增
            $slug = trim($_POST['slug'] ?? '');
            if (!$slug) {
                $slug = 'cat-' . substr(md5(uniqid()), 0, 6);
            }
            // 检查 slug 是否已存在
            foreach ($categories as $c) {
                if ($c['id'] === $slug) {
                    $slug .= '-' . substr(md5(uniqid()), 0, 4);
                    break;
                }
            }
            $cat_data['id'] = $slug;
            $categories[] = $cat_data;
        }

        save_categories($categories);
        json_response(['success' => true]);

    case 'cat_delete':
        require_login();

        $id = $_POST['id'] ?? '';
        if (!$id) {
            json_response(['success' => false, 'error' => '缺少 ID']);
        }

        $categories = get_categories();
        $categories = array_values(array_filter($categories, fn($c) => $c['id'] !== $id));
        save_categories($categories);

        // 将该分类下的站点设为未分类
        $sites = get_sites();
        foreach ($sites as &$site) {
            if ($site['category_id'] === $id) {
                $site['category_id'] = '';
            }
        }
        save_sites($sites);

        json_response(['success' => true]);

    // ==================== 分类：单项切换隐藏 ====================
    case 'cat_toggle_hidden':
        require_login();

        $id = $_POST['id'] ?? '';
        $hide = !empty($_POST['hide']);
        if (!$id) json_response(['success' => false, 'error' => '缺少 ID']);

        $categories = get_categories();
        foreach ($categories as &$cat) {
            if ($cat['id'] === $id) {
                $cat['is_hidden'] = $hide;
                break;
            }
        }
        save_categories($categories);
        json_response(['success' => true]);

    // ==================== 分类：批量操作 ====================
    case 'cat_batch':
        require_login();

        $ids = $_POST['ids'] ?? [];
        $batch_action = $_POST['batch_action'] ?? '';
        if (!is_array($ids) || empty($ids)) json_response(['success' => false, 'error' => '请选择至少一项']);

        $categories = get_categories();

        if ($batch_action === 'delete') {
            $cat_ids_to_remove = $ids;
            $categories = array_values(array_filter($categories, fn($c) => !in_array($c['id'], $cat_ids_to_remove)));
            // 被删除分类下的站点设为未分类
            $sites = get_sites();
            foreach ($sites as &$site) {
                if (in_array($site['category_id'], $cat_ids_to_remove)) {
                    $site['category_id'] = '';
                }
            }
            save_sites($sites);
        } elseif ($batch_action === 'hide' || $batch_action === 'show') {
            $hide = ($batch_action === 'hide');
            foreach ($categories as &$cat) {
                if (in_array($cat['id'], $ids)) {
                    $cat['is_hidden'] = $hide;
                }
            }
        } else {
            json_response(['success' => false, 'error' => '未知操作']);
        }

        save_categories($categories);
        json_response(['success' => true, 'count' => count($ids)]);

    // ==================== 设置保存 ====================
    case 'settings_save':
        require_login();

        $settings = get_settings();

        $fields = ['site_name', 'site_description', 'site_keywords', 'footer_text',
                   'github_url', 'announcement', 'icp', 'beian_gongan', 'author_contact',
                   'footer_about', 'footer_links', 'footer_qq_group', 'footer_sponsor_desc',
                   'site_password',
                   'custom_css', 'custom_js'];

        foreach ($fields as $f) {
            if (isset($_POST[$f])) {
                $settings[$f] = trim($_POST[$f]);
            }
        }

        // show_category checkbox: unchecked = not in POST = false
        $settings['show_category'] = !empty($_POST['show_category']);
        $settings['site_password_enabled'] = !empty($_POST['site_password_enabled']);

        // 二维码图片处理：base64 上传
        $qr_fields = ['qr_qq', 'qr_alipay', 'qr_wechat'];
        $upload_dir = __DIR__ . '/uploads/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);

        foreach ($qr_fields as $qr) {
            // 移除标记
            if (!empty($_POST[$qr . '_remove'])) {
                // 删除旧文件
                if (!empty($settings[$qr]) && file_exists(__DIR__ . '/' . $settings[$qr])) {
                    @unlink(__DIR__ . '/' . $settings[$qr]);
                }
                $settings[$qr] = '';
                continue;
            }

            // base64 上传
            $b64_key = $qr . '_file_b64';
            if (!empty($_POST[$b64_key])) {
                $b64 = $_POST[$b64_key];
                // 解析 data:image/png;base64,xxxxx
                if (preg_match('/^data:image\/(png|jpe?g|gif|webp);base64,(.+)$/i', $b64, $m)) {
                    $ext = strtolower($m[1]);
                    if ($ext === 'jpeg') $ext = 'jpg';
                    $filename = $qr . '_' . time() . '.' . $ext;
                    $filepath = $upload_dir . $filename;
                    $img_data = base64_decode($m[2]);
                    if ($img_data && file_put_contents($filepath, $img_data, LOCK_EX)) {
                        // 删除旧文件
                        if (!empty($settings[$qr]) && file_exists(__DIR__ . '/' . $settings[$qr])) {
                            @unlink(__DIR__ . '/' . $settings[$qr]);
                        }
                        $settings[$qr] = 'uploads/' . $filename;
                    }
                }
            }
        }

        // 密码修改
        $new_pwd = $_POST['new_password'] ?? '';
        if ($new_pwd) {
            if (strlen($new_pwd) < 6) {
                json_response(['success' => false, 'error' => '密码长度至少 6 位']);
            }
            $settings['admin_password'] = password_hash($new_pwd, PASSWORD_DEFAULT);
        }

        save_settings($settings);
        json_response(['success' => true]);

    // ==================== 导出 ====================
    case 'export':
        require_login();

        $type = $_GET['type'] ?? 'all';

        $data = [];
        if ($type === 'all' || $type === 'sites') {
            $data['sites'] = get_sites();
        }
        if ($type === 'all' || $type === 'categories') {
            $data['categories'] = get_categories();
        }
        if ($type === 'all') {
            $data['settings'] = get_settings();
            // 不导出密码
            unset($data['settings']['admin_password']);
            $data['stats'] = get_stats();
            $data['export_time'] = date('Y-m-d H:i:s');
            $data['version'] = NAV_VERSION;
        }

        $filename = 'toolnav-export-' . date('Ymd-His') . '.json';
        header('Content-Type: application/json; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        exit;

    // ==================== 导入 ====================
    case 'import':
        require_login();

        if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
            json_response(['success' => false, 'error' => '文件上传失败']);
        }

        $content = file_get_contents($_FILES['file']['tmp_name']);
        $import_data = json_decode($content, true);

        if (!is_array($import_data)) {
            json_response(['success' => false, 'error' => '无效的 JSON 文件']);
        }

        $merge = !empty($_POST['merge']);
        $imported = [];

        // 导入站点
        if (isset($import_data['sites']) && is_array($import_data['sites'])) {
            $sites = $merge ? get_sites() : [];
            $existing_ids = array_column($sites, 'id');

            foreach ($import_data['sites'] as $site) {
                if ($merge && in_array($site['id'] ?? '', $existing_ids)) {
                    continue; // 跳过已存在的
                }
                if (!isset($site['id'])) {
                    $site['id'] = generate_id();
                }
                $sites[] = $site;
            }

            save_sites($sites);
            $imported[] = count($import_data['sites']) . ' 个站点';
        }

        // 导入分类
        if (isset($import_data['categories']) && is_array($import_data['categories'])) {
            $cats = $merge ? get_categories() : [];
            $existing_ids = array_column($cats, 'id');

            foreach ($import_data['categories'] as $cat) {
                if ($merge && in_array($cat['id'] ?? '', $existing_ids)) {
                    continue;
                }
                if (!isset($cat['id'])) {
                    $cat['id'] = 'cat-' . generate_id();
                }
                $cats[] = $cat;
            }

            save_categories($cats);
            $imported[] = count($import_data['categories']) . ' 个分类';
        }

        json_response([
            'success' => true,
            'message' => implode(', ', $imported)
        ]);

    default:
        json_response(['error' => '未知操作'], 404);
}
