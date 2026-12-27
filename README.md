# geo-site-kit · 企业官网 GEO/SEO 技术自检工具包

> 让企业官网先被 AI 爬虫「抓得到、读得懂、认得清、信得过」。
> 一组可直接复制使用的 robots / llms.txt / JSON-LD / WordPress 代码片段与 26 项自查清单。

![license](https://img.shields.io/badge/license-MIT-green) ![php](https://img.shields.io/badge/PHP-7.4%2B-blue) ![wordpress](https://img.shields.io/badge/WordPress-6.0%2B-21759B)

## 这是什么

GEO（Generative Engine Optimization，生成式引擎优化）的第一步不是写内容，而是排除技术阻断：robots.txt 误拦 AI 爬虫、初始 HTML 是空壳、sitemap 缺失、TDK/canonical 混乱、缺少品牌结构化数据。

本仓库把我们在企业官网诊断中反复使用的基础配置整理成可复用文件：

```
geo-site-kit/
├── checklist/
│   └── geo-checklist.md          # 4 大维度 26 项自查清单（可勾选）
├── robots/
│   ├── ai-crawler-allow.txt      # 全量放行 9 类 AI 爬虫的 robots 片段
│   └── ai-crawler-balanced.txt   # 平衡版：放行搜索型爬虫，屏蔽训练型抓取
├── llms/
│   └── llms-template.md          # llms.txt 写法模板（Markdown）
├── schema/jsonld/
│   ├── organization.jsonld       # 品牌/公司实体
│   ├── local-business.jsonld     # 本地服务企业（含地址、营业时间、服务区）
│   ├── service-b2b.jsonld        # B2B 服务/产品
│   ├── faq-page.jsonld           # FAQ 常见问题
│   └── article.jsonld            # 文章/资讯（含作者与更新时间）
└── wordpress/
    └── geo-head-snippets.php     # 放进主题 functions.php 或 mu-plugins 的片段
```

## 快速开始

### 1. robots.txt

把 `robots/ai-crawler-allow.txt` 的内容合并到网站根目录 `robots.txt`，或在 WordPress 中使用 `robots_txt` 过滤器输出（见 `wordpress/geo-head-snippets.php`）。

9 类常见 AI 爬虫 UA：

| 爬虫 | 归属 | 用途 |
| --- | --- | --- |
| GPTBot | OpenAI | 抓取用于训练与索引 |
| OAI-SearchBot | OpenAI | ChatGPT 搜索实时抓取 |
| ChatGPT-User | OpenAI | 用户在 ChatGPT 内触发的抓取 |
| Bytespider | 字节跳动 | 豆包/抖音搜索等 |
| ClaudeBot | Anthropic | Claude 抓取 |
| PerplexityBot | Perplexity | Perplexity 搜索索引 |
| Google-Extended | Google | Gemini/AI Overviews 相关 |
| Applebot-Extended | Apple | Apple Intelligence 相关 |
| CCBot | Common Crawl | 公共语料，被多家模型使用 |

> 是否放行训练型爬虫属于商业选择，不是技术问题。只想承接 AI 搜索流量、不希望内容进入训练集，可用 `ai-crawler-balanced.txt`。

### 2. 结构化数据

把 `schema/jsonld/` 中需要的模板改成自己的信息，以 `<script type="application/ld+json">` 放到页面 `</head>` 前；WordPress 站点可直接参考 `wordpress/geo-head-snippets.php` 用 `wp_head` 输出。

校验工具：[Google Rich Results Test](https://search.google.com/test/rich-results) 与 [Schema Markup Validator](https://validator.schema.org/)。

### 3. 自查清单

上线或改版前，对照 `checklist/geo-checklist.md` 逐项打勾；建议把「阻断项」列入网站验收标准。

## 适用范围

- 传统企业官网、B2B 制造/外贸站、本地服务（装修、财税、律所、家政等）
- WordPress 站点（代码片段兼容 PHP 7.4 / WordPress 6.0+，无第三方依赖）
- 其他建站系统可直接复用 robots、llms.txt 与 JSON-LD 文件

## 关于维护者

本工具包由「团模板」团队维护。我们长期做 WordPress 企业官网、外贸独立站与 GEO 城市分站系统，运营有在线的[官网 GEO 准备度诊断工具](https://www.tmuban.com/geo-audit/)（4 维度 26 项，免费快扫）与《GEO 官网诊断白皮书 2026》。

- 官网：<https://www.tmuban.com/>
- GEO 诊断：<https://www.tmuban.com/geo-audit/>

本仓库代码以 MIT 协议开源，可自由商用、修改与二次分发；JSON-LD 模板中的公司信息均为占位示例，使用前请替换为真实主体信息。诊断评分仅代表官网 GEO 准备度参考，不承诺任何 AI 平台的收录、排名或推荐结果。

## 更新日志

- 1.0.0（2026-12）：首版，含 26 项清单、两套 robots 策略、llms.txt 模板、5 个 JSON-LD 模板与 WordPress head 片段。
