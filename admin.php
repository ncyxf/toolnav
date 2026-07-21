<?php
require_once __DIR__ . '/config.php';
init_default_data();

$page = $_GET['page'] ?? '';
$settings = get_settings();

// 处理登出
if ($page === 'logout') {
    do_logout();
    header('Location: admin.php?page=login');
    exit;
}

// 处理登录
if ($page === 'login') {
    $error = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $pwd = $_POST['password'] ?? '';
        if (do_login($pwd)) {
            header('Location: admin.php');
            exit;
        } else {
            $error = '密码错误';
        }
    }
    ?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>登录 - <?= e($settings['site_name']) ?> 管理后台</title>
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <link rel="icon" type="image/png" sizes="32x32" href="favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="favicon-16x16.png">
    <link href="assets/css/remixicon.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/admin.css" rel="stylesheet">
</head>
<body>
<div class="login-page">
    <div class="login-box">
        <div class="login-logo">
            <i class="ri-compass-3-line"></i>
            <h1><?= e($settings['site_name']) ?></h1>
            <p>管理后台</p>
        </div>
        <form method="POST" class="login-form">
            <?php if ($error): ?>
            <div class="alert alert-danger"><i class="ri-error-warning-line"></i> <?= e($error) ?></div>
            <?php endif; ?>
            <div class="form-group">
                <label>管理密码</label>
                <input type="password" name="password" placeholder="请输入管理密码" autofocus required>
            </div>
            <button type="submit" class="btn btn-primary btn-block">
                <i class="ri-login-box-line"></i> 登录
            </button>
        </form>
        <p class="login-hint">默认密码：admin123（登录后台后可修改）</p>
        <a href="index.php" class="login-back"><i class="ri-arrow-left-line"></i> 返回首页</a>
    </div>
</div>
</body>
</html>
    <?php
    exit;
}

// 需要登录
require_login();

// 获取数据
$sites = get_sites();
$categories = get_categories();
$stats = get_stats();

$activePage = $page ?: 'dashboard';
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>管理后台 - <?= e($settings['site_name']) ?></title>
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <link rel="icon" type="image/png" sizes="32x32" href="favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="favicon-16x16.png">
    <link href="assets/css/remixicon.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/admin.css" rel="stylesheet">
