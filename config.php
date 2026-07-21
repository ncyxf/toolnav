<?php
/**
 * NavSite - 轻量级导航网站
 * 核心配置文件 & 工具函数
 */

define('NAV_VERSION', '1.0.0');
define('DATA_DIR', __DIR__ . '/data/');
define('SITES_FILE', DATA_DIR . 'sites.json');
define('CATEGORIES_FILE', DATA_DIR . 'categories.json');
define('SETTINGS_FILE', DATA_DIR . 'settings.json');
define('STATS_FILE', DATA_DIR . 'stats.json');

// 启动 session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ==================== 数据读写 ====================

/**
 * 从 JSON 文件读取数据
 */
function json_read($file) {
    if (!file_exists($file)) return [];
    $content = file_get_contents($file);
    if ($content === false || $content === '') return [];
    $data = json_decode($content, true);
    return is_array($data) ? $data : [];
}

/**
 * 写入数据到 JSON 文件
 */
function json_write($file, $data) {
    $dir = dirname($file);
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    return file_put_contents($file, json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), LOCK_EX);
}

/**
 * 获取所有站点
 */
function get_sites() {
    return json_read(SITES_FILE);
}

/**
 * 保存所有站点
 */
function save_sites($sites) {
    return json_write(SITES_FILE, $sites);
}

/**
 * 获取所有分类
 */
function get_categories() {
    return json_read(CATEGORIES_FILE);
}

/**
 * 保存所有分类
 */
function save_categories($cats) {
    return json_write(CATEGORIES_FILE, $cats);
}

/**
 * 获取站点设置
 */
function get_settings() {
    $defaults = [
        'site_name' => 'ToolNav',
        'site_description' => '开发者工具与资源导航',
        'site_keywords' => '工具,导航,开发,资源,API',
        'footer_text' => '&copy; ' . date('Y') . ' ToolNav - 开发者工具导航',
        'admin_password' => password_hash('admin123', PASSWORD_DEFAULT),
        'github_url' => '',
        'start_date' => date('Y-m-d'),
        'custom_css' => '',
        'custom_js' => '',
        'icp' => '',
        'beian_gongan' => '',
        'author_contact' => '',
        'show_category' => true,
        'announcement' => '',
        'footer_about' => 'ToolNav 是一个轻量级开发者工具与资源导航站，致力于为用户提供稳定、快速的工具导航服务。',
        'footer_links' => '[]',
        'footer_qq_group' => '',
        'footer_sponsor_desc' => '你的支持是我们前行的动力',
        'qr_qq' => '',
        'qr_alipay' => '',
        'qr_wechat' => '',
        'site_password_enabled' => false,
        'site_password' => '',
    ];
    $saved = json_read(SETTINGS_FILE);
    return array_merge($defaults, $saved);
}

/**
 * 保存站点设置
 */
function save_settings($settings) {
    return json_write(SETTINGS_FILE, $settings);
}

/**
 * 获取统计数据
 */
function get_stats() {
    $defaults = [
        'total_visits' => 0,
        'total_clicks' => 0,
        'daily_visits' => [],
        'site_clicks' => [],
    ];
    $saved = json_read(STATS_FILE);
    return array_merge($defaults, $saved);
}

/**
 * 保存统计数据
 */
function save_stats($stats) {
    return json_write(STATS_FILE, $stats);
}

// ==================== 访问统计 ====================

/**
 * 记录一次页面访问
 */
function record_visit() {
    $stats = get_stats();
    $stats['total_visits']++;
    $today = date('Y-m-d');
    if (!isset($stats['daily_visits'][$today])) {
        $stats['daily_visits'][$today] = 0;
    }
    $stats['daily_visits'][$today]++;

    // 只保留最近 90 天的日访问数据
    $cutoff = date('Y-m-d', strtotime('-90 days'));
    foreach ($stats['daily_visits'] as $d => $c) {
        if ($d < $cutoff) unset($stats['daily_visits'][$d]);
    }

    save_stats($stats);
}

/**
 * 记录一次站点点击
 */
