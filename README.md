# 🧭 ToolNav - 轻量级导航网站

> **ToolNav** 是一个轻量级、开源的开发者工具与资源导航网站。基于 PHP + 纯前端实现，**无需数据库**，所有数据使用 JSON 文件存储，开箱即用。

---

## 📋 目录

- [项目简介](#-项目简介)
- [功能特性](#-功能特性)
- [快速开始](#-快速开始)
- [项目结构](#-项目结构)
- [后台管理指南](#-后台管理指南)
- [API 接口文档](#-api-接口文档)
- [数据存储说明](#-数据存储说明)
- [配置详解](#-配置详解)
- [常见问题](#-常见问题)
- [技术栈](#-技术栈)
- [开发者信息](#-开发者信息)
- [License](#-license)

---

## 📖 项目简介

ToolNav 专为开发者、技术团队和个人站长设计，用于整理和分享常用工具、资源、文档链接。它可以帮助你：

- 📌 **收藏整理** — 把你日常使用的开发工具、在线服务、文档教程按分类整理好
- 🔗 **一键直达** — 前台卡片展示，点击直达目标网站，自动统计点击量
- 🔍 **快速检索** — 实时搜索过滤，再多的站点也能秒级定位
- 📊 **数据可视化** — 每日访问趋势、热门站点排名一目了然
- 💰 **支持赞助** — 内置收款码展示功能，方便接收用户赞助
- 🔐 **访问保护** — 可对全站设置密码保护，仅允许授权用户访问

### 适用场景

| 场景 | 说明 |
|------|------|
| 🏢 **团队内网导航** | 部署在内网服务器，作为团队常用工具入口 |
| 🌐 **个人书签站** | 替代浏览器书签，多设备同步访问 |
| 📚 **资源导航站** | 面向公众的开发者资源导航 |
| 🏫 **教学资源站** | 整理课程相关的工具和文档链接 |

---

## ✨ 功能特性

### 前台首页

| 功能 | 说明 |
|------|------|
| 🃏 **卡片网格展示** | 站点以卡片形式排列，含标题、描述、点击量、分类标签 |
| 🔍 **实时搜索** | 输入关键词即时过滤，匹配标题/描述/分类，支持 `Ctrl+K` 快捷聚焦 |
| 📈 **访问统计** | 页脚显示累计点击量和运行天数 |
| 🏷️ **分类标签** | 可在后台控制是否在卡片上显示分类标签 |
| 💰 **赞助弹窗** | 上传收款码后，前台显示赞助按钮，点击弹出二维码大图（支持微信/支付宝/QQ） |
| 📱 **响应式适配** | 桌面端四列、平板三列、手机单列，完美适配各种屏幕 |

### 后台管理

| 页面 | 功能 |
|------|------|
| 📊 **仪表盘** | 收录站点/分类数量统计、最近 7 天访问趋势柱状图、热门站点 TOP10 排行榜 |
| 🔗 **站点管理** | 添加/编辑/删除站点；支持排序值、置顶推荐、隐藏/显示；批量操作（隐藏/显示/删除） |
| 📂 **分类管理** | 添加/编辑/删除分类；支持自定义 RemixIcon 图标、排序；删除时站点自动变为未分类 |
| ⚙️ **站点设置** | 站点名称/描述/关键词/公告/页脚配置/自定义CSS&JS/收款码上传/修改管理员密码/站点密码保护 |
| ♻️ **导入导出** | 导出全部数据为 JSON（备份或迁移）；从 JSON 文件导入，支持合并模式 |

### 其他特性

- 🔐 **站点密码保护** — 整个站点可设置访问密码，输入密码后才能查看内容
- 🎨 **自定义 CSS/JS** — 后台直接注入样式和脚本，无需修改源码
- 🔒 **Session 认证** — 单用户管理后台，密码 bcrypt 哈希存储
- 🗂️ **零数据库依赖** — 数据存储在 JSON 文件中，迁移只需复制 `data/` 目录
- ♻️ **数据备份还原** — 支持完整 JSON 导出导入，方便迁移和备份

---

## 🚀 快速开始

### 环境要求

| 依赖 | 版本要求 |
|------|---------|
| **PHP** | 7.4 或更高版本 |
| **Web 服务器** | Nginx / Apache / 或 PHP 内置服务器 |
| **操作系统** | Linux / macOS / Windows 均可 |
| **权限** | 项目目录需要文件读写权限（用于写入 JSON 数据） |

### 安装步骤

#### 方式一：PHP 内置服务器（快速体验）

```bash
# 1. 克隆或下载项目
git clone https://github.com/your-username/toolnav.git
cd toolnav

# 2. 启动 PHP 内置服务器
php -S 0.0.0.0:8080 -t .

# 3. 打开浏览器访问
#    前台：http://localhost:8080
#    后台：http://localhost:8080/admin.php
```

#### 方式二：Nginx 部署

```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /path/to/toolnav;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$args;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

#### 方式三：Apache 部署

项目自带 `.htaccess` 文件，直接放到 Apache 网站目录即可，确保 `mod_rewrite` 已启用。

### 首次使用

1. 浏览器访问 `http://your-domain/admin.php`
2. 使用默认密码登录：**`admin123`**
3. ⚠️ **首次登录后请立即修改密码！** 进入「站点设置 → 修改密码」
4. 开始添加分类和站点，搭建你的导航站

---

## 🗂️ 项目结构

```
/
├── index.php                  # 前台首页（导航卡片展示 + 搜索）
├── admin.php                  # 后台管理页面（多页面合一）
├── api.php                    # API 端点（处理所有 AJAX/GET 请求）
├── config.php                 # 核心配置文件（数据读写、认证、统计、工具函数）
├── README.md                  # 项目说明文档
├── favicon.ico                # 网站图标
├── favicon-16x16.png          # 16px 图标
├── favicon-32x32.png          # 32px 图标
├── robots.txt                 # 爬虫屏蔽规则（默认禁止所有）
├── nginx.htaccess             # Nginx 配置参考
├── .htaccess                  # Apache 配置
│
├── assets/                    # 静态资源
│   ├── css/
│   │   ├── style.css          # 前台样式（明亮蓝主题）
│   │   ├── admin.css          # 后台管理样式
│   │   └── remixicon.css      # RemixIcon 图标库样式
│   ├── js/
│   │   ├── app.js             # 前台交互（搜索过滤、二维码弹窗）
│   │   └── admin.js           # 后台交互（CRUD、批量操作、设置保存、导入）
│   └── fonts/
│       ├── remixicon.ttf      # RemixIcon 字体
│       ├── remixicon.woff     # RemixIcon Web 字体
│       └── remixicon.woff2    # RemixIcon Web 字体（压缩）
│
├── data/                      # 数据目录（JSON 文件存储）
│   ├── sites.json             # 站点数据（标题、URL、描述、分类、点击量等）
│   ├── categories.json        # 分类数据（名称、ID、图标、排序、隐藏状态）
│   ├── settings.json          # 站点设置（名称、描述、密码、页脚、收款码等）
│   └── stats.json             # 统计数据（总访问量、总点击量、每日访问记录）
│
└── uploads/                   # 上传文件目录（收款码图片等）
```

---

## 📖 后台管理指南

### 仪表盘

登录后台后的首页，展示：

- **统计卡片** — 收录站点数、分类数、总访问量、总点击量
- **7 天访问趋势** — 柱状图展示最近一周的每日访问量
- **热门站点 TOP10** — 按点击量排序的前 10 个站点

### 站点管理

#### 添加站点

1. 点击「添加站点」按钮
2. 填写站点名称（必填）、网址（必填）、描述、分类、图标 URL
3. 可设置置顶推荐和排序值（越小越靠前）
4. 点击「保存」

#### 批量操作

勾选多个站点后，可进行：

- **批量显示** — 将隐藏的站点恢复显示
- **批量隐藏** — 隐藏选中的站点（前台不显示）
- **批量删除** — 永久删除选中的站点（不可恢复）

### 分类管理

#### 添加分类

1. 点击「添加分类」按钮
2. 填写分类名称（必填）、分类 ID（仅创建时设置，如 `dev-tools`）
3. 选择图标（RemixIcon 类名，如 `ri-code-s-slash-line`）
4. 设置排序值
5. 点击「保存」

> **提示：** 删除分类时，该分类下的站点会自动变为「未分类」，不会丢失站点数据。

### 站点设置

| 配置项 | 说明 |
|--------|------|
| **站点名称** | 显示在浏览器标题和页眉 |
| **站点描述** | SEO 描述信息 |
| **关键词** | SEO 关键词，逗号分隔 |
| **公告内容** | 在首页横幅下方显示的通知 |
| **GitHub 链接** | 页脚显示 GitHub 入口 |
| **作者联系方式** | 页脚显示反馈联系方式 |
| **ICP 备案号** | 中国网站备案号 |
| **公安备案号** | 公安备案号 |
| **显示分类标签** | 控制前台卡片是否显示分类 |
| **站点访问密码** | 启用后访客需输入密码才能查看内容 |
| **页脚文字** | 自定义页脚版权文字 |
| **关于我们** | 页脚关于栏目描述 |
| **友情链接** | JSON 格式，如 `[{"name":"示例","url":"https://example.com"}]` |
| **QQ 群** | 页脚显示交流群号 |
| **赞助说明** | 页脚赞助栏描述文字 |
| **收款码图片** | 上传微信/支付宝/QQ 收款码 |
| **自定义 CSS** | 注入到前端的自定义样式 |
| **自定义 JS** | 注入到前端的自定义脚本 |
| **修改密码** | 更改管理员密码 |

### 导入导出

- **导出** — 导出全部数据（站点+分类+设置+统计）为 JSON 文件，也可单独导出站点或分类
- **导入** — 从 JSON 文件恢复数据，支持合并模式（不覆盖已有数据）

---

## 🔌 API 接口文档

所有 AJAX 请求通过 `api.php?action=xxx` 调用，需要加请求头 `X-Requested-With: XMLHttpRequest`。

### 前台接口

#### `action=click` — 记录点击并跳转

- **方法：** GET
- **参数：** `id` — 站点 ID
- **说明：** 记录一次点击并 302 重定向到站点 URL

### 后台接口（需要登录 Session）

#### 站点操作

| 接口 | 方法 | 参数 | 说明 |
|------|------|------|------|
| `site_save` | POST | `id`(编辑时)、`title`、`url`、`description`、`icon`、`category_id`、`is_top`、`sort` | 新增或编辑站点 |
| `site_delete` | POST | `id` | 删除指定站点 |
| `site_toggle_hidden` | POST | `id`、`hide`(0/1) | 切换站点隐藏状态 |
| `site_batch` | POST | `ids[]`(数组)、`batch_action`(hide/show/delete) | 批量操作站点 |

#### 分类操作

| 接口 | 方法 | 参数 | 说明 |
|------|------|------|------|
| `cat_save` | POST | `id`(编辑时)、`name`、`slug`(新增)、`icon`、`sort` | 新增或编辑分类 |
| `cat_delete` | POST | `id` | 删除分类（关联站点设为未分类） |
| `cat_toggle_hidden` | POST | `id`、`hide`(0/1) | 切换分类隐藏状态 |
| `cat_batch` | POST | `ids[]`(数组)、`batch_action`(hide/show/delete) | 批量操作分类 |

#### 设置操作

| 接口 | 方法 | 参数 | 说明 |
|------|------|------|------|
| `settings_save` | POST | 所有设置字段 + `qr_xxx_file_b64`(base64图片) + `new_password` | 保存站点设置 |
| `export` | GET | `type`(all/sites/categories) | 导出 JSON 数据文件 |
| `import` | POST | `file`(上传文件) + `merge`(0/1) | 从 JSON 文件导入数据 |

---

## 💾 数据存储说明

### JSON 文件结构

#### `data/sites.json`

```json
[
    {
        "id": "a1b2c3d4",
        "title": "GitHub",
        "url": "https://github.com",
        "description": "全球最大的代码托管平台",
        "icon": "",
        "category_id": "dev-tools",
        "click_count": 1280,
        "is_top": true,
        "is_hidden": false,
        "sort": 1,
        "created_at": "2025-01-01 12:00:00"
    }
]
```

#### `data/categories.json`

```json
[
    {
        "id": "dev-tools",
        "name": "开发工具",
        "icon": "ri-code-s-slash-line",
        "sort": 1,
        "is_hidden": false
    }
]
```

#### `data/settings.json`

```json
{
    "site_name": "ToolNav",
    "site_description": "开发者工具与资源导航",
    "site_keywords": "工具,导航,开发,资源",
    "admin_password": "$2y$10$...",
    "footer_text": "© 2025 ToolNav",
    "custom_css": "",
    "custom_js": "",
    "qr_wechat": "uploads/qr_wechat_1234567890.png",
    "qr_alipay": "",
    "qr_qq": "",
    "site_password_enabled": false,
    "site_password": "",
    "show_category": true,
    "announcement": "",
    "icp": "",
    "beian_gongan": "",
    "footer_about": "关于本站介绍",
    "footer_links": "[{\"name\":\"友链名称\",\"url\":\"https://example.com\"}]",
    "footer_qq_group": "",
    "footer_sponsor_desc": "你的支持是我们前行的动力",
    "github_url": "",
    "author_contact": "",
    "start_date": "2025-01-01"
}
```

#### `data/stats.json`

```json
{
    "total_visits": 10000,
    "total_clicks": 5000,
    "daily_visits": {
        "2025-01-01": 120,
        "2025-01-02": 85
    },
    "site_clicks": {
        "a1b2c3d4": 1280,
        "e5f6g7h8": 560
    }
}
```

### 数据迁移

只需复制 `data/` 目录下的 4 个 JSON 文件和 `uploads/` 目录即可完成迁移：

```bash
# 备份
tar -czf toolnav-backup.tar.gz data/ uploads/

# 还原到新服务器
tar -xzf toolnav-backup.tar.gz -C /new/path/toolnav/
```

---

## ⚙️ 配置详解

### `config.php` 核心常量

| 常量 | 默认值 | 说明 |
|------|--------|------|
| `NAV_VERSION` | `1.0.0` | 版本号 |
| `DATA_DIR` | `__DIR__ . '/data/'` | 数据存储目录 |

### 默认设置项（`get_settings()`）

可在 `config.php` 的 `get_settings()` 函数中修改默认值：

```php
$defaults = [
    'site_name' => 'ToolNav',
    'site_description' => '开发者工具与资源导航',
    'site_keywords' => '工具,导航,开发,资源,API',
    'footer_text' => '© ToolNav - 开发者工具导航',
    'admin_password' => password_hash('admin123', PASSWORD_DEFAULT),
    'show_category' => true,
    // ... 更多默认值
];
```

### CSS 自定义主题

前台颜色变量在 `assets/css/style.css` 的 `:root` 中定义：

```css
:root {
    --blue: #1677ff;
    --bg: #f0f2f5;
    --bg-card: #fff;
    --text: #1f1f1f;
    --border: #e8e8e8;
    --radius: 10px;
    /* ... */
}
```

后台颜色变量在 `assets/css/admin.css` 的 `:root` 中定义，可单独覆盖。

---

## ❓ 常见问题

### Q: 忘记管理员密码怎么办？

直接编辑 `data/settings.json`，找到 `admin_password` 字段，替换为：

```
admin_password: "$2y$10$YourBcryptHashHere"
```

或者删除该字段，重启后会自动使用默认密码 `admin123`。但建议用在线 bcrypt 工具生成新密码的哈希值后替换。

### Q: 数据文件损坏了怎么办？

如果你有备份，直接替换 `data/` 目录下的文件即可。如果没有备份，可以删除 `data/` 目录下的 JSON 文件，重新访问网站会自动生成默认数据。

### Q: 如何修改站点图标？

上传图标文件到 `favicon.ico`（替换）、`favicon-16x16.png`、`favicon-32x32.png`。

### Q: 如何在 Nginx 下配置伪静态？

项目根目录提供了 `nginx.htaccess` 文件，参考内容配置到 Nginx 的 `server` 块中即可。

### Q: 为什么前台搜索不到刚添加的站点？

检查该站点或所属分类是否被设置为「隐藏」状态。只有「显示中」的站点和分类才会出现在前台。

### Q: 支持多用户吗？

不支持。ToolNav 定位为轻量级单用户导航站，适合个人或小团队使用。

---

## 🧩 技术栈

| 层级 | 技术 | 说明 |
|------|------|------|
| **后端语言** | PHP 7.4+ | 零框架、零依赖，纯原生实现 |
| **前端语言** | 原生 JavaScript (ES5) | 无框架、无构建工具 |
| **样式** | CSS3 + CSS 变量 | 现代 CSS 变量主题系统 |
| **图标库** | [RemixIcon](https://remixicon.com/) | 开源图标库，3000+ 图标 |
| **数据存储** | JSON 文件 | 无需数据库，迁移便捷 |
| **用户认证** | PHP Session | 简单安全的单用户认证 |
| **密码哈希** | bcrypt (`password_hash`) | 安全的密码存储方式 |
| **HTTP 请求** | Fetch API | 现代 AJAX 方案 |
| **响应式** | CSS Grid / Flexbox | 完整适配移动端 |

---

## 👨‍💻 开发者信息

| 项目 | 信息 |
|------|------|
| **作者** | NCYXF |
| **抖音** | **@NCYXF** |
| **项目名称** | ToolNav - 轻量级导航网站 |
| **项目版本** | v1.0.0 |
| **开发语言** | PHP + JavaScript |
| **开源协议** | MIT |

> 如果你喜欢这个项目，欢迎在抖音关注 **@NCYXF** 获取更多开发相关内容和项目更新。
>
> 如果有建议或发现了 Bug，欢迎在项目 Issues 中提出，或在抖音私信交流。

---

## 📄 License

```
MIT License

Copyright (c) 2025 NCYXF

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
SOFTWARE.
```

---

**ToolNav** — 简单、轻量、开箱即用的导航网站 | 抖音 **@NCYXF**
