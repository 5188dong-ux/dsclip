# dsclip — 阅后即焚留言板

> Burn After Reading Notes — 一个用名字取件的一次性留言网页。

线上地址：**https://dsclip.app/**（中英双语）

用名字打开一条留言，**只能看到一次，看完即删**。不需要注册、不需要登录。

使用说明：**https://dsclip.app/help.html** · 免责声明：**https://dsclip.app/terms.html**

## 功能

- **按名字存取**：名字只用小写字母、数字、连字符，最长 40 个字符；不区分大小写
- **阅后即焚**：读取内容的同时，后端把这份留言删掉，不可恢复
- **同名覆盖**：同一个名字再创建一次，会覆盖掉旧的
- **单条上限**：最多 100,000 字符
- **中英双语**：右上角切换 EN / 中文，选择记在浏览器 localStorage
- **深浅色自适应**：跟随系统 `prefers-color-scheme`
- **无账号、无追踪**：`noindex` + 安全响应头

## 技术

| 层 | 实现 |
|---|---|
| 前端 | `index.html` / `help.html` / `terms.html`，原生 JS + 内联 CSS，无构建步骤 |
| 后端 | `api/clip.php`（PHP） |
| 存储 | `data/notes.php` —— 服务器上的一个 PHP 文件；直接访问只会执行、输出为空 |
| 路由 | `.htaccess` 把 `/<名字>` 重写到 `/?n=<名字>`，地址栏保持干净 |

## API

```
GET  /api/clip.php?name=<name>      → { exists: true, text: "..." } 或 { exists: false }
POST /api/clip.php  { name, text }  → { ok: true }
```

错误码：`bad_name` / `empty` / `too_long` / `method_not_allowed` / `server_error`

## 目录

```
index.html      主页（中英双语）
help.html       使用说明页
terms.html      免责声明页
api/clip.php    存取接口（PHP）
.htaccess       伪静态规则（/<名字> → /?n=<名字>）
favicon.png     站点图标 256×256
logo.png        站点图标 512×512
```

## 部署

需要支持 PHP 的 Web 空间（纯静态托管只能看到界面，不能读写留言）。

1. 把以上文件上传到网站根目录
2. 给站点写权限，首次保存时会自动创建 `data/notes.php`
3. 重写规则依赖服务器支持 `.htaccess`；如果不支持，仍可用 `/?n=<名字>` 形式的链接

## 边界与提醒

- 留言在**被读取那一刻**就删掉了，没读过的留言会一直留着
- 名字是猜得到的（没有密码），**别用来放敏感信息**——这是设计取舍，不是 bug
- 同一名字只有一个槽位，后来者覆盖前者
- 创建留言后别在自己设备上打开链接，否则会把自己那份读掉
