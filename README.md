# Xaxino 在线游戏平台

基于 **Laravel 11** 开发的在线游戏平台源码，包含前台游戏大厅、用户中心、充提流程、推荐返佣、KYC 认证与完整的后台管理系统，并已完成**简体中文本地化**。

- 仓库地址：`git@github.com:wd5261610/game-zhuan.git`
- 当前分支：`main`
- 站点根目录：仓库根目录（`index.php` 为入口，Laravel 应用位于 `core/`）

## 技术栈

| 组件 | 版本 / 说明 |
| --- | --- |
| PHP | 8.3（`composer.json` 要求 `^8.3`） |
| Laravel | 11.x |
| 数据库 | MySQL / MariaDB |
| Web 服务器 | Nginx + PHP-FPM |
| 前端 | Blade 模板 + Bootstrap 5 + jQuery，内置 `basic`、`sunfyre` 两套模板 |

## 目录结构

```
.
├── index.php              # 站点入口，引导 core/ 中的 Laravel 应用
├── .htaccess              # Apache 重写规则
├── nginx.htaccess         # Nginx 重写规则参考
├── assets/                # 静态资源（主题样式、脚本、图片、音频）
│   ├── admin/             # 后台资源（推送配置 push_config.json 未入库）
│   ├── global/            # 公共资源与前端库
│   ├── templates/         # 各模板静态资源
│   └── images/            # 站点图片、支付方式图标
└── core/                  # Laravel 应用
    ├── app/               # 控制器、模型、服务、游戏逻辑、中间件
    ├── config/            # 配置文件
    ├── database/          # 迁移与种子
    ├── resources/
    │   ├── lang/          # 语言包（zh-CN.json / en.json 等）
    │   └── views/         # 前台模板、后台视图、组件
    ├── routes/            # 路由（web / api / admin / user）
    ├── storage/           # 日志、缓存、上传文件（运行时目录）
    ├── bootstrap/cache/   # 框架缓存
    └── artisan            # 命令行入口
```

> 仓库不包含 `install/`（安装器与含演示支付密钥的 `database.sql`）、`core/vendor/`、`core/.env`，以及 `assets/admin/push_config.json`（Firebase 服务账号私钥）。详见下文「仓库排除内容」。

## 环境要求

- PHP >= 8.3，需启用扩展：`pdo_mysql`、`mbstring`、`openssl`、`curl`、`gd`、`zip`、`bcmath`、`xml`、`fileinfo`
- Composer 2.x
- MySQL 5.7+ / MariaDB 10.3+
- Nginx（或 Apache，需开启 `mod_rewrite`）

## 部署步骤

### 1. 拉取代码

```bash
git clone git@github.com:wd5261610/game-zhuan.git 72415
cd 72415/core
```

### 2. 安装依赖

```bash
composer install --no-dev --optimize-autoloader
```

### 3. 配置环境变量

```bash
cp .env.example .env
```

编辑 `core/.env`，至少修改以下项：

```dotenv
APP_NAME=Xaxino
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=site72415
DB_USERNAME=site72415
DB_PASSWORD=你的数据库密码

CACHE_STORE=file
SESSION_DRIVER=file
QUEUE_CONNECTION=sync
```

> 若数据库中没有 `cache` / `sessions` / `jobs` 表，请务必使用 `file` / `sync` 驱动，否则会出现 `Table 'xxx.cache' doesn't exist` 报错。

### 4. 生成应用密钥

```bash
php artisan key:generate
```

### 5. 导入数据库

仓库出于安全考虑未包含 `install/database.sql`。请使用原始安装包中的 SQL 文件导入：

```bash
mysql -u site72415 -p site72415 < database.sql
```

或直接通过原始安装器 `install/index.php` 完成安装（安装完成后**务必删除 `install/` 目录**）。

### 6. 目录权限

```bash
chown -R www:www storage bootstrap/cache
chmod -R 775 storage bootstrap/cache
```

### 7. 清理缓存

```bash
php artisan optimize:clear
php artisan view:cache
```

### 8. 配置 Nginx

站点根目录指向仓库根（包含 `index.php` 的目录），参考配置：

```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /www/wwwroot/72415;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include fastcgi_params;
        fastcgi_pass unix:/tmp/php-cgi-83.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

### 9. 定时任务（可选）

如需自动处理返佣、清理日志等任务，将以下命令加入 crontab：

```bash
* * * * * cd /www/wwwroot/72415/core && php artisan schedule:run >> /dev/null 2>&1
```

## 入口地址

| 功能 | 路径 |
| --- | --- |
| 前台首页 | `/` |
| 游戏大厅 | `/games` |
| 用户登录 / 注册 | `/user/login`、`/user/register` |
| 博客 | `/blog` |
| 后台登录 | `/admin` |

## 中文本地化说明

- 语言包：`core/resources/lang/zh-CN.json`（约 1390 条词条），与 `en.json` 键完全对应；`core/resources/lang/zh-CN/` 下含 `auth.php`、`validation.php` 等
- 默认语言：`languages` 表中 `zh-CN` 的 `is_default = 1`，由 `App\Http\Middleware\LanguageMiddleware` 按会话生效
- 后台菜单：`core/resources/views/admin/partials/sidenav.json` 中的 `title` 已翻译
- 数据库内容：`frontends`（首页区块、政策页、Cookie 政策、博客、KYC、推荐等）、`games`（游戏名称与游戏说明）、`pages`（页面名称）均已中文化
- 切换语言：前台页头 / 后台「语言管理」（`/admin/language`）可维护词条

## 常用命令

```bash
php artisan optimize:clear        # 清除全部缓存
php artisan view:cache            # 预编译 Blade 视图
php artisan config:cache          # 缓存配置（修改 .env 后需重新执行）
php artisan route:list --path=admin   # 查看后台路由
```

## 仓库排除内容（重要）

以下文件/目录**未纳入版本控制**，克隆后需自行补齐：

| 路径 | 原因 | 处理方式 |
| --- | --- | --- |
| `install/` | 安装器，且 `database.sql` 含厂商演示支付网关密钥 | 从原始安装包获取；生产环境建议直接删除 |
| `assets/admin/push_config.json` | Firebase / Google 服务账号私钥 | 从原服务器单独备份，或在后台「推送通知设置」重新上传 |
| `core/.env` | 含数据库密码与 `APP_KEY` | 由 `.env.example` 复制生成 |
| `core/vendor/` | Composer 依赖（约 86 MB） | `composer install` 重新生成 |
| `core/storage/{logs,cache,sessions,views}` | 运行时文件 | 部署时自动生成，需保证可写 |

## 安全与合规提醒

- 请勿将 `core/.env`、支付网关密钥、Firebase 私钥等敏感文件提交到任何公开仓库
- 生产环境保持 `APP_DEBUG=false`，并将 `APP_ENV` 设为 `production`
- 定期备份数据库与 `core/storage/app/public` 中的用户上传文件
- 平台涉及资金与用户身份信息，请确保在你所在司法辖区合法合规运营，并落实 KYC、反洗钱与年龄限制（18+）等要求

## 许可

源码使用条款见根目录 `LICENSE` 与 `源码使用声明.txt`。
