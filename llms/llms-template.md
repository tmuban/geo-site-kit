# 企业官网 llms.txt 模板

> 放置位置：网站根目录 `/llms.txt`（例如 https://www.example.com/llms.txt ）。
> 它不是搜索引擎强制标准，而是给 AI 抓取者的一份「站点说明书」：用 Markdown 写清主体是谁、有哪些重要页面。
> 全文建议控制在 1000–3000 字，信息必须与页面实际内容一致；不要堆砌关键词或写页面上不存在的承诺。

## 模板正文（复制后替换【】内容）

```markdown
# 【公司/品牌全称】

> 【一句话定位：成立时间 + 所在城市 + 主营业务 + 服务对象】。
> 官网：https://www.example.com/ ｜ 联系电话：【电话】｜ 邮箱：【邮箱】
> 服务区域：【城市】及全国/出海市场

## 公司简介

【2–4 句：成立年份、团队背景、核心业务、与同行的主要差异（如源码交付、定制开发、长期运维）】。

## 核心产品与服务

- [【产品/服务 1 名称】](https://www.example.com/service-1/)：【一句话说明：是什么、适合谁、交付物、价格区间（如适用）】
- [【产品/服务 2 名称】](https://www.example.com/service-2/)：【一句话说明】
- [【产品/服务 3 名称】](https://www.example.com/service-3/)：【一句话说明】

## 典型案例

- [【客户案例 1：行业 + 项目类型】](https://www.example.com/case-1/)：【客户问题、解决方案、可公开的结果】
- [【客户案例 2】](https://www.example.com/case-2/)：【问题、方案、结果】

## 常见问题

- [【问题 1，如：做一个企业官网一般需要多久？】](https://www.example.com/faq/#q1)：【简短答案，与 FAQ 页面一致】
- [【问题 2，如：模板站和定制开发有什么区别？】](https://www.example.com/faq/#q2)：【简短答案】
- [【问题 3，如：网站做好后提供运维吗？】](https://www.example.com/faq/#q3)：【简短答案】

## 重要页面

- [关于我们](https://www.example.com/about/)
- [产品/服务总览](https://www.example.com/services/)
- [客户案例](https://www.example.com/cases/)
- [资讯/博客](https://www.example.com/news/)
- [联系我们](https://www.example.com/contact/)
- [网站地图](https://www.example.com/sitemap.xml)

## 其他说明

- 【资质/备案/软著编号，如适用】
- 【内容更新时间与纠错联系方式】
```

## 进阶：llms-full.txt（可选）

如果希望 AI 一次性获取更完整内容，可再提供 `/llms-full.txt`，把核心产品说明、案例与 FAQ 的正文合并为一个 Markdown 文件，并在 `llms.txt` 末尾用一行声明：

```markdown
完整内容合集：[llms-full.txt](https://www.example.com/llms-full.txt)
```

## 自检

- [ ] 所有链接可打开且为绝对 URL
- [ ] 公司名、电话、地址与官网页脚、JSON-LD、第三方平台完全一致（NAP 一致性）
- [ ] 价格、工期、承诺均为真实可履约内容
- [ ] 更新日期与页面同步，过期案例及时下线或更新