function record_click($site_id) {
    $stats = get_stats();
    $stats['total_clicks']++;
    if (!isset($stats['site_clicks'][$site_id])) {
        $stats['site_clicks'][$site_id] = 0;
    }
    $stats['site_clicks'][$site_id]++;
    save_stats($stats);

    // 同步更新 sites.json 中的 click_count
    $sites = get_sites();
    foreach ($sites as &$site) {
        if ($site['id'] === $site_id) {
            if (!isset($site['click_count'])) $site['click_count'] = 0;
            $site['click_count']++;
            break;
        }
    }
    save_sites($sites);
}

// ==================== 认证 ====================

function is_logged_in() {
    return isset($_SESSION['nav_logged_in']) && $_SESSION['nav_logged_in'] === true;
}

function do_login($password) {
    $settings = get_settings();
    if (password_verify($password, $settings['admin_password'])) {
        $_SESSION['nav_logged_in'] = true;
        return true;
    }
    return false;
}

function do_logout() {
    unset($_SESSION['nav_logged_in']);
}

function require_login() {
    if (!is_logged_in()) {
        if (is_ajax()) {
            json_response(['error' => '未登录'], 401);
        } else {
            header('Location: admin.php?page=login');
        }
        exit;
    }
}

// ==================== 工具函数 ====================