</head>
<body>
<div class="admin-layout">
    <!-- 侧边栏 -->
    <aside class="admin-sidebar">
        <div class="admin-sidebar-header">
            <i class="ri-compass-3-line"></i>
            <span><?= e($settings['site_name']) ?></span>
        </div>
        <nav class="admin-nav">
            <a href="admin.php" class="admin-nav-link <?= $activePage === 'dashboard' ? 'active' : '' ?>">
                <i class="ri-dashboard-line"></i> 仪表盘
            </a>
            <a href="admin.php?page=sites" class="admin-nav-link <?= $activePage === 'sites' ? 'active' : '' ?>">
                <i class="ri-links-line"></i> 站点管理
            </a>
            <a href="admin.php?page=categories" class="admin-nav-link <?= $activePage === 'categories' ? 'active' : '' ?>">
                <i class="ri-folder-line"></i> 分类管理
            </a>
            <a href="admin.php?page=settings" class="admin-nav-link <?= $activePage === 'settings' ? 'active' : '' ?>">
                <i class="ri-settings-3-line"></i> 站点设置
            </a>
            <a href="admin.php?page=io" class="admin-nav-link <?= $activePage === 'io' ? 'active' : '' ?>">
                <i class="ri-file-transfer-line"></i> 导入导出
            </a>
            <div class="admin-nav-divider"></div>
            <a href="index.php" class="admin-nav-link" target="_blank">
                <i class="ri-external-link-line"></i> 查看前台
            </a>
            <a href="admin.php?page=logout" class="admin-nav-link">
                <i class="ri-logout-box-line"></i> 退出登录
            </a>
        </nav>
    </aside>

    <!-- 主内容 -->
    <div class="admin-main">
        <header class="admin-header">
            <h1>
                <?php
                $titles = ['dashboard' => '仪表盘', 'sites' => '站点管理', 'categories' => '分类管理', 'settings' => '站点设置', 'io' => '导入导出'];
                echo $titles[$activePage] ?? '管理后台';
                ?>
            </h1>
            <button class="admin-mobile-menu" id="adminMobileMenu"><i class="ri-menu-line"></i></button>
        </header>

        <div class="admin-content">
            <?php if ($activePage === 'dashboard'): ?>
            <!-- ====== 仪表盘 ====== -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-card-icon" style="--c: #6366f1"><i class="ri-global-line"></i></div>
                    <div class="stat-card-info">
                        <span>收录站点</span>
                        <strong><?= count($sites) ?></strong>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-card-icon" style="--c: #22c55e"><i class="ri-folder-line"></i></div>
                    <div class="stat-card-info">
                        <span>分类数量</span>
                        <strong><?= count($categories) ?></strong>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-card-icon" style="--c: #f59e0b"><i class="ri-eye-line"></i></div>
                    <div class="stat-card-info">
                        <span>总访问量</span>
                        <strong><?= number_format($stats['total_visits']) ?></strong>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-card-icon" style="--c: #22d3ee"><i class="ri-cursor-line"></i></div>
                    <div class="stat-card-info">
                        <span>总点击量</span>
                        <strong><?= number_format($stats['total_clicks']) ?></strong>
                    </div>
                </div>
            </div>

            <!-- 最近 7 天访问趋势 -->
            <div class="panel">
                <div class="panel-header">
                    <h2>最近 7 天访问趋势</h2>
                </div>
                <div class="panel-body">
                    <div class="chart-container">
                        <?php
                        $chart_data = [];
                        $max_visits = 1;
                        for ($i = 6; $i >= 0; $i--) {
                            $d = date('Y-m-d', strtotime("-{$i} days"));
                            $v = $stats['daily_visits'][$d] ?? 0;
                            $chart_data[] = ['date' => $d, 'visits' => $v];
                            $max_visits = max($max_visits, $v);
                        }
                        ?>
                        <div class="bar-chart">
                            <?php foreach ($chart_data as $d): ?>
                            <div class="bar-item">
                                <div class="bar-value"><?= $d['visits'] ?></div>
                                <div class="bar-fill" style="height: <?= max(2, ($d['visits'] / $max_visits) * 120) ?>px"></div>
                                <div class="bar-label"><?= date('m/d', strtotime($d['date'])) ?></div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 热门站点 -->
            <div class="panel">
                <div class="panel-header">
                    <h2>热门站点 TOP 10</h2>
                </div>
                <div class="panel-body">
                    <table class="data-table">
                        <thead>
                            <tr><th>#</th><th>站点名称</th><th>分类</th><th>点击量</th></tr>
                        </thead>
                        <tbody>
                            <?php
                            $sorted_sites = $sites;
                            usort($sorted_sites, fn($a, $b) => ($b['click_count'] ?? 0) - ($a['click_count'] ?? 0));
                            $rank = 0;
                            foreach (array_slice($sorted_sites, 0, 10) as $s):
                                $rank++;
                                $cat_name = '';
                                foreach ($categories as $c) { if ($c['id'] === $s['category_id']) { $cat_name = $c['name']; break; } }
                            ?>
                            <tr>
                                <td><span class="rank-badge rank-<?= min($rank, 4) ?>"><?= $rank ?></span></td>
                                <td>
                                    <a href="<?= e($s['url']) ?>" target="_blank" class="site-link">
                                        <?= e($s['title']) ?>
                                        <i class="ri-external-link-line"></i>
                                    </a>
                                </td>
                                <td><span class="tag"><?= e($cat_name) ?></span></td>
                                <td><strong><?= number_format($s['click_count'] ?? 0) ?></strong></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <?php elseif ($activePage === 'sites'): ?>
            <!-- ====== 站点管理 ====== -->
            <div class="panel">
                <div class="panel-header">
                    <h2>站点列表 (<?= count($sites) ?>)</h2>
                    <button class="btn btn-primary btn-sm" onclick="showSiteForm()">
                        <i class="ri-add-line"></i> 添加站点
                    </button>
                </div>
                <div class="panel-body">
                    <!-- 添加/编辑表单（默认隐藏） -->
                    <div class="inline-form" id="siteForm" style="display:none">
                        <h3 id="siteFormTitle">添加站点</h3>
                        <input type="hidden" id="siteId">
                        <div class="form-row">
                            <div class="form-group flex-1">
                                <label>站点名称 *</label>
                                <input type="text" id="siteTitle" placeholder="如 GitHub" required>
                            </div>
                            <div class="form-group flex-1">
                                <label>网址 *</label>
                                <input type="url" id="siteUrl" placeholder="https://..." required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>描述</label>
                            <input type="text" id="siteDesc" placeholder="简短描述该站点的用途">
                        </div>
                        <div class="form-row">
                            <div class="form-group flex-1">
                                <label>分类</label>
                                <select id="siteCat">
                                    <?php foreach ($categories as $c): ?>
                                    <option value="<?= e($c['id']) ?>"><?= e($c['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group flex-1">
                                <label>自定义图标 URL（可选）</label>
                                <input type="url" id="siteIcon" placeholder="留空自动获取 favicon">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="checkbox-label">
                                    <input type="checkbox" id="siteIsTop"> 置顶推荐
                                </label>
                            </div>
                            <div class="form-group flex-1">
                                <label>排序值（越小越靠前）</label>
                                <input type="number" id="siteSort" value="0" min="0">
                            </div>
                        </div>
                        <div class="form-actions">
                            <button class="btn btn-primary" onclick="saveSite()">
                                <i class="ri-save-line"></i> 保存
                            </button>
                            <button class="btn btn-ghost" onclick="hideSiteForm()">取消</button>
                        </div>
                    </div>

                    <!-- 批量操作栏 -->
                    <div class="batch-bar" id="siteBatchBar">
                        <span class="batch-count">已选 <strong id="siteSelectedCount">0</strong> 项</span>
                        <button class="btn btn-outline btn-sm" onclick="batchSiteAction('show')"><i class="ri-eye-line"></i> 批量显示</button>
                        <button class="btn btn-outline btn-sm" onclick="batchSiteAction('hide')"><i class="ri-eye-off-line"></i> 批量隐藏</button>
                        <button class="btn btn-outline btn-sm btn-danger" onclick="batchSiteAction('delete')"><i class="ri-delete-bin-line"></i> 批量删除</button>
                    </div>

                    <!-- 列表 -->
                    <div class="table-responsive">
                        <table class="data-table" id="siteTable">
                            <thead>
                                <tr>
                                    <th style="width:36px"><label class="cb-wrap"><input type="checkbox" id="siteSelectAll"></label></th>
                                    <th>排序</th><th>名称</th><th>分类</th><th>置顶</th><th>状态</th><th>点击</th><th>操作</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($sites as $s):
                                    $cat_name = '';
                                    foreach ($categories as $c) { if ($c['id'] === $s['category_id']) { $cat_name = $c['name']; break; } }
                                    $hidden = !empty($s['is_hidden']);
                                ?>
                                <tr data-id="<?= e($s['id']) ?>" class="<?= $hidden ? 'row-hidden' : '' ?>">
                                    <td><label class="cb-wrap"><input type="checkbox" class="site-cb" value="<?= e($s['id']) ?>"></label></td>
                                    <td><?= $s['sort'] ?? 0 ?></td>
                                    <td>
                                        <strong><?= e($s['title']) ?></strong>
                                        <br><small class="text-muted"><?= e(mb_substr($s['description'] ?? '', 0, 40)) ?></small>
                                    </td>
                                    <td><span class="tag"><?= e($cat_name) ?></span></td>
                                    <td><?= !empty($s['is_top']) ? '<span class="badge badge-success">是</span>' : '-' ?></td>
                                    <td>
                                        <?php if ($hidden): ?>
                                            <span class="badge badge-muted">已隐藏</span>
                                        <?php else: ?>
                                            <span class="badge badge-visible">显示中</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= number_format($s['click_count'] ?? 0) ?></td>
                                    <td>
                                        <div class="action-btns">
                                            <button class="btn btn-ghost btn-xs" onclick="toggleSiteHidden('<?= e($s['id']) ?>', <?= $hidden ? 0 : 1 ?>)" title="<?= $hidden ? '显示' : '隐藏' ?>">
                                                <i class="ri-eye<?= $hidden ? '' : '-off' ?>-line"></i>
                                            </button>
                                            <button class="btn btn-ghost btn-xs" onclick="editSite('<?= e($s['id']) ?>')" title="编辑">
                                                <i class="ri-edit-line"></i>
                                            </button>
                                            <button class="btn btn-ghost btn-xs btn-danger" onclick="deleteSite('<?= e($s['id']) ?>')" title="删除">
                                                <i class="ri-delete-bin-line"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <?php elseif ($activePage === 'categories'): ?>
            <!-- ====== 分类管理 ====== -->
            <div class="panel">
                <div class="panel-header">
                    <h2>分类列表 (<?= count($categories) ?>)</h2>
                    <button class="btn btn-primary btn-sm" onclick="showCatForm()">
                        <i class="ri-add-line"></i> 添加分类
                    </button>
                </div>
                <div class="panel-body">
                    <div class="inline-form" id="catForm" style="display:none">
                        <h3 id="catFormTitle">添加分类</h3>
                        <input type="hidden" id="catId">
                        <div class="form-row">
                            <div class="form-group flex-1">
                                <label>分类名称 *</label>
                                <input type="text" id="catName" placeholder="如 开发工具" required>
                            </div>
                            <div class="form-group flex-1">
                                <label>分类 ID（仅创建时可设置）</label>
                                <input type="text" id="catSlug" placeholder="如 dev-tools（英文短横线）">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group flex-1">
                                <label>图标类名（RemixIcon）</label>
                                <input type="text" id="catIcon" placeholder="如 ri-code-s-slash-line" value="ri-folder-line">
                                <small class="text-muted">
                                    <a href="https://remixicon.com/" target="_blank" style="color:var(--primary)">RemixIcon 图标库</a>
                                </small>
                            </div>
                            <div class="form-group" style="max-width:120px">
                                <label>排序值</label>
                                <input type="number" id="catSort" value="0" min="0">
                            </div>
                        </div>
                        <div class="form-actions">
                            <button class="btn btn-primary" onclick="saveCat()">
                                <i class="ri-save-line"></i> 保存
                            </button>
                            <button class="btn btn-ghost" onclick="hideCatForm()">取消</button>
                        </div>
                    </div>

                    <!-- 批量操作栏 -->
                    <div class="batch-bar" id="catBatchBar">
                        <span class="batch-count">已选 <strong id="catSelectedCount">0</strong> 项</span>
                        <button class="btn btn-outline btn-sm" onclick="batchCatAction('show')"><i class="ri-eye-line"></i> 批量显示</button>
                        <button class="btn btn-outline btn-sm" onclick="batchCatAction('hide')"><i class="ri-eye-off-line"></i> 批量隐藏</button>
                        <button class="btn btn-outline btn-sm btn-danger" onclick="batchCatAction('delete')"><i class="ri-delete-bin-line"></i> 批量删除</button>
                    </div>

                    <div class="table-responsive">
                        <table class="data-table" id="catTable">
                            <thead>
                                <tr>
                                    <th style="width:36px"><label class="cb-wrap"><input type="checkbox" id="catSelectAll"></label></th>
                                    <th>排序</th><th>名称</th><th>ID</th><th>图标</th><th>状态</th><th>站点数</th><th>操作</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($categories as $c):
                                    $cnt = count(array_filter($sites, fn($s) => $s['category_id'] === $c['id']));
                                    $hidden = !empty($c['is_hidden']);
                                ?>
                                <tr data-id="<?= e($c['id']) ?>" class="<?= $hidden ? 'row-hidden' : '' ?>">
                                    <td><label class="cb-wrap"><input type="checkbox" class="cat-cb" value="<?= e($c['id']) ?>"></label></td>
                                    <td><?= $c['sort'] ?? 0 ?></td>
                                    <td><strong><?= e($c['name']) ?></strong></td>
                                    <td><code><?= e($c['id']) ?></code></td>
                                    <td><i class="<?= e($c['icon'] ?? 'ri-folder-line') ?>"></i></td>
                                    <td>
                                        <?php if ($hidden): ?>
                                            <span class="badge badge-muted">已隐藏</span>
                                        <?php else: ?>
                                            <span class="badge badge-visible">显示中</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= $cnt ?></td>
                                    <td>
                                        <div class="action-btns">
                                            <button class="btn btn-ghost btn-xs" onclick="toggleCatHidden('<?= e($c['id']) ?>', <?= $hidden ? 0 : 1 ?>)" title="<?= $hidden ? '显示' : '隐藏' ?>">
                                                <i class="ri-eye<?= $hidden ? '' : '-off' ?>-line"></i>
                                            </button>
                                            <button class="btn btn-ghost btn-xs" onclick="editCat('<?= e($c['id']) ?>')" title="编辑">
                                                <i class="ri-edit-line"></i>
                                            </button>
                                            <button class="btn btn-ghost btn-xs btn-danger" onclick="deleteCat('<?= e($c['id']) ?>')" title="删除">
                                                <i class="ri-delete-bin-line"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <?php elseif ($activePage === 'settings'): ?>
            <!-- ====== 站点设置 ====== -->
            <div class="panel">
                <div class="panel-body">
                    <form id="settingsForm" class="settings-form" enctype="multipart/form-data">
                        <div class="form-group">
                            <label>站点名称</label>
                            <input type="text" name="site_name" value="<?= e($settings['site_name']) ?>">
                        </div>
                        <div class="form-group">
                            <label>站点描述</label>
                            <input type="text" name="site_description" value="<?= e($settings['site_description']) ?>">
                        </div>
                        <div class="form-group">
                            <label>关键词（逗号分隔）</label>
                            <input type="text" name="site_keywords" value="<?= e($settings['site_keywords']) ?>">
                        </div>
                        <div class="form-group">
                            <label>公告内容（留空不显示）</label>
                            <input type="text" name="announcement" value="<?= e($settings['announcement'] ?? '') ?>">
                        </div>
                        <div class="form-row">
                            <div class="form-group flex-1">
                                <label>GitHub 链接（留空不显示）</label>
                                <input type="url" name="github_url" value="<?= e($settings['github_url'] ?? '') ?>">
                            </div>
                            <div class="form-group flex-1">
                                <label>作者联系方式（留空不显示）</label>
                                <input type="text" name="author_contact" value="<?= e($settings['author_contact'] ?? '') ?>" placeholder="邮箱、微信或其他">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group flex-1">
                                <label>ICP 备案号</label>
                                <input type="text" name="icp" value="<?= e($settings['icp'] ?? '') ?>" placeholder="如 京ICP备xxxxxxxx号">
                            </div>
                            <div class="form-group flex-1">
                                <label>公安备案号</label>
                                <input type="text" name="beian_gongan" value="<?= e($settings['beian_gongan'] ?? '') ?>" placeholder="如 京公网安备xxxxxxxxxxx号">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="checkbox-label">
                                <input type="checkbox" name="show_category" value="1" <?= !empty($settings['show_category']) ? 'checked' : '' ?>> 前端卡片显示分类标签
                            </label>
                        </div>
                        <div class="form-group">
                            <label class="checkbox-label">
                                <input type="checkbox" name="site_password_enabled" value="1" <?= !empty($settings['site_password_enabled']) ? 'checked' : '' ?>> 启用站点访问密码保护
                            </label>
                        </div>
                        <div class="form-group">
                            <label>站点访问密码（启用密码保护后生效）</label>
                            <input type="text" name="site_password" value="<?= e($settings['site_password'] ?? '') ?>" placeholder="输入访客需要输入的密码">
                        </div>
                        <div class="form-group">
                            <label>页脚文字</label>
                            <input type="text" name="footer_text" value="<?= e($settings['footer_text']) ?>">
                        </div>

                        <hr class="form-divider">
                        <h3>页脚配置</h3>
                        <div class="form-group">
                            <label>关于我们 - 描述文字</label>
                            <textarea name="footer_about" rows="3" placeholder="关于本站的简短介绍..."><?= e($settings['footer_about'] ?? '') ?></textarea>
                        </div>
                        <div class="form-group">
                            <label>友情链接（JSON 格式，每行一个）</label>
                            <textarea name="footer_links" rows="5" placeholder='[{"name":"友站名称","url":"https://example.com"}]'><?= e($settings['footer_links'] ?? '[]') ?></textarea>
                        </div>
                        <div class="form-row">
                            <div class="form-group flex-1">
                                <label>交流 QQ 群（留空不显示）</label>
                                <input type="text" name="footer_qq_group" value="<?= e($settings['footer_qq_group'] ?? '') ?>" placeholder="如 123456789">
                            </div>
                            <div class="form-group flex-1">
                                <label>赞助说明文字</label>
                                <input type="text" name="footer_sponsor_desc" value="<?= e($settings['footer_sponsor_desc'] ?? '') ?>" placeholder="你的支持是我们前行的动力">
                            </div>
                        </div>

                        <h4>收款二维码（上传图片，点击页脚按钮时弹出）</h4>
                        <div class="form-row">
                            <div class="form-group flex-1">
                                <label>QQ钱包收款码</label>
                                <?php if (!empty($settings['qr_qq'])): ?>
                                <div class="qr-preview"><img src="<?= e($settings['qr_qq']) ?>" alt="QQ钱包"><span onclick="var h=document.createElement('input');h.type='hidden';h.name='qr_qq_remove';h.value='1';this.closest('form').appendChild(h);this.parentElement.remove()">✕</span></div>
                                <?php endif; ?>
                                <input type="file" name="qr_qq_file" accept="image/*">
                            </div>
                            <div class="form-group flex-1">
                                <label>支付宝收款码</label>
                                <?php if (!empty($settings['qr_alipay'])): ?>
                                <div class="qr-preview"><img src="<?= e($settings['qr_alipay']) ?>" alt="支付宝"><span onclick="var h=document.createElement('input');h.type='hidden';h.name='qr_alipay_remove';h.value='1';this.closest('form').appendChild(h);this.parentElement.remove()">✕</span></div>
                                <?php endif; ?>
                                <input type="file" name="qr_alipay_file" accept="image/*">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group flex-1">
                                <label>微信收款码</label>
                                <?php if (!empty($settings['qr_wechat'])): ?>
                                <div class="qr-preview"><img src="<?= e($settings['qr_wechat']) ?>" alt="微信"><span onclick="var h=document.createElement('input');h.type='hidden';h.name='qr_wechat_remove';h.value='1';this.closest('form').appendChild(h);this.parentElement.remove()">✕</span></div>
                                <?php endif; ?>
                                <input type="file" name="qr_wechat_file" accept="image/*">
                            </div>
                            <div class="form-group flex-1"></div>
                        </div>

                        <div class="form-group">
                            <label>自定义 CSS</label>
                            <textarea name="custom_css" rows="4" placeholder="自定义样式代码..."><?= e($settings['custom_css'] ?? '') ?></textarea>
                        </div>
                        <div class="form-group">
                            <label>自定义 JS</label>
                            <textarea name="custom_js" rows="4" placeholder="自定义脚本代码..."><?= e($settings['custom_js'] ?? '') ?></textarea>
                        </div>

                        <hr class="form-divider">
                        <h3>修改密码</h3>
                        <div class="form-row">
                            <div class="form-group flex-1">
                                <label>新密码（留空不修改）</label>
                                <input type="password" name="new_password" placeholder="输入新密码">
                            </div>
                            <div class="form-group flex-1">
                                <label>确认新密码</label>
                                <input type="password" name="new_password2" placeholder="再次输入新密码">
                            </div>
                        </div>

                    </form>
                </div>
            </div>
            <!-- 浮动保存按钮 -->
            <button type="button" class="floating-save-btn" onclick="document.getElementById('settingsForm').dispatchEvent(new Event('submit'))">
                <i class="ri-save-line"></i> 保存设置
            </button>

            <?php elseif ($activePage === 'io'): ?>
            <!-- ====== 导入导出 ====== -->
            <div class="io-grid">
                <div class="panel">
                    <div class="panel-header">
                        <h2><i class="ri-download-line"></i> 导出数据</h2>
                    </div>
                    <div class="panel-body">
                        <p class="text-muted" style="margin-bottom:16px">将所有数据导出为 JSON 文件，可用于备份或迁移。</p>
                        <div class="form-actions">
                            <a href="api.php?action=export&type=all" class="btn btn-primary">
                                <i class="ri-file-download-line"></i> 导出全部数据
                            </a>
                            <a href="api.php?action=export&type=sites" class="btn btn-outline">
                                <i class="ri-links-line"></i> 仅导出站点
                            </a>
                            <a href="api.php?action=export&type=categories" class="btn btn-outline">
                                <i class="ri-folder-line"></i> 仅导出分类
                            </a>
                        </div>
                    </div>
                </div>

                <div class="panel">
                    <div class="panel-header">
                        <h2><i class="ri-upload-line"></i> 导入数据</h2>
                    </div>
                    <div class="panel-body">
                        <p class="text-muted" style="margin-bottom:16px">从 JSON 文件导入数据。<strong style="color:var(--warning)">注意：导入会覆盖现有数据！</strong></p>
                        <form id="importForm" enctype="multipart/form-data">
                            <div class="form-group">
                                <label>选择 JSON 文件</label>
                                <input type="file" name="file" accept=".json" required>
                            </div>
                            <div class="form-group">
                                <label class="checkbox-label">
                                    <input type="checkbox" name="merge" checked> 合并模式（不覆盖已有数据）
                                </label>
                            </div>
                            <div class="form-actions">
                                <button type="submit" class="btn btn-primary">
                                    <i class="ri-upload-2-line"></i> 开始导入
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="panel">
                <div class="panel-header">
                    <h2><i class="ri-information-line"></i> 系统信息</h2>
                </div>
                <div class="panel-body">
                    <table class="data-table info-table">
                        <tr><td>版本</td><td><?= NAV_VERSION ?></td></tr>
                        <tr><td>PHP 版本</td><td><?= PHP_VERSION ?></td></tr>
                        <tr><td>运行天数</td><td><?= max(1, (int)((time() - strtotime($settings['start_date'])) / 86400)) ?> 天</td></tr>
                        <tr><td>站点数量</td><td><?= count($sites) ?></td></tr>
                        <tr><td>分类数量</td><td><?= count($categories) ?></td></tr>
                        <tr><td>数据目录</td><td><code><?= DATA_DIR ?></code></td></tr>
                    </table>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Toast 通知 -->
<div class="toast-container" id="toastContainer"></div>

<script>
// 传递数据到前端 JS
var NAV_SITES = <?= json_encode($sites, JSON_UNESCAPED_UNICODE) ?>;
var NAV_CATEGORIES = <?= json_encode($categories, JSON_UNESCAPED_UNICODE) ?>;
</script>
<script src="assets/js/admin.js"></script>
</body>
</html>
