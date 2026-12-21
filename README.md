# dsclip — 阅后即焚留言板

> Burn After Reading Notes — 一个用名字取件的「一次性留言」网页。

打开 `https://daclip.app/<名字>`，输入内容生成留言；下一个人用同一个名字打开，**只能看到一次，看完即删**。不需要注册、不需要登录。

## 功能

- **按名字存取**：名字只用小写字母、数字、连字符，最长 40 个字符；不区分大小写
- **阅后即焚**：`GET /api/clip?name=xxx` 拿到内容的同时，后端把这份留言删掉
- **同名覆盖**：同一个名字再创建一次，会覆盖掉旧的
- **不限条数**：只受单条长度限制（最多 100,000 字符）
- **中英双语**：右上角切换 EN / 中文，选择记在浏览器 localStorage
- **深浅色自适应**：跟随系统 `prefers-color-scheme`
- **无账号、无追踪**：只有一句 `noindex` + 安全响应头

## 技术栈

| 层 | 实现 |
|---|---|
| 前端 | 单文件 `index.html`，原生 JS + 内联 CSS，无构建步骤 |
| 后端 | Vercel Serverless Function，`api/clip.js` |
| 存储 | `@vercel/blob`（Vercel Blob），按 `clips/<name>/m.txt` 存 |
| 路由 | `vercel.json` 把 `/:name` 重写到首页 |

## API

```
GET  /api/clip?name=<name>   → { exists: true, text: "..." } 或 { exists: false }
POST /api/clip  { name, text } → { ok: true }
```

错误码：`bad_name` / `empty` / `too_long` / `method_not_allowed` / `server_error`

## 部署

本项目为 Vercel 项目，依赖 Vercel Blob，不能直接丢到静态托管。

1. 在 Vercel 导入仓库 `5188dong-ux/dsclip`
2. 在项目 Storage 里创建一个 Blob 仓库（会自动注入 `BLOB_READ_WRITE_TOKEN`）
3. 绑定域名 `daclip.app`

本地开发：

```bash
npm install
npx vercel dev
```

## 目录

```
index.html      前端页面（中英双语）
api/clip.js     存取接口
vercel.json     路由与安全头
package.json    唯一依赖 @vercel/blob
```

## 边界与提醒

- 留言在**被读取那一刻**就删掉了，没读过的留言会一直留着
- 名字是猜得到的（没有密码），**别用来放敏感信息**——这是设计取舍，不是 bug
- 同一名字只有一个槽位，后来者覆盖前者
