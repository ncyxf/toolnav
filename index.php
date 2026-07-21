<?php
require_once __DIR__ . '/config.php';
init_default_data();
record_visit();

$settings = get_settings();

// ========== 站点密码保护 ==========
if (!empty($settings['site_password_enabled']) && !empty($settings['site_password'])) {
    // 检查是否提交了密码
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['site_pwd'])) {
        if ($_POST['site_pwd'] === $settings['site_password']) {
            $_SESSION['site_access_granted'] = true;
        } else {
            $pwd_error = '密码错误，请重新输入';
        }
    }
    // 检查是否已授权
    if (empty($_SESSION['site_access_granted'])) {
        ?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($settings['site_name']) ?> - 需要验证</title>
    <link href="assets/css/remixicon.css" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { min-height:100vh; display:flex; align-items:center; justify-content:center; background:linear-gradient(160deg,#1677ff 0%,#0958d9 60%,#003eb3 100%); font-family:-apple-system,BlinkMacSystemFont,"Segoe UI","PingFang SC","Hiragino Sans GB","Microsoft YaHei",sans-serif; }
        .pwd-box { background:#fff; border-radius:16px; padding:48px 40px; width:380px; max-width:90%; text-align:center; box-shadow:0 20px 60px rgba(0,0,0,0.2); }
        .pwd-box i { font-size:3rem; color:#1677ff; margin-bottom:16px; display:block; }
        .pwd-box h2 { font-size:1.4rem; color:#1f1f1f; margin-bottom:8px; }
        .pwd-box p { font-size:0.88rem; color:#8c8c8c; margin-bottom:24px; }
        .pwd-box input { width:100%; height:48px; padding:0 16px; border:1px solid #e8e8e8; border-radius:10px; font-size:1rem; outline:none; transition:border-color 0.2s; }
        .pwd-box input:focus { border-color:#1677ff; box-shadow:0 0 0 3px rgba(22,119,255,0.1); }
        .pwd-box button { width:100%; height:48px; margin-top:16px; background:linear-gradient(135deg,#1677ff,#0958d9); color:#fff; border:none; border-radius:10px; font-size:1rem; font-weight:600; cursor:pointer; transition:opacity 0.2s; }
        .pwd-box button:hover { opacity:0.9; }
        .pwd-error { color:#ef4444; font-size:0.85rem; margin-top:12px; }
    </style>
</head>
<body>
    <div class="pwd-box">
        <i class="ri-lock-2-line"></i>
        <h2><?= e($settings['site_name']) ?></h2>
        <p>本站已启用访问密码保护，请输入密码继续</p>
        <form method="POST">
            <input type="password" name="site_pwd" placeholder="请输入访问密码" autofocus required>
            <button type="submit"><i class="ri-key-2-line"></i> 验证访问</button>
            <?php if (!empty($pwd_error)): ?>
            <p class="pwd-error"><i class="ri-error-warning-line"></i> <?= e($pwd_error) ?></p>
            <?php endif; ?>
        </form>
    </div>
</body>
</html>
        <?php
        exit;
    }
}
// ========== 密码保护结束 ==========

$sites = get_sites();
$categories = get_categories();
$stats = get_stats();

// 构建分类名称查找表
$cat_map = [];
foreach ($categories as $c) { $cat_map[$c['id']] = $c['name']; }

// 过滤隐藏的站点和分类
$hidden_cats = array_filter($categories, fn($c) => !empty($c['is_hidden']));
$hidden_cat_ids = array_column($hidden_cats, 'id');
$sites = array_values(array_filter($sites, fn($s) => empty($s['is_hidden']) && !in_array($s['category_id'], $hidden_cat_ids)));
$categories = array_values(array_filter($categories, fn($c) => empty($c['is_hidden'])));

usort($sites, fn($a, $b) => ($b['click_count'] ?? 0) - ($a['click_count'] ?? 0));

$site_count = count($sites);
$today = date('Y-m-d');
$today_clicks = $stats['daily_visits'][$today] ?? 0;
$show_cat = !empty($settings['show_category']);

// 页脚数据准备
$footer_links_raw = $settings['footer_links'] ?? '[]';
$footer_links = json_decode($footer_links_raw, true);
if (!is_array($footer_links)) $footer_links = [];

$running_days = 0;
if (!empty($settings['start_date'])) {
    $start = strtotime($settings['start_date']);
    if ($start) {
        $running_days = max(1, floor((time() - $start) / 86400));
    }
}
$total_clicks = $stats['total_clicks'] ?? 0;
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($settings['site_name']) ?> - <?= e($settings['site_description']) ?></title>
    <meta name="description" content="<?= e($settings['site_description']) ?>">
    <meta name="keywords" content="<?= e($settings['site_keywords']) ?>">
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <link rel="icon" type="image/png" sizes="32x32" href="favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="favicon-16x16.png">
    <link href="assets/css/remixicon.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <?php if ($settings['custom_css']): ?>
    <style><?= $settings['custom_css'] ?></style>
    <?php endif; ?>
</head>
<body>
    <!-- 横幅头部 -->
    <div class="banner">
        <div class="banner-nav">
            <a href="index.php">首页</a>
            <a href="admin.php">登录</a>
        </div>
        <div class="banner-center">
            <h1><?= e($settings['site_name']) ?></h1>
            <p class="subtitle"><?= e($settings['site_description']) ?></p>
            <p class="stats">
                共收录了 <strong><?= $site_count ?></strong> 个站点
                &middot;
                今日访问 <strong><?= $today_clicks ?></strong> 次
            </p>
            <div class="search-wrap">
                <input type="text" id="searchInput" placeholder="搜索工具或资源..." autocomplete="off">
                <button class="search-btn" id="searchBtn"><i class="ri-search-line"></i></button>
            </div>
        </div>
    </div>

    <?php if (!empty($settings['announcement'])): ?>
    <div style="background:#fffbe6;color:#ad6800;text-align:center;padding:8px;font-size:0.85rem;border-bottom:1px solid #ffe58f;">
        <i class="ri-megaphone-line"></i> <?= e($settings['announcement']) ?>
    </div>
    <?php endif; ?>

    <!-- 主内容 -->
    <div class="main-wrap">
        <div class="https-notice">拒绝流量劫持，全面使用 HTTPS！</div>
        <div class="card-grid" id="cardGrid">
            <?php foreach ($sites as $site):
                $cat_name = $cat_map[$site['category_id']] ?? '';
            ?>
            <a href="api.php?action=click&id=<?= e($site['id']) ?>" target="_blank" rel="noopener"
               class="card"
               data-title="<?= e($site['title']) ?>"
               data-desc="<?= e($site['description']) ?>"
               data-cat="<?= e($cat_name) ?>">
                <div class="card-badge">点击：<?= number_format($site['click_count'] ?? 0) ?></div>
                <div class="card-title"><?= e($site['title']) ?></div>
                <div class="card-desc"><?= e($site['description']) ?></div>
                <?php if ($show_cat && $cat_name): ?>
                <div class="card-cat"><i class="ri-folder-line"></i> <?= e($cat_name) ?></div>
                <?php endif; ?>
            </a>
            <?php endforeach; ?>
        </div>
        <div class="empty-state" id="emptyState" style="display:none">
            <i class="ri-search-eye-line"></i>
            <p>没有找到匹配的结果</p>
        </div>
    </div>

    <!-- 三栏页脚 -->
    <footer class="site-footer">
        <div class="footer-main">
            <div class="footer-cols">
                <!-- 关于 -->
                <div class="footer-col">
                    <h4>关于 <?= e($settings['site_name']) ?></h4>
                    <p><?= e($settings['footer_about'] ?? '') ?></p>
                    <?php if (!empty($settings['author_contact'])): ?>
                    <p class="footer-email">反馈或建议请联系：<strong><?= e($settings['author_contact']) ?></strong></p>
                    <?php endif; ?>
                    <div class="footer-stats">
                        <p>自上线以来已累计提供 <strong><?= number_format($total_clicks) ?></strong> 次点击服务</p>
                        <p>累计点击：<?= number_format($total_clicks) ?> 次 &middot; 稳定运行：<?= $running_days ?> 天</p>
                    </div>
                </div>
                <!-- 友情链接 -->
                <div class="footer-col">
                    <h4>友情链接</h4>
                    <?php if (!empty($footer_links)): ?>
                    <ul class="footer-link-list">
                        <?php foreach ($footer_links as $fl): ?>
                        <li><a href="<?= e($fl['url'] ?? '#') ?>" target="_blank" rel="noopener"><?= e($fl['name'] ?? '') ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                    <?php else: ?>
                    <p class="footer-hint">暂无友链，可在后台设置中添加</p>
                    <?php endif; ?>
                </div>
                <!-- 赞助 -->
                <div class="footer-col">
                    <h4>赞助我们</h4>
                    <p><?= e($settings['footer_sponsor_desc'] ?? '你的支持是我们前行的动力') ?></p>
                    <?php if (!empty($settings['footer_qq_group'])): ?>
                    <p class="footer-qq">交流Q群：<strong><?= e($settings['footer_qq_group']) ?></strong></p>
                    <?php endif; ?>
                    <?php
                    $has_qr = !empty($settings['qr_qq']) || !empty($settings['qr_alipay']) || !empty($settings['qr_wechat']);
                    if ($has_qr):
                    ?>
                    <div class="footer-pay-btns">
                        <?php if (!empty($settings['qr_wechat'])): ?>
                        <span class="pay-btn" data-qr="wechat"><i class="ri-wechat-pay-line"></i> 微信</span>
                        <?php endif; ?>
                        <?php if (!empty($settings['qr_alipay'])): ?>
                        <span class="pay-btn" data-qr="alipay"><i class="ri-alipay-line"></i> 支付宝</span>
                        <?php endif; ?>
                        <?php if (!empty($settings['qr_qq'])): ?>
                        <span class="pay-btn" data-qr="qq"><i class="ri-qq-line"></i> QQ</span>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <!-- 底栏 -->
        <div class="footer-bottom">
            <div class="footer-bottom-inner">
                <span>&copy;<?= date('Y') ?> <?= e($settings['site_name']) ?></span>
                <?php if (!empty($settings['icp'])): ?>
                <span class="filing-sep">|</span>
                <a href="https://beian.miit.gov.cn/" target="_blank" rel="noopener"><?= e($settings['icp']) ?></a>
                <?php endif; ?>
                <?php if (!empty($settings['beian_gongan'])): ?>
                <span class="filing-sep">|</span>
                <a href="https://www.beian.gov.cn/" target="_blank" rel="noopener"><i class="ri-shield-check-line"></i> <?= e($settings['beian_gongan']) ?></a>
                <?php endif; ?>
            </div>
        </div>
    </footer>

    <!-- 二维码弹窗 -->
    <div class="qr-modal-overlay" id="qrModal">
        <div class="qr-modal">
            <button class="qr-close" id="qrClose"><i class="ri-close-line"></i></button>
            <h3 id="qrTitle">赞助我们</h3>
            <p id="qrDesc">扫码献出你的爱心</p>
            <img id="qrImage" src="" alt="收款码">
        </div>
    </div>

    <script>
    window.QR_DATA = {
        wechat: { name: '微信收款码', qr: <?= json_encode($settings['qr_wechat'] ?? '') ?> },
        alipay: { name: '支付宝收款码', qr: <?= json_encode($settings['qr_alipay'] ?? '') ?> },
        qq: { name: 'QQ钱包收款码', qr: <?= json_encode($settings['qr_qq'] ?? '') ?> }
    };
    </script>
    <script src="assets/js/app.js"></script>
    <?php if ($settings['custom_js']): ?>
    <script><?= $settings['custom_js'] ?></script>
    <?php endif; ?>
</body>
</html>
