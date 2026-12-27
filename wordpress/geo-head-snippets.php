<?php
/**
 * Plugin Name:       GEO Site Kit Head Snippets
 * Description:       企业官网 GEO/SEO 基础片段：robots 过滤器、Organization/WebSite JSON-LD、简洁 head 清理。复制到主题 functions.php 或 wp-content/mu-plugins/ 下即可。
 * Version:           1.0.0
 * Author:            团模板 tmuban.com
 * License:           MIT
 *
 * 用法：
 * 1) 整段复制到当前子主题 functions.php 末尾；或
 * 2) 保存为 wp-content/mu-plugins/geo-head-snippets.php（mu-plugin 自动启用，不会被误关）。
 * 代码只做输出增强，不写数据库、不发外部请求。
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 一、在 WordPress 虚拟 robots.txt 中追加 AI 爬虫放行与 Sitemap 声明。
 * 若网站根目录存在实体 robots.txt，此过滤器不会生效，那时请直接编辑实体文件。
 */
add_filter( 'robots_txt', function ( $output, $public ) {
	if ( '1' !== (string) $public ) {
		return $output; // 后台「搜索引擎可见性」勾选了阻止收录时不追加放行规则。
	}

	$ai_agents = array(
		'GPTBot',
		'OAI-SearchBot',
		'ChatGPT-User',
		'Bytespider',
		'ClaudeBot',
		'Claude-Web',
		'PerplexityBot',
		'Perplexity-User',
		'Google-Extended',
		'Applebot-Extended',
		'CCBot',
	);

	$append = "\n# GEO Site Kit: allow AI crawlers\n";
	foreach ( $ai_agents as $agent ) {
		$append .= 'User-agent: ' . $agent . "\nAllow: /\n\n";
	}

	$sitemap = home_url( '/wp-sitemap.xml' );
	$append .= 'Sitemap: ' . esc_url_raw( $sitemap ) . "\n";

	return $output . $append;
}, 10, 2 );

/**
 * 二、移除 head 中对企业官网无用的版本/离线痕迹，减少信息噪音。
 * 注意：移除 emoji 检测脚本不影响前台正常 emoji 显示，仅去掉 IE 兼容脚本。
 */
add_action( 'init', function () {
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );
	remove_action( 'wp_head', 'adjacent_posts_rel_link_wp_head', 10 );
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
} );

/**
 * 三、输出 Organization + WebSite 结构化数据（全站）。
 * 品牌信息优先读取后台「自定义 → 站点身份」，联系电话可在主题定制器或下方常量中配置。
 * 如需更完整的 LocalBusiness/Service/FAQ 结构，见仓库 schema/jsonld/ 目录。
 */
add_action( 'wp_head', function () {
	if ( is_admin() || is_feed() ) {
		return;
	}

	$org_name = get_bloginfo( 'name' );
	$org_url  = home_url( '/' );
	$logo_id  = get_theme_mod( 'custom_logo' );
	$logo_url = $logo_id ? wp_get_attachment_image_url( $logo_id, 'full' ) : '';

	$same_as = array_values( array_filter( array(
		get_option( 'geo_kit_sameas_zhihu' ),
		get_option( 'geo_kit_sameas_baijia' ),
		get_option( 'geo_kit_sameas_douyin' ),
		get_option( 'geo_kit_sameas_gitee' ),
		get_option( 'geo_kit_sameas_github' ),
	) ) );

	$organization = array(
		'@type'  => 'Organization',
		'@id'    => $org_url . '#organization',
		'name'   => $org_name,
		'url'    => $org_url,
	);

	if ( $logo_url ) {
		$organization['logo'] = array(
			'@type' => 'ImageObject',
			'url'   => $logo_url,
		);
	}

	$phone = trim( (string) get_option( 'geo_kit_phone', '' ) );
	if ( '' !== $phone ) {
		$organization['telephone'] = $phone;
		$organization['contactPoint'] = array(
			'@type'       => 'ContactPoint',
			'telephone'   => $phone,
			'contactType' => 'customer service',
			'areaServed'  => 'CN',
			'availableLanguage' => array( 'Chinese' ),
		);
	}

	if ( ! empty( $same_as ) ) {
		$organization['sameAs'] = $same_as;
	}

	$graph = array(
		'@context' => 'https://schema.org',
		'@graph'   => array(
			$organization,
			array(
				'@type'           => 'WebSite',
				'@id'             => $org_url . '#website',
				'url'             => $org_url,
				'name'            => $org_name,
				'inLanguage'      => get_bloginfo( 'language' ) ? get_bloginfo( 'language' ) : 'zh-CN',
				'publisher'       => array( '@id' => $org_url . '#organization' ),
			),
		),
	);

	echo "\n<script type=\"application/ld+json\">"
		. wp_json_encode( $graph, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES )
		. "</script>\n";
}, 20 );

/**
 * 四、在文章/页面输出 FAQPage 的辅助函数（可选）。
 *
 * 示例（在页面模板或短代码中调用）：
 *   if ( function_exists( 'geo_kit_render_faq_schema' ) ) {
 *       geo_kit_render_faq_schema( array(
 *           array( 'q' => '做一个官网要多久？', 'a' => '模板站资料齐全后 3-7 个工作日。' ),
 *           array( 'q' => '源码会交付吗？',     'a' => '定制版全站源码与设计稿一并交付。' ),
 *       ) );
 *   }
 *
 * @param array $faqs 二维数组，每项含 q（问题）与 a（纯文本答案）。
 */
function geo_kit_render_faq_schema( $faqs ) {
	if ( ! is_array( $faqs ) || empty( $faqs ) ) {
		return;
	}

	$entities = array();
	foreach ( $faqs as $item ) {
		if ( empty( $item['q'] ) || empty( $item['a'] ) ) {
			continue;
		}
		$entities[] = array(
			'@type'          => 'Question',
			'name'           => sanitize_text_field( $item['q'] ),
			'acceptedAnswer' => array(
				'@type' => 'Answer',
				'text'  => sanitize_textarea_field( $item['a'] ),
			),
		);
	}

	if ( empty( $entities ) ) {
		return;
	}

	$data = array(
		'@context'   => 'https://schema.org',
		'@type'      => 'FAQPage',
		'mainEntity' => $entities,
	);

	echo '<script type="application/ld+json">'
		. wp_json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES )
		. '</script>' . "\n";
}

/**
 * 五、给文章输出带日期的 Article 结构化数据（挂在 wp_head，仅单篇文章/页面）。
 */
add_action( 'wp_head', function () {
	if ( ! is_singular( 'post' ) ) {
		return;
	}

	$org_url = home_url( '/' );
	$data    = array(
		'@context'         => 'https://schema.org',
		'@type'            => 'Article',
		'headline'         => get_the_title(),
		'datePublished'    => get_the_date( 'c' ),
		'dateModified'     => get_the_modified_date( 'c' ),
		'mainEntityOfPage' => array(
			'@type' => 'WebPage',
			'@id'   => get_permalink(),
		),
		'author' => array(
			'@type' => 'Organization',
			'name'  => get_bloginfo( 'name' ),
			'url'   => $org_url,
		),
		'publisher' => array(
			'@type' => 'Organization',
			'name'  => get_bloginfo( 'name' ),
		),
	);

	echo '<script type="application/ld+json">'
		. wp_json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES )
		. '</script>' . "\n";
}, 21 );
