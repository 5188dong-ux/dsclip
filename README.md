# dsclip — 阅后即焚留言板

> Burn After Reading Notes — 一个用名字取件的「一次性留言」网页。

线上地址：**https://dsclip.app/**（中文/English 可切换）

用名字打开一条留言，**只能看到一次，看完即删**。不需要注册、不需要登录。

使用方法见 **https://dsclip.app/help.html**

## 功能

- **按名字存取**：名字只用小写字母、数字、连字符，最长 40 个字符；不区分大小写
- **阅后即焚**：读取内容的同时，后端把这份留言删掉
- **同名覆盖**：同一个名字再创建一次，会覆盖掉旧的
- **单条上限**：最多 100,000 字符
- **中英双语**：右上角切换 EN / 中文，选择记在浏览器 localStorage
- **深浅色自适应**：跟随系统 `prefers-color-scheme`
- **无账号、无追踪**：`noindex` + 安全响应头

## 线上版本（serv00，PHP）

当前跑在 **https://dsclip.app/** 的版本：

| 层 | 实现 |
|---|---|
| 前端 | `index.html` + `help.html`，原生 JS + 内联 CSS，无构建步骤 |
| 后端 | `api/clip.php`（PHP） |
| 存储 | `data/notes.php`，服务器上的一个 PHP 文件；直接访问只会执行、输出为空 |
| 路由 | `/<名字>`（`.htaccess` 重写到 `/?n=<名字>`，地址栏保持 /56789） |

```
GET  /api/clip.php?name=<name>      → { exists: true, text: "..." } 或 { exists: false }
POST /api/clip.php  { name, text }  → { ok: true }
```

错误码：`bad_name` / `empty` / `too_long` / `method_not_allowed` / `server_error`

## 原版（Vercel）

仓库根目录里的 `api/clip.js` + `vercel.json` 是原始的 Vercel 版本：

| 层 | 实现 |
|---|---|
| 后端 | Vercel Serverless Function，`api/clip.js` |
| 存储 | `@vercel/blob`（Vercel Blob），按 `clips/<name>/m.txt` 存 |
| 路由 | `vercel.json` 把 `/:name` 重写到首页 |

Vercel 部署步骤：

1. 在 Vercel 导入仓库 `5188dong-ux/dsclip`
2. 在项目 Storage 里创建一个 Blob 仓库（会自动注入 `BLOB_READ_WRITE_TOKEN`）
3. 绑定域名

本地开发：

```bash
npm install
npx vercel dev
```

> GitHub Pages（https://5188dong-ux.github.io/dsclip/）只有静态页面预览，没有后端；创建/读取留言请用 https://dsclip.app/

## 目录

```
index.html         前端页面（中英双语，Vercel 原版）
help.html          使用说明页
terms.html         免责声明页
api/clip.js        Vercel 版接口
vercel.json        路由与安全头
package.json       依赖 @vercel/blob
serv00/            线上实际部署用的 PHP 版本
  index.html       页面（/<名字> 路由 + help 链接）
  .htaccess        伪静态规则（/<名字> → /?n=<名字>）
  help.html        说明页（域名示例已改）
  terms.html       免责声明页
  api/clip.php     接口（文件存储）
```

## 边界与提醒

- 留言在**被读取那一刻**就删掉了，没读过的留言会一直留着
- 名字是猜得到的（没有密码），**别用来放敏感信息**——这是设计取舍，不是 bug
- 同一名字只有一个槽位，后来者覆盖前者
- 创建留言后别在自己设备上打开链接，否则会把自己那份读掉