function json_response($data, $code = 200) {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function is_ajax() {
    return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
           strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

function generate_id() {
    return substr(md5(uniqid(mt_rand(), true)), 0, 8);
}

function e($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

/**
 * 获取网站图标 URL
 * 优先使用自定义 icon，否则返回空（前端用首字母头像代替）
 */
function get_icon_url($site) {
    if (!empty($site['icon'])) {
        return $site['icon'];
    }
    return '';
}

/**
 * 初始化默认数据（首次运行）
 */
function init_default_data() {
    if (!file_exists(CATEGORIES_FILE)) {
        $default_cats = [
            ['id' => 'dev-tools', 'name' => '开发工具', 'icon' => 'ri-code-s-slash-line', 'sort' => 1],
            ['id' => 'online-tools', 'name' => '在线工具', 'icon' => 'ri-tools-line', 'sort' => 2],
            ['id' => 'design', 'name' => '设计资源', 'icon' => 'ri-palette-line', 'sort' => 3],
            ['id' => 'docs', 'name' => '文档教程', 'icon' => 'ri-book-open-line', 'sort' => 4],
            ['id' => 'ai-tools', 'name' => 'AI 工具', 'icon' => 'ri-robot-2-line', 'sort' => 5],
            ['id' => 'hosting', 'name' => '云服务', 'icon' => 'ri-cloud-line', 'sort' => 6],
        ];
        save_categories($default_cats);
    }

    if (!file_exists(SITES_FILE)) {
        $default_sites = [
            ['id' => generate_id(), 'title' => 'GitHub', 'url' => 'https://github.com', 'description' => '全球最大的代码托管平台，开源项目聚集地', 'icon' => '', 'category_id' => 'dev-tools', 'click_count' => 0, 'is_top' => true, 'sort' => 1, 'created_at' => date('Y-m-d H:i:s')],
            ['id' => generate_id(), 'title' => 'Stack Overflow', 'url' => 'https://stackoverflow.com', 'description' => '全球最大的程序员问答社区', 'icon' => '', 'category_id' => 'dev-tools', 'click_count' => 0, 'is_top' => false, 'sort' => 2, 'created_at' => date('Y-m-d H:i:s')],
            ['id' => generate_id(), 'title' => 'MDN Web Docs', 'url' => 'https://developer.mozilla.org', 'description' => 'Mozilla 官方 Web 开发文档，最权威的 Web 技术参考', 'icon' => '', 'category_id' => 'docs', 'click_count' => 0, 'is_top' => true, 'sort' => 3, 'created_at' => date('Y-m-d H:i:s')],
            ['id' => generate_id(), 'title' => 'Can I Use', 'url' => 'https://caniuse.com', 'description' => '查询浏览器对 Web 技术的支持情况', 'icon' => '', 'category_id' => 'dev-tools', 'click_count' => 0, 'is_top' => false, 'sort' => 4, 'created_at' => date('Y-m-d H:i:s')],
            ['id' => generate_id(), 'title' => 'JSON 格式化', 'url' => 'https://jsonformatter.org', 'description' => '在线 JSON 格式化、验证和压缩工具', 'icon' => '', 'category_id' => 'online-tools', 'click_count' => 0, 'is_top' => false, 'sort' => 5, 'created_at' => date('Y-m-d H:i:s')],
            ['id' => generate_id(), 'title' => 'RegExr', 'url' => 'https://regexr.com', 'description' => '在线正则表达式测试和学习工具', 'icon' => '', 'category_id' => 'online-tools', 'click_count' => 0, 'is_top' => false, 'sort' => 6, 'created_at' => date('Y-m-d H:i:s')],
            ['id' => generate_id(), 'title' => 'Figma', 'url' => 'https://www.figma.com', 'description' => '协作式界面设计工具，支持实时多人编辑', 'icon' => '', 'category_id' => 'design', 'click_count' => 0, 'is_top' => true, 'sort' => 7, 'created_at' => date('Y-m-d H:i:s')],
            ['id' => generate_id(), 'title' => 'Dribbble', 'url' => 'https://dribbble.com', 'description' => '设计师社区，展示优秀的 UI/UX 设计作品', 'icon' => '', 'category_id' => 'design', 'click_count' => 0, 'is_top' => false, 'sort' => 8, 'created_at' => date('Y-m-d H:i:s')],
            ['id' => generate_id(), 'title' => 'ChatGPT', 'url' => 'https://chat.openai.com', 'description' => 'OpenAI 开发的 AI 对话助手', 'icon' => '', 'category_id' => 'ai-tools', 'click_count' => 0, 'is_top' => true, 'sort' => 9, 'created_at' => date('Y-m-d H:i:s')],
            ['id' => generate_id(), 'title' => 'Claude', 'url' => 'https://claude.ai', 'description' => 'Anthropic 开发的 AI 助手，擅长长文分析和编程', 'icon' => '', 'category_id' => 'ai-tools', 'click_count' => 0, 'is_top' => false, 'sort' => 10, 'created_at' => date('Y-m-d H:i:s')],
            ['id' => generate_id(), 'title' => 'Vercel', 'url' => 'https://vercel.com', 'description' => '前端项目部署平台，支持 Next.js 等框架', 'icon' => '', 'category_id' => 'hosting', 'click_count' => 0, 'is_top' => false, 'sort' => 11, 'created_at' => date('Y-m-d H:i:s')],
            ['id' => generate_id(), 'title' => 'Cloudflare', 'url' => 'https://www.cloudflare.com', 'description' => 'CDN、DNS 和 DDoS 防护服务', 'icon' => '', 'category_id' => 'hosting', 'click_count' => 0, 'is_top' => false, 'sort' => 12, 'created_at' => date('Y-m-d H:i:s')],
            ['id' => generate_id(), 'title' => 'Tailwind CSS', 'url' => 'https://tailwindcss.com', 'description' => '实用优先的 CSS 框架，快速构建现代界面', 'icon' => '', 'category_id' => 'dev-tools', 'click_count' => 0, 'is_top' => false, 'sort' => 13, 'created_at' => date('Y-m-d H:i:s')],
            ['id' => generate_id(), 'title' => 'CodePen', 'url' => 'https://codepen.io', 'description' => '在线前端代码编辑器和社区，实时预览 HTML/CSS/JS', 'icon' => '', 'category_id' => 'online-tools', 'click_count' => 0, 'is_top' => false, 'sort' => 14, 'created_at' => date('Y-m-d H:i:s')],
            ['id' => generate_id(), 'title' => 'TinyPNG', 'url' => 'https://tinypng.com', 'description' => '智能 PNG 和 JPEG 图片压缩工具', 'icon' => '', 'category_id' => 'online-tools', 'click_count' => 0, 'is_top' => false, 'sort' => 15, 'created_at' => date('Y-m-d H:i:s')],
            ['id' => generate_id(), 'title' => 'Unsplash', 'url' => 'https://unsplash.com', 'description' => '免费高质量图片素材库', 'icon' => '', 'category_id' => 'design', 'click_count' => 0, 'is_top' => false, 'sort' => 16, 'created_at' => date('Y-m-d H:i:s')],
        ];
        save_sites($default_sites);
    }

    if (!file_exists(SETTINGS_FILE)) {
        save_settings(get_settings());
    }

    if (!file_exists(STATS_FILE)) {
        save_stats(['total_visits' => 0, 'total_clicks' => 0, 'daily_visits' => [], 'site_clicks' => []]);
    }
}
