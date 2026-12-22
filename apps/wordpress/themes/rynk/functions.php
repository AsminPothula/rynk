<?php
/**
 * Theme bootstrap for rynk.ai.
 *
 * @package rynk-ai
 */

declare( strict_types = 1 );

require_once get_theme_file_path( 'inc/icons.php' );
require_once get_theme_file_path( 'inc/tints.php' );
require_once get_theme_file_path( 'inc/content.php' );
require_once get_theme_file_path( 'inc/components.php' );

/**
 * The marketing pages, keyed by slug.
 *
 * Slug => [ page title, page-template file ]. Used both by the nav and by
 * the one-time page scaffolding on theme activation, so the two can never
 * drift apart.
 *
 * @return array<string, array{title: string, template: string}>
 */
function rynk_pages(): array {
	return array(
		'how-it-works'   => array(
			'title'    => 'How it works',
			'template' => 'page-templates/how-it-works.php',
		),
		'pricing'        => array(
			'title'    => 'Pricing',
			'template' => 'page-templates/pricing.php',
		),
		'about'          => array(
			'title'    => 'About',
			'template' => 'page-templates/about.php',
		),
		'blog'           => array(
			'title'    => 'Blog',
			'template' => 'page-templates/blog-hub.php',
		),
		'blog/how-to-search-for-a-keyword-on-a-web-page' => array(
			'title'    => 'How to Search for a Keyword on a Web Page',
			'template' => 'page-templates/blog-post-how-to-search-keyword.php',
		),
		'blog/ai-powered-content-generation-for-seo' => array(
			'title'    => 'AI-Powered Content Generation for SEO: What It Is and How Small Businesses Use It',
			'template' => 'page-templates/blog-post-ai-powered-content-generation.php',
		),
		'blog/generative-engine-optimization' => array(
			'title'    => 'Generative Engine Optimization (GEO) for Local Businesses',
			'template' => 'page-templates/generative-engine-optimization.php',
		),
		'blog/seo-for-restaurants' => array(
			'title'    => 'SEO for Restaurants: Get Found When Customers Search',
			'template' => 'page-templates/seo-for-restaurants.php',
		),
		'blog/automated-seo-for-small-business' => array(
			'title'    => 'Automated SEO for Small Business',
			'template' => 'page-templates/automated-seo-for-small-business.php',
		),
		'blog/seo-for-salons' => array(
			'title'    => 'SEO for Salons and Spas: Rank Higher, Book More',
			'template' => 'page-templates/seo-for-salons.php',
		),
		'blog/why-isnt-my-business-showing-up-on-google' => array(
			'title'    => 'Why Isn\'t My Business Showing Up on Google?',
			'template' => 'page-templates/why-isnt-my-business-showing-up-on-google.php',
		),
		'blog/schema-markup-tool' => array(
			'title'    => 'Schema Markup Tool for Small Business',
			'template' => 'page-templates/schema-markup-tool.php',
		),
		'blog/rynk-vs-semrush' => array(
			'title'    => 'Rynk vs Semrush: Which Is Right for a Small Local Business?',
			'template' => 'page-templates/rynk-vs-semrush.php',
		),
		'blog/answer-engine-optimization' => array(
			'title'    => 'Answer Engine Optimization (AEO) for Small Business',
			'template' => 'page-templates/blog-answer-engine-optimization.php',
		),
		'blog/ai-content-strategy' => array(
			'title'    => 'AI Content Strategy for Local Businesses',
			'template' => 'page-templates/blog-ai-content-strategy.php',
		),
		'blog/seo-for-clinics' => array(
			'title'    => 'SEO for Clinics and Healthcare Practices',
			'template' => 'page-templates/seo-for-clinics.php',
		),
		'blog/seo-for-auto-shops' => array(
			'title'    => 'SEO for Auto Shops and Detailers',
			'template' => 'page-templates/seo-for-auto-shops.php',
		),
		'blog/google-business-profile-optimization' => array(
			'title'    => 'Google Business Profile Optimization for Small Business',
			'template' => 'page-templates/blog-google-business-profile-optimization.php',
		),
		'blog/ai-powered-seo-tool' => array(
			'title'    => 'AI-Powered SEO Tool for Small Business',
			'template' => 'page-templates/blog-ai-powered-seo-tool.php',
		),
		'blog/content-scaling' => array(
			'title'    => 'Content Scaling for Local Businesses: How to Publish More Without Doing More',
			'template' => 'page-templates/blog-content-scaling.php',
		),
		'blog/local-business-seo-software' => array(
			'title'    => 'Local Business SEO Software: What to Look For',
			'template' => 'page-templates/blog-local-business-seo-software.php',
		),
		'blog/how-to-get-local-business-found-on-google' => array(
			'title'    => 'How to Get Your Small Local Business Found on Google',
			'template' => 'page-templates/blog-how-to-get-local-business-found-on-google.php',
		),
		'blog/rynk-vs-ahrefs' => array(
			'title'    => 'Rynk vs Ahrefs and Other SEO Tools: Which Is Right for a Local Business?',
			'template' => 'page-templates/blog-rynk-vs-ahrefs.php',
		),
		// Placeholder pages — live until the real destinations ship. The app,
		// sign-in, and free-scan CTAs all land on a "Coming soon" screen rather
		// than a dead link.
		'app'            => array(
			'title'    => 'Dashboard',
			'template' => 'page-templates/coming-soon.php',
		),
		'sign-in'        => array(
			'title'    => 'Sign in',
			'template' => 'page-templates/coming-soon.php',
		),
		'privacy-policy' => array(
			'title'    => 'Privacy Policy and Agreement',
			'template' => 'page-templates/privacy-policy.php',
		),
	);
}

/**
 * Header nav links — slug => label. Mirrors `NAV_LINKS` in PublicHeader.
 *
 * @return array<string, string>
 */
function rynk_nav_links(): array {
	return array(
		'how-it-works' => 'How it works',
		'pricing'      => 'Pricing',
		'about'        => 'About',
		'blog'         => 'Blog',
	);
}

/**
 * Nav link classes, with the current page highlighted.
 *
 * The React version compared `usePathname()` to the href. WordPress knows
 * which page is being rendered, so the active state is resolved server-side
 * and needs no JavaScript.
 *
 * @param string $slug Page slug the link points at.
 * @return string Tailwind classes.
 */
function rynk_nav_link_class( string $slug ): string {
	$is_active = is_page( $slug );

	// Also highlight "Blog" when viewing any blog child page.
	if ( 'blog' === $slug && (
		is_page_template( 'page-templates/blog-post-how-to-search-keyword.php' ) ||
		is_page_template( 'page-templates/blog-post-ai-powered-content-generation.php' ) ||
		is_page_template( 'page-templates/why-isnt-my-business-showing-up-on-google.php' ) ||
		is_page_template( 'page-templates/generative-engine-optimization.php' ) ||
		is_page_template( 'page-templates/automated-seo-for-small-business.php' ) ||
		is_page_template( 'page-templates/schema-markup-tool.php' ) ||
		is_page_template( 'page-templates/rynk-vs-semrush.php' ) ||
		is_page_template( 'page-templates/seo-for-restaurants.php' ) ||
		is_page_template( 'page-templates/seo-for-salons.php' ) ||
		is_page_template( 'page-templates/seo-for-clinics.php' ) ||
		is_page_template( 'page-templates/seo-for-auto-shops.php' ) ||
		is_page_template( 'page-templates/blog-answer-engine-optimization.php' ) ||
		is_page_template( 'page-templates/blog-ai-content-strategy.php' ) ||
		is_page_template( 'page-templates/blog-google-business-profile-optimization.php' ) ||
		is_page_template( 'page-templates/blog-ai-powered-seo-tool.php' ) ||
		is_page_template( 'page-templates/blog-content-scaling.php' ) ||
		is_page_template( 'page-templates/blog-local-business-seo-software.php' ) ||
		is_page_template( 'page-templates/blog-how-to-get-local-business-found-on-google.php' ) ||
		is_page_template( 'page-templates/blog-rynk-vs-ahrefs.php' )
	) ) {
		$is_active = true;
	}

	return 'font-serif text-[16px] transition-colors ' . (
		$is_active ? 'text-brand-text' : 'text-brand-textMute hover:text-brand-text'
	);
}

/**
 * URL into the rynk client app (the separate dashboard SPA) — e.g. the
 * "Try rynk" instant-scan page at /try.
 *
 * The dashboard lives on its own host. Defaults to the deployed app
 * (https://app.rynk.ai). Override with a RYNK_APP_URL constant for other
 * environments (e.g. define('RYNK_APP_URL','http://localhost:3021') for local
 * dev). We default in the theme because WP Engine doesn't allow editing
 * wp-config on the managed install.
 *
 * @param string $path Path within the app, e.g. "/try".
 * @return string
 */
function rynk_app_url( string $path = '' ): string {
	$base = defined( 'RYNK_APP_URL' ) ? (string) RYNK_APP_URL : 'https://app.rynk.ai';
	return rtrim( $base, '/' ) . '/' . ltrim( $path, '/' );
}

/**
 * Theme supports.
 *
 * @return void
 */
function rynk_theme_setup(): void {
	add_theme_support( 'title-tag' );

	// Browser-tab title uses a plain hyphen, e.g. "Pricing - Rynk AI".
	add_filter( 'document_title_separator', 'rynk_title_separator' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array( 'search-form', 'gallery', 'caption', 'style', 'script' )
	);
}
add_action( 'after_setup_theme', 'rynk_theme_setup' );

/**
 * Force a plain hyphen as the document-title separator.
 *
 * WordPress joins the page title and site name in the <title> tag (shown on the
 * browser tab and in Google results). This keeps that separator a normal
 * hyphen instead of a dash.
 *
 * @return string
 */
function rynk_title_separator(): string {
	return '-';
}

/**
 * Keyword-rich <title> overrides for specific page templates.
 *
 * @param string $title Default document title.
 * @return string
 */
function rynk_about_document_title( string $title ): string {
	if ( is_front_page() ) {
		return 'Rynk AI: Automated SEO Platform for Small Businesses';
	}
	if ( is_page_template( 'page-templates/about.php' ) ) {
		return 'About Rynk: AI SEO and AEO Software for Local Businesses';
	}
	if ( is_page_template( 'page-templates/how-it-works.php' ) ) {
		return 'How Rynk Works: AI Search Engine Optimization on Autopilot';
	}
	if ( is_page_template( 'page-templates/pricing.php' ) ) {
		return 'Rynk Pricing: Affordable SEO Automation for Small Business';
	}
	if ( is_page_template( 'page-templates/blog-post-how-to-search-keyword.php' ) ) {
		return 'How to Search for a Keyword on a Web Page | Rynk AI';
	}
	if ( is_page_template( 'page-templates/blog-hub.php' ) ) {
		return 'Rynk Blog: SEO and AI Search Guides for Local Businesses';
	}
	if ( is_page_template( 'page-templates/blog-post-ai-powered-content-generation.php' ) ) {
		return 'AI-Powered Content Generation for SEO | Rynk AI';
	}
	if ( is_page_template( 'page-templates/generative-engine-optimization.php' ) ) {
		return 'Generative Engine Optimization (GEO) for Local Businesses | Rynk AI';
	}
	if ( is_page_template( 'page-templates/seo-for-restaurants.php' ) ) {
		return 'SEO for Restaurants: Get Found on Google and AI Search | Rynk AI';
	}
	if ( is_page_template( 'page-templates/seo-for-salons.php' ) ) {
		return 'SEO for Salons and Spas: Rank Higher and Book More | Rynk AI';
	}
	if ( is_page_template( 'page-templates/seo-for-clinics.php' ) ) {
		return 'SEO for Clinics and Healthcare Practices | Rynk AI';
	}
	if ( is_page_template( 'page-templates/seo-for-auto-shops.php' ) ) {
		return 'SEO for Auto Shops and Detailers | Rynk AI';
	}
	if ( is_page_template( 'page-templates/why-isnt-my-business-showing-up-on-google.php' ) ) {
		return 'Why Isn\'t My Business Showing Up on Google? | Rynk AI';
	}
	if ( is_page_template( 'page-templates/schema-markup-tool.php' ) ) {
		return 'Schema Markup Tool for Small Business | Rynk AI';
	}
	if ( is_page_template( 'page-templates/rynk-vs-semrush.php' ) ) {
		return 'Rynk vs Semrush for Small Business: A Straightforward Comparison | Rynk AI';
	}
	if ( is_page_template( 'page-templates/automated-seo-for-small-business.php' ) ) {
		return 'Automated SEO for Small Business: Done-for-You SEO | Rynk AI';
	}
	if ( is_page_template( 'page-templates/blog-answer-engine-optimization.php' ) ) {
		return 'Answer Engine Optimization (AEO) for Small Business | Rynk AI';
	}
	if ( is_page_template( 'page-templates/blog-ai-content-strategy.php' ) ) {
		return 'AI Content Strategy for Local Businesses | Rynk AI';
	}
	if ( is_page_template( 'page-templates/blog-google-business-profile-optimization.php' ) ) {
		return 'Google Business Profile Optimization for Small Business | Rynk AI';
	}
	if ( is_page_template( 'page-templates/blog-ai-powered-seo-tool.php' ) ) {
		return 'AI-Powered SEO Tool for Small Business | Rynk AI';
	}
	if ( is_page_template( 'page-templates/blog-content-scaling.php' ) ) {
		return 'Content Scaling for Local Businesses | Rynk AI';
	}
	if ( is_page_template( 'page-templates/blog-local-business-seo-software.php' ) ) {
		return 'Local Business SEO Software: What to Look For | Rynk AI';
	}
	if ( is_page_template( 'page-templates/blog-how-to-get-local-business-found-on-google.php' ) ) {
		return 'How to Get Your Small Local Business Found on Google | Rynk AI';
	}
	if ( is_page_template( 'page-templates/blog-rynk-vs-ahrefs.php' ) ) {
		return 'Rynk vs Ahrefs for Small Local Business | Rynk AI';
	}
	return $title;
}
add_filter( 'pre_get_document_title', 'rynk_about_document_title' );

/**
 * Version an asset by its mtime so a rebuilt stylesheet is never cached.
 *
 * @param string $relative Theme-relative path.
 * @return string
 */
function rynk_asset_version( string $relative ): string {
	$path = get_theme_file_path( $relative );

	return file_exists( $path ) ? (string) filemtime( $path ) : '1.0.0';
}

/**
 * Front-end styles and scripts.
 *
 * `fonts.css` carries the self-hosted @font-face rules (Fraunces, Geist,
 * Geist Mono) and must load before the Tailwind build, which references the
 * families through the same CSS variables the Next.js app used.
 *
 * @return void
 */
function rynk_enqueue_assets(): void {
	wp_enqueue_style(
		'rynk-fonts',
		get_theme_file_uri( 'assets/css/fonts.css' ),
		array(),
		rynk_asset_version( 'assets/css/fonts.css' )
	);

	wp_enqueue_style(
		'rynk-theme',
		get_theme_file_uri( 'assets/css/theme.css' ),
		array( 'rynk-fonts' ),
		rynk_asset_version( 'assets/css/theme.css' )
	);

	wp_enqueue_script(
		'rynk-nav',
		get_theme_file_uri( 'assets/js/nav.js' ),
		array(),
		rynk_asset_version( 'assets/js/nav.js' ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'rynk_enqueue_assets' );

// Defer the non-critical nav script so it stays off the render-blocking path.
add_filter(
	'wp_script_attributes',
	static function ( array $attr ): array {
		if ( isset( $attr['id'] ) && str_starts_with( (string) $attr['id'], 'rynk-nav' ) ) {
			$attr['defer'] = true;
		}
		return $attr;
	}
);

/**
 * Confirm that WordPress's native lazy-loading is enabled for all img tags.
 *
 * WordPress 5.5+ adds loading="lazy" to images automatically. This filter
 * makes the opt-in explicit and ensures it cannot be disabled by another
 * plugin or theme for the contexts we care about.
 *
 * @param bool|string $default  Current default (true = lazy, false = off, 'lazy' = lazy).
 * @param string      $tag_name The HTML tag being evaluated.
 * @param string      $context  The context in which the tag appears.
 * @return bool|string
 */
function rynk_enable_lazy_loading( $default, string $tag_name, string $context ): bool|string {
	if ( 'img' === $tag_name ) {
		return true;
	}
	return $default;
}
add_filter( 'wp_lazy_loading_enabled', 'rynk_enable_lazy_loading', 10, 3 );

/**
 * Drop WordPress's default block and emoji styles on the front end.
 *
 * These pages are hand-built templates with no block content, so the block
 * library CSS only adds weight and competes with Tailwind's reset.
 *
 * @return void
 */
function rynk_dequeue_default_styles(): void {
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'wp-block-library-theme' );
	wp_dequeue_style( 'global-styles' );
	wp_dequeue_style( 'classic-theme-styles' );
}
add_action( 'wp_enqueue_scripts', 'rynk_dequeue_default_styles', 100 );

remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );

/**
 * Emit the rynk favicon / browser-tab icon.
 *
 * Uses the theme's own icon assets (assets/img/favicon-*.png) so no WordPress
 * "Site Icon" needs to be set in the admin — the tab icon ships with the theme.
 * Each file is a navy rounded-square with the rynk "R" mark. Guarded so the
 * head stays clean if the assets are ever missing.
 *
 * @return void
 */
function rynk_favicon_links(): void {
	$icons = array(
		'32'  => 'assets/img/favicon-32.png',
		'180' => 'assets/img/favicon-180.png',
		'512' => 'assets/img/favicon-512.png',
	);
	if ( ! file_exists( get_theme_file_path( $icons['512'] ) ) ) {
		return;
	}
	printf(
		'<link rel="icon" type="image/png" sizes="32x32" href="%s" />' . "\n",
		esc_url( get_theme_file_uri( $icons['32'] ) )
	);
	printf(
		'<link rel="icon" type="image/png" sizes="512x512" href="%s" />' . "\n",
		esc_url( get_theme_file_uri( $icons['512'] ) )
	);
	printf(
		'<link rel="apple-touch-icon" sizes="180x180" href="%s" />' . "\n",
		esc_url( get_theme_file_uri( $icons['180'] ) )
	);
}
add_action( 'wp_head', 'rynk_favicon_links', 5 );

/**
 * Output a meta description (+ og:description) so search engines don't write
 * their own. Per-page copy for the pages that matter most.
 *
 * @return void
 */
function rynk_meta_description(): void {
	$desc = '';
	if ( is_front_page() ) {
		$desc = 'Rynk audits your site, applies technical fixes, and publishes content that ranks on Google and gets cited by ChatGPT and Perplexity. No SEO knowledge needed.';
	} elseif ( is_page_template( 'page-templates/how-it-works.php' ) ) {
		$desc = 'Rynk audits, fixes, generates, and publishes SEO content automatically each month. See how local businesses rank on Google and get cited by AI assistants like ChatGPT.';
	} elseif ( is_page_template( 'page-templates/about.php' ) ) {
		$desc = 'Rynk automates SEO, AEO, and GEO for salons, restaurants, clinics, and local service providers. No agency, no jargon, no manual work. Built for owners with 1-20 employees.';
	} elseif ( is_page_template( 'page-templates/pricing.php' ) ) {
		$desc = 'Plans from $149 per month. Rynk handles technical fixes, keyword pages, and AI-search optimization for your local business. No agency needed. Cancel anytime.';
	} elseif ( is_page_template( 'page-templates/blog-post-how-to-search-keyword.php' ) ) {
		$desc = 'Learn how to search for a keyword on any web page in seconds, what the results mean for your SEO, and how Rynk automatically tracks every keyword across your site.';
	} elseif ( is_page_template( 'page-templates/blog-hub.php' ) ) {
		$desc = 'Practical guides on AI search engine optimization, automated SEO, and getting your small business found on Google and inside ChatGPT, Perplexity, and AI Overviews.';
	} elseif ( is_page_template( 'page-templates/blog-post-ai-powered-content-generation.php' ) ) {
		$desc = 'AI-powered content generation helps small businesses publish SEO-optimized pages and blog posts automatically. See how Rynk writes and publishes content that ranks on Google and gets cited by AI assistants.';
	} elseif ( is_page_template( 'page-templates/generative-engine-optimization.php' ) ) {
		$desc = 'GEO helps local businesses get cited in AI-generated answers from ChatGPT, Gemini, and Perplexity. Rynk automates GEO alongside SEO so you rank on Google and AI search.';
	} elseif ( is_page_template( 'page-templates/seo-for-restaurants.php' ) ) {
		$desc = 'Rynk automates SEO for restaurants - fixing technical issues, publishing optimized pages, and getting your business cited in ChatGPT and Google AI Overviews automatically.';
	} elseif ( is_page_template( 'page-templates/seo-for-salons.php' ) ) {
		$desc = 'Rynk automates SEO for salons and spas - fixing technical gaps, publishing optimized pages, and getting your business found on Google Maps and AI search automatically.';
	} elseif ( is_page_template( 'page-templates/seo-for-clinics.php' ) ) {
		$desc = 'Rynk automates SEO for small clinics and healthcare practices - fixing technical gaps, publishing optimized pages, and getting your practice found on Google and AI search.';
	} elseif ( is_page_template( 'page-templates/seo-for-auto-shops.php' ) ) {
		$desc = 'Rynk automates SEO for auto shops, detailers, and mechanics - publishing optimized pages and getting your business found on Google and AI assistants like ChatGPT automatically.';
	} elseif ( is_page_template( 'page-templates/why-isnt-my-business-showing-up-on-google.php' ) ) {
		$desc = 'If your business isn\'t showing up on Google, here are the most common reasons why - and how Rynk fixes them automatically for small local businesses.';
	} elseif ( is_page_template( 'page-templates/schema-markup-tool.php' ) ) {
		$desc = 'Rynk adds schema markup to your small business website automatically - LocalBusiness, FAQPage, Article, and more - so Google and AI assistants can cite your business.';
	} elseif ( is_page_template( 'page-templates/rynk-vs-semrush.php' ) ) {
		$desc = 'Semrush shows you what to fix. Rynk fixes it and publishes the content for you. See how the two tools compare for a small local business with no in-house SEO team.';
	} elseif ( is_page_template( 'page-templates/automated-seo-for-small-business.php' ) ) {
		$desc = 'Rynk automates SEO for local service providers with no marketing help, auditing, fixing, and publishing content every month. No agency, no SEO knowledge needed.';
	} elseif ( is_page_template( 'page-templates/blog-answer-engine-optimization.php' ) ) {
		$desc = 'AEO helps local businesses get cited in ChatGPT, Perplexity, and Google AI Overviews. Rynk automates AEO so your business shows up in AI-generated answers, not just search results.';
	} elseif ( is_page_template( 'page-templates/blog-ai-content-strategy.php' ) ) {
		$desc = 'A practical AI content strategy for small local businesses: what to publish, how often, and how Rynk does it automatically so you rank on Google and get cited by ChatGPT.';
	} elseif ( is_page_template( 'page-templates/blog-google-business-profile-optimization.php' ) ) {
		$desc = 'A fully optimized Google Business Profile helps local businesses rank on Google Maps and get cited in AI search. Rynk reinforces your GBP signals automatically each month.';
	} elseif ( is_page_template( 'page-templates/blog-ai-powered-seo-tool.php' ) ) {
		$desc = 'Rynk is the AI-powered SEO tool built for local small businesses. It audits your site, applies fixes, and publishes content automatically. No SEO knowledge needed.';
	} elseif ( is_page_template( 'page-templates/blog-content-scaling.php' ) ) {
		$desc = 'Content scaling means publishing more optimized pages each month without more work. Rynk automates content scaling for local small businesses so your site keeps growing.';
	} elseif ( is_page_template( 'page-templates/blog-local-business-seo-software.php' ) ) {
		$desc = 'The right local business SEO software does the work for you, not just tells you what to do. See what to look for and how Rynk compares for hyperlocal small businesses.';
	} elseif ( is_page_template( 'page-templates/blog-how-to-get-local-business-found-on-google.php' ) ) {
		$desc = 'A plain-language guide for local business owners on exactly why Google is not showing your business and what fixes it. No SEO jargon, no agency required.';
	} elseif ( is_page_template( 'page-templates/blog-rynk-vs-ahrefs.php' ) ) {
		$desc = 'Ahrefs is a powerful SEO research tool built for professionals. Rynk does the work for you. See how they compare for a local business with no in-house SEO team.';
	}
	if ( '' === $desc ) {
		return;
	}
	printf( '<meta name="description" content="%s" />' . "\n", esc_attr( $desc ) );
	printf( '<meta property="og:description" content="%s" />' . "\n", esc_attr( $desc ) );
}
add_action( 'wp_head', 'rynk_meta_description', 1 );

/**
 * Output a noindex meta tag for thin auto-generated WordPress archive pages.
 *
 * The uncategorized category archive and the machine author archive both
 * surface placeholder content that provides no value to visitors or search
 * engines. Marking them noindex stops Googlebot from indexing those URLs
 * without needing a plugin.
 *
 * @return void
 */
function rynk_noindex_thin_archives(): void {
	if ( is_category( 'uncategorized' ) || is_author() ) {
		echo '<meta name="robots" content="noindex, nofollow" />' . "\n";
	}
}
add_action( 'wp_head', 'rynk_noindex_thin_archives', 1 );

/**
 * Emit a canonical <link> tag for thin or duplicate archive URLs.
 *
 * The uncategorized category archive and the machine author archive both
 * surface placeholder content under URLs that duplicate the blog index.
 * Pointing them at the real blog index prevents search engines indexing
 * thin duplicate pages.
 *
 * @return void
 */
function rynk_archive_canonical(): void {
	if ( is_category( 'uncategorized' ) || is_author( 'rynkai' ) ) {
		printf(
			'<link rel="canonical" href="%s" />' . "\n",
			esc_url( 'https://rynk.ai/blog/' )
		);
	}
}
add_action( 'wp_head', 'rynk_archive_canonical', 1 );

/**
 * Output site-wide JSON-LD structured data blocks.
 *
 * Emits Organization, WebSite, LocalBusiness, Person, Service and SoftwareApplication
 * schema on every page so search engines and AI assistants have a
 * consistent, machine-readable description of Rynk and what it does.
 *
 * @return void
 */
function rynk_structured_data(): void {
	$schemas = array(
		array(
			'@context'    => 'https://schema.org',
			'@type'       => 'Organization',
			'name'        => 'Rynk AI',
			'url'         => 'https://rynk.ai/',
			'description' => 'rynk is an AI-powered SEO, AEO and GEO platform that automatically audits a small local business\'s website, fixes the technical and on-page gaps, and writes and publishes optimized content, so the business gets found on Google and inside AI assistants like ChatGPT, Perplexity and Google\'s AI Overviews. No SEO knowledge, no agency, no manual work.',
		),
		array(
			'@context'        => 'https://schema.org',
			'@type'           => 'WebSite',
			'name'            => 'Rynk AI',
			'url'             => 'https://rynk.ai/',
			'potentialAction' => array(
				'@type'       => 'SearchAction',
				'target'      => array(
					'@type'       => 'EntryPoint',
					'urlTemplate' => 'https://rynk.ai/?s={search_term_string}',
				),
				'query-input' => 'required name=search_term_string',
			),
		),
		array(
			'@context'       => 'https://schema.org',
			'@type'          => 'LocalBusiness',
			'name'           => 'Rynk AI',
			'url'            => 'https://rynk.ai/',
			'additionalType' => 'Software as a Service (SaaS) / AI SEO software',
			'description'    => 'rynk is an AI-powered SEO, AEO and GEO platform that automatically audits a small local business\'s website, fixes the technical and on-page gaps, and writes and publishes optimized content, so the business gets found on Google and inside AI assistants like ChatGPT, Perplexity and Google\'s AI Overviews. No SEO knowledge, no agency, no manual work.',
		),
		array(
			'@context'  => 'https://schema.org',
			'@type'     => 'Person',
			'name'      => 'Rishik Khandavalli, Ashwika Khandavalli',
			'worksFor'  => array(
				'@type' => 'Organization',
				'name'  => 'Rynk AI',
				'url'   => 'https://rynk.ai/',
			),
		),
		array(
			'@context'            => 'https://schema.org',
			'@type'               => 'SoftwareApplication',
			'name'                => 'Rynk AI',
			'url'                 => 'https://rynk.ai/',
			'description'         => 'Rynk is an AI-powered SEO, AEO and GEO platform that audits your website, applies technical and on-page fixes automatically, and generates and publishes optimized content so small local businesses rank on Google and get cited by ChatGPT, Perplexity, and Google AI Overviews.',
			'applicationCategory' => 'BusinessApplication',
			'operatingSystem'     => 'Web',
			'offers'              => array(
				array(
					'@type'              => 'Offer',
					'name'               => 'Gold',
					'price'              => '149',
					'priceCurrency'      => 'USD',
					'priceSpecification' => array(
						'@type'         => 'UnitPriceSpecification',
						'price'         => '149',
						'priceCurrency' => 'USD',
						'unitCode'      => 'MON',
					),
				),
				array(
					'@type'              => 'Offer',
					'name'               => 'Platinum',
					'price'              => '299',
					'priceCurrency'      => 'USD',
					'priceSpecification' => array(
						'@type'         => 'UnitPriceSpecification',
						'price'         => '299',
						'priceCurrency' => 'USD',
						'unitCode'      => 'MON',
					),
				),
			),
			'featureList'         => array(
				'Automated SEO audit',
				'Automated technical SEO fixes',
				'On-page optimization',
				'Structured data and schema markup',
				'AI content generation and publishing',
				'Answer Engine Optimization (AEO)',
				'Generative Engine Optimization (GEO)',
				'Local SEO and Google Business Profile optimization',
				'Keyword research and rank tracking',
				'Continuous monitoring and re-optimization',
			),
			'screenshot'          => 'https://rynk.ai/wp-content/themes/rynk/assets/img/logo.png',
			'publisher'           => array(
				'@type' => 'Organization',
				'name'  => 'Rynk AI',
				'url'   => 'https://rynk.ai/',
			),
		),
		array(
			'@context'    => 'https://schema.org',
			'@type'       => 'Service',
			'name'        => 'AI-Powered SEO Audit and Automated Technical SEO Fixes',
			'description' => 'Rynk performs an AI-powered SEO audit of your website and automatically applies technical SEO fixes - no manual intervention required. Fixes are deployed directly to your site, not just reported.',
			'provider'    => array(
				'@type' => 'Organization',
				'name'  => 'Rynk AI',
				'url'   => 'https://rynk.ai/',
			),
		),
		array(
			'@context'    => 'https://schema.org',
			'@type'       => 'Service',
			'name'        => 'On-Page SEO Optimization',
			'description' => 'Rynk optimizes meta titles, meta descriptions, headings, and internal linking across your website to improve search visibility and click-through rates.',
			'provider'    => array(
				'@type' => 'Organization',
				'name'  => 'Rynk AI',
				'url'   => 'https://rynk.ai/',
			),
		),
		array(
			'@context'    => 'https://schema.org',
			'@type'       => 'Service',
			'name'        => 'Structured Data, AI Content Generation, and Answer Engine Optimization',
			'description' => 'Rynk generates and publishes structured data schema markup, creates AI-optimized content, and implements Answer Engine Optimization (AEO) strategies so your business gets cited in ChatGPT, Perplexity, Google AI Overviews, and other AI assistants.',
			'provider'    => array(
				'@type' => 'Organization',
				'name'  => 'Rynk AI',
				'url'   => 'https://rynk.ai/',
			),
		),
		array(
			'@context'    => 'https://schema.org',
			'@type'       => 'Service',
			'name'        => 'Generative Engine Optimization (GEO)',
			'description' => 'Rynk automates generative engine optimization for local businesses, building the structured content, schema markup, and credibility signals that AI platforms like ChatGPT, Gemini, and Perplexity use to cite businesses in generated answers.',
			'provider'    => array(
				'@type' => 'Organization',
				'name'  => 'Rynk AI',
				'url'   => 'https://rynk.ai/',
			),
		),
		array(
			'@context'    => 'https://schema.org',
			'@type'       => 'Service',
			'name'        => 'SEO for Restaurants',
			'description' => 'Rynk automates SEO for restaurants, publishing optimized pages targeting local searches, adding Restaurant and Menu schema markup, and building the AI-search signals that get your business cited by ChatGPT and Perplexity.',
			'provider'    => array(
				'@type' => 'Organization',
				'name'  => 'Rynk AI',
				'url'   => 'https://rynk.ai/',
			),
		),
		array(
			'@context'    => 'https://schema.org',
			'@type'       => 'Service',
			'name'        => 'SEO for Salons and Spas',
			'description' => 'Rynk automates SEO for salons and spas, publishing service-specific pages, adding LocalBusiness and Service schema markup, and building the signals that get your business found on Google Maps and cited by AI assistants.',
			'provider'    => array(
				'@type' => 'Organization',
				'name'  => 'Rynk AI',
				'url'   => 'https://rynk.ai/',
			),
		),
		array(
			'@context'    => 'https://schema.org',
			'@type'       => 'Service',
			'name'        => 'SEO for Clinics and Healthcare Practices',
			'description' => 'Rynk automates SEO for small clinics and healthcare practices, publishing service-specific pages, adding MedicalBusiness and LocalBusiness schema markup, and building the signals that get your practice found on Google Maps and cited by AI assistants.',
			'provider'    => array(
				'@type' => 'Organization',
				'name'  => 'Rynk AI',
				'url'   => 'https://rynk.ai/',
			),
		),
		array(
			'@context'    => 'https://schema.org',
			'@type'       => 'Service',
			'name'        => 'SEO for Auto Shops and Detailers',
			'description' => 'Rynk automates SEO for auto shops, detailers, and mechanics, publishing service-specific pages, adding LocalBusiness and AutoRepair schema markup, and building the signals that get your shop found on Google Maps and cited by AI assistants.',
			'provider'    => array(
				'@type' => 'Organization',
				'name'  => 'Rynk AI',
				'url'   => 'https://rynk.ai/',
			),
		),
		array(
			'@context'    => 'https://schema.org',
			'@type'       => 'Service',
			'name'        => 'Schema Markup Tool for Small Business',
			'description' => 'Rynk adds schema markup to small business websites automatically - LocalBusiness, FAQPage, Article, Organization, and BreadcrumbList schema applied directly to WordPress each month with no manual work required.',
			'provider'    => array(
				'@type' => 'Organization',
				'name'  => 'Rynk AI',
				'url'   => 'https://rynk.ai/',
			),
		),
		array(
			'@context'    => 'https://schema.org',
			'@type'       => 'Service',
			'name'        => 'Google Business Profile Optimization',
			'description' => 'Rynk strengthens the website signals that feed Google Business Profile rankings, including LocalBusiness schema, consistent entity information, and service-specific content, so local businesses rank higher on Google Maps and get cited in AI-generated recommendations.',
			'provider'    => array(
				'@type' => 'Organization',
				'name'  => 'Rynk AI',
				'url'   => 'https://rynk.ai/',
			),
		),
		array(
			'@context'    => 'https://schema.org',
			'@type'       => 'Service',
			'name'        => 'AI-Powered SEO Tool for Small Business',
			'description' => 'Rynk is an AI-powered SEO tool that audits your website, applies technical fixes, and publishes keyword-targeted content automatically for local small businesses with no marketing team.',
			'provider'    => array(
				'@type' => 'Organization',
				'name'  => 'Rynk AI',
				'url'   => 'https://rynk.ai/',
			),
		),
		array(
			'@context'    => 'https://schema.org',
			'@type'       => 'Service',
			'name'        => 'Content Scaling for Local Businesses',
			'description' => 'Rynk automates content scaling for local small businesses, publishing up to twenty new optimized pages each month targeting local keywords, service queries, and customer questions, so your site grows in visibility every month without any writing or management from you.',
			'provider'    => array(
				'@type' => 'Organization',
				'name'  => 'Rynk AI',
				'url'   => 'https://rynk.ai/',
			),
		),
		array(
			'@context'    => 'https://schema.org',
			'@type'       => 'Service',
			'name'        => 'Local Business SEO Software',
			'description' => 'Rynk is local business SEO software that audits your site, applies fixes, and publishes content automatically each month for hyperlocal small businesses with no in-house marketing team.',
			'provider'    => array(
				'@type' => 'Organization',
				'name'  => 'Rynk AI',
				'url'   => 'https://rynk.ai/',
			),
		),
		array(
			'@context'    => 'https://schema.org',
			'@type'       => 'Service',
			'name'        => 'How to Get Local Business Found on Google',
			'description' => 'Rynk helps small local businesses get found on Google by auditing their site, fixing technical gaps, publishing service-specific content, and reinforcing Google Business Profile signals, all automatically each month with no SEO knowledge required.',
			'provider'    => array(
				'@type' => 'Organization',
				'name'  => 'Rynk AI',
				'url'   => 'https://rynk.ai/',
			),
		),
	);

	foreach ( $schemas as $schema ) {
		printf(
			'<script type="application/ld+json">%s</script>' . "\n",
			wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT )
		);
	}
}
add_action( 'wp_head', 'rynk_structured_data', 10 );

/**
 * Output BreadcrumbList JSON-LD for singular blog posts.
 *
 * Fires on every single post so individual blog articles each carry their
 * own breadcrumb trail: Home > Blog > Post Title.
 *
 * For specific posts, a canonical breadcrumb name is used to match the
 * action requirement.
 *
 * @return void
 */
function rynk_post_breadcrumb_schema(): void {
	if ( ! is_singular( 'post' ) ) {
		return;
	}

	$post  = get_queried_object();
	$title = ( $post instanceof WP_Post ) ? get_the_title( $post ) : '';
	$url   = ( $post instanceof WP_Post ) ? get_permalink( $post ) : '';
	$slug  = ( $post instanceof WP_Post ) ? $post->post_name : '';

	if ( ! $title || ! $url ) {
		return;
	}

	// Map specific post slugs to their canonical breadcrumb names.
	$breadcrumb_name_map = array(
		'why-isnt-my-business-showing-up-on-google' => 'Why Isnt My Business Showing Up On Google',
	);

	$breadcrumb_name = isset( $breadcrumb_name_map[ $slug ] )
		? $breadcrumb_name_map[ $slug ]
		: $title;

	$schema = array(
		'@context'        => 'https://schema.org',
		'@type'           => 'BreadcrumbList',
		'itemListElement' => array(
			array(
				'@type'    => 'ListItem',
				'position' => 1,
				'name'     => 'Home',
				'item'     => 'https://rynk.ai/',
			),
			array(
				'@type'    => 'ListItem',
				'position' => 2,
				'name'     => 'Blog',
				'item'     => 'https://rynk.ai/blog/',
			),
			array(
				'@type'    => 'ListItem',
				'position' => 3,
				'name'     => $breadcrumb_name,
				'item'     => $url,
			),
		),
	);

	printf(
		'<script type="application/ld+json">%s</script>' . "\n",
		wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT )
	);
}
add_action( 'wp_head', 'rynk_post_breadcrumb_schema', 10 );

/**
 * Output BreadcrumbList JSON-LD for category archive pages.
 *
 * Fires on category archives so pages like /category/uncategorized/ each
 * carry: Home > Category > Term Name.
 *
 * @return void
 */
function rynk_category_breadcrumb_schema(): void {
	if ( ! is_category() ) {
		return;
	}

	$term = get_queried_object();
	if ( ! ( $term instanceof WP_Term ) ) {
		return;
	}

	$term_url  = get_term_link( $term );
	$term_name = $term->name;

	if ( is_wp_error( $term_url ) ) {
		return;
	}

	$schema = array(
		'@context'        => 'https://schema.org',
		'@type'           => 'BreadcrumbList',
		'itemListElement' => array(
			array(
				'@type'    => 'ListItem',
				'position' => 1,
				'name'     => 'Home',
				'item'     => 'https://rynk.ai/',
			),
			array(
				'@type'    => 'ListItem',
				'position' => 2,
				'name'     => 'Category',
				'item'     => 'https://rynk.ai/category/',
			),
			array(
				'@type'    => 'ListItem',
				'position' => 3,
				'name'     => $term_name,
				'item'     => $term_url,
			),
		),
	);

	printf(
		'<script type="application/ld+json">%s</script>' . "\n",
		wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT )
	);
}
add_action( 'wp_head', 'rynk_category_breadcrumb_schema', 10 );

/**
 * Serve a static robots.txt via WordPress when no physical file exists.
 *
 * Blocks Googlebot from wasting crawl budget on thin WordPress default URLs
 * and points crawlers at the sitemap.
 *
 * @return void
 */
function rynk_robots_txt( string $output, bool $public ): string {
	if ( ! $public ) {
		return $output;
	}

	return "User-agent: *\n"
		. "Disallow: /wp-admin/\n"
		. "Disallow: /wp-login.php\n"
		. "Disallow: /xmlrpc.php\n"
		. "Disallow: /hello-world/\n"
		. "Disallow: /sample-page/\n"
		. "Disallow: /category/uncategorized/\n"
		. "Disallow: /author/rynkai/\n"
		. "Allow: /wp-admin/admin-ajax.php\n"
		. "\n"
		. "Sitemap: https://rynk.ai/sitemap.xml\n";
}
add_filter( 'robots_txt', 'rynk_robots_txt', 10, 2 );

/**
 * Serve a hand-crafted sitemap.xml that covers only canonical, indexable pages.
 *
 * Intercepts requests for /sitemap.xml before WordPress serves a 404, outputs
 * the XML directly, and exits. This keeps crawl budget focused on the pages
 * that matter: homepage, how-it-works, pricing, and about.
 *
 * To extend it with blog posts, add <url> entries in the $urls array below.
 *
 * @return void
 */
function rynk_serve_sitemap(): void {
	if ( ! isset( $_SERVER['REQUEST_URI'] ) ) {
		return;
	}

	$uri = strtok( (string) $_SERVER['REQUEST_URI'], '?' );

	if ( '/sitemap.xml' !== $uri ) {
		return;
	}

	$today = gmdate( 'Y-m-d' );

	$urls = array(
		array( 'loc' => 'https://rynk.ai/', 'priority' => '1.0', 'changefreq' => 'weekly' ),
		array( 'loc' => 'https://rynk.ai/how-it-works/', 'priority' => '0.9', 'changefreq' => 'monthly' ),
		array( 'loc' => 'https://rynk.ai/pricing/', 'priority' => '0.9', 'changefreq' => 'monthly' ),
		array( 'loc' => 'https://rynk.ai/about/', 'priority' => '0.8', 'changefreq' => 'monthly' ),
		array( 'loc' => 'https://rynk.ai/blog/', 'priority' => '0.8', 'changefreq' => 'weekly' ),
		array( 'loc' => 'https://rynk.ai/blog/how-to-search-for-a-keyword-on-a-web-page/', 'priority' => '0.7', 'changefreq' => 'monthly' ),
		array( 'loc' => 'https://rynk.ai/blog/ai-powered-content-generation-for-seo/', 'priority' => '0.7', 'changefreq' => 'monthly' ),
		array( 'loc' => 'https://rynk.ai/blog/generative-engine-optimization/', 'priority' => '0.8', 'changefreq' => 'monthly' ),
		array( 'loc' => 'https://rynk.ai/blog/seo-for-restaurants/', 'priority' => '0.8', 'changefreq' => 'monthly' ),
		array( 'loc' => 'https://rynk.ai/blog/seo-for-salons/', 'priority' => '0.8', 'changefreq' => 'monthly' ),
		array( 'loc' => 'https://rynk.ai/blog/seo-for-clinics/', 'priority' => '0.8', 'changefreq' => 'monthly' ),
		array( 'loc' => 'https://rynk.ai/blog/seo-for-auto-shops/', 'priority' => '0.8', 'changefreq' => 'monthly' ),
		array( 'loc' => 'https://rynk.ai/blog/why-isnt-my-business-showing-up-on-google/', 'priority' => '0.8', 'changefreq' => 'monthly' ),
		array( 'loc' => 'https://rynk.ai/blog/automated-seo-for-small-business/', 'priority' => '0.8', 'changefreq' => 'monthly' ),
		array( 'loc' => 'https://rynk.ai/blog/schema-markup-tool/', 'priority' => '0.7', 'changefreq' => 'monthly' ),
		array( 'loc' => 'https://rynk.ai/blog/rynk-vs-semrush/', 'priority' => '0.7', 'changefreq' => 'monthly' ),
		array( 'loc' => 'https://rynk.ai/blog/answer-engine-optimization/', 'priority' => '0.8', 'changefreq' => 'monthly' ),
		array( 'loc' => 'https://rynk.ai/blog/ai-content-strategy/', 'priority' => '0.8', 'changefreq' => 'monthly' ),
		array( 'loc' => 'https://rynk.ai/blog/google-business-profile-optimization/', 'priority' => '0.8', 'changefreq' => 'monthly' ),
		array( 'loc' => 'https://rynk.ai/blog/ai-powered-seo-tool/', 'priority' => '0.8', 'changefreq' => 'monthly' ),
		array( 'loc' => 'https://rynk.ai/blog/content-scaling/', 'priority' => '0.8', 'changefreq' => 'monthly' ),
		array( 'loc' => 'https://rynk.ai/blog/local-business-seo-software/', 'priority' => '0.8', 'changefreq' => 'monthly' ),
		array( 'loc' => 'https://rynk.ai/blog/how-to-get-local-business-found-on-google/', 'priority' => '0.8', 'changefreq' => 'monthly' ),
		array( 'loc' => 'https://rynk.ai/blog/rynk-vs-ahrefs/', 'priority' => '0.7', 'changefreq' => 'monthly' ),
	);

	header( 'Content-Type: application/xml; charset=UTF-8', true, 200 );
	echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
	echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

	foreach ( $urls as $entry ) {
		echo "\t<url>\n";
		echo "\t\t<loc>" . esc_url( $entry['loc'] ) . "</loc>\n";
		echo "\t\t<lastmod>" . esc_html( $today ) . "</lastmod>\n";
		echo "\t\t<changefreq>" . esc_html( $entry['changefreq'] ) . "</changefreq>\n";
		echo "\t\t<priority>" . esc_html( $entry['priority'] ) . "</priority>\n";
		echo "\t</url>\n";
	}

	echo '</urlset>';
	exit;
}
add_action( 'init', 'rynk_serve_sitemap', 1 );

/**
 * Serve llms.txt for AI crawlers.
 *
 * Intercepts requests for /llms.txt and outputs a plain-text file that
 * describes Rynk, lists the canonical pages AI assistants should read, and
 * follows the llms.txt draft spec format.
 *
 * @return void
 */
function rynk_serve_llms_txt(): void {
	if ( ! isset( $_SERVER['REQUEST_URI'] ) ) {
		return;
	}

	$uri = strtok( (string) $_SERVER['REQUEST_URI'], '?' );

	if ( '/llms.txt' !== $uri ) {
		return;
	}

	header( 'Content-Type: text/plain; charset=UTF-8', true, 200 );

	echo "# Rynk AI\n\n";
	echo "> Rynk is an AI-powered SEO, AEO, and GEO platform for small and local businesses. It audits your website, automatically applies technical and on-page fixes, and generates and publishes optimized content so your business ranks on Google and gets cited by AI assistants like ChatGPT, Perplexity, and Google AI Overviews. No SEO expertise, no agency, and no manual work required. Plans start at \$149 per month.\n\n";
	echo "## Business category\n\n";
	echo "SaaS / AI-powered SEO software\n\n";
	echo "## Target audience\n\n";
	echo "Small and local business owners with 1-20 employees who want more customers from search without hiring an SEO agency. Typical customers include salons, restaurants, clinics, auto shops, cleaners, detailers, plumbers, and local service providers.\n\n";
	echo "## What Rynk does\n\n";
	echo "Rynk runs four automated steps each month: audit (full site analysis), fix (technical and on-page corrections applied directly), generate (keyword-targeted pages and blog posts written by AI), and monitor (rank tracking and reporting). It covers three distinct channels: traditional SEO for Google, Answer Engine Optimization (AEO) for citations in ChatGPT and Perplexity, and Generative Engine Optimization (GEO) for AI-generated recommendations of any kind.\n\n";
	echo "## Canonical pages\n\n";
	echo "- [Home](https://rynk.ai/)\n";
	echo "- [How it works](https://rynk.ai/how-it-works/)\n";
	echo "- [Pricing](https://rynk.ai/pricing/)\n";
	echo "- [About](https://rynk.ai/about/)\n\n";
	echo "## Blog\n\n";
	echo "- [Blog](https://rynk.ai/blog/)\n";
	echo "- [How to Get Your Small Local Business Found on Google](https://rynk.ai/blog/how-to-get-local-business-found-on-google/)\n";
	echo "- [Local Business SEO Software: What to Look For](https://rynk.ai/blog/local-business-seo-software/)\n";
	echo "- [Content Scaling for Local Businesses](https://rynk.ai/blog/content-scaling/)\n";
	echo "- [AI-Powered SEO Tool for Small Business](https://rynk.ai/blog/ai-powered-seo-tool/)\n";
	echo "- [Google Business Profile Optimization for Small Business](https://rynk.ai/blog/google-business-profile-optimization/)\n";
	echo "- [AI Content Strategy for Local Businesses](https://rynk.ai/blog/ai-content-strategy/)\n";
	echo "- [Answer Engine Optimization (AEO) for Small Business](https://rynk.ai/blog/answer-engine-optimization/)\n";
	echo "- [Why Isn't My Business Showing Up on Google?](https://rynk.ai/blog/why-isnt-my-business-showing-up-on-google/)\n";
	echo "- [Generative Engine Optimization](https://rynk.ai/blog/generative-engine-optimization/)\n";
	echo "- [Automated SEO for Small Business](https://rynk.ai/blog/automated-seo-for-small-business/)\n";
	echo "- [Schema Markup Tool for Small Business](https://rynk.ai/blog/schema-markup-tool/)\n";
	echo "- [Rynk vs Semrush: Which Is Right for a Small Local Business?](https://rynk.ai/blog/rynk-vs-semrush/)\n";
	echo "- [Rynk vs Ahrefs and Other SEO Tools: Which Is Right for a Local Business?](https://rynk.ai/blog/rynk-vs-ahrefs/)\n";
	echo "- [SEO for Restaurants](https://rynk.ai/blog/seo-for-restaurants/)\n";
	echo "- [SEO for Salons and Spas](https://rynk.ai/blog/seo-for-salons/)\n";
	echo "- [SEO for Clinics and Healthcare Practices](https://rynk.ai/blog/seo-for-clinics/)\n";
	echo "- [SEO for Auto Shops and Detailers](https://rynk.ai/blog/seo-for-auto-shops/)\n";
	echo "- [AI-Powered Content Generation for SEO](https://rynk.ai/blog/ai-powered-content-generation-for-seo/)\n";
	echo "- [How to Search for a Keyword on a Web Page](https://rynk.ai/blog/how-to-search-for-a-keyword-on-a-web-page/)\n\n";
	echo "## Optional\n\n";
	echo "- [Privacy Policy](https://rynk.ai/privacy-policy/)\n";

	exit;
}
add_action( 'init', 'rynk_serve_llms_txt', 1 );

/**
 * 301 redirect /hello-world/ to /blog/ to reclaim crawl budget from the
 * default WordPress placeholder post.
 *
 * @return void
 */
function rynk_redirect_hello_world(): void {
	if ( ! isset( $_SERVER['REQUEST_URI'] ) ) {
		return;
	}

	$uri = strtok( (string) $_SERVER['REQUEST_URI'], '?' );

	if ( '/hello-world/' === $uri ) {
		wp_redirect( 'https://rynk.ai/blog/', 301 );
		exit;
	}
}
add_action( 'template_redirect', 'rynk_redirect_hello_world' );

/**
 * 301 redirect /sample-page/ to the homepage.
 *
 * The default WordPress sample page contains thin placeholder content with no
 * value for visitors or search engines. Redirecting it to the homepage
 * reclaims any crawl budget spent on it and eliminates the unprofessional URL.
 *
 * @return void
 */
function rynk_redirect_sample_page(): void {
	if ( ! isset( $_SERVER['REQUEST_URI'] ) ) {
		return;
	}

	$uri = strtok( (string) $_SERVER['REQUEST_URI'], '?' );

	if ( '/sample-page/' === $uri ) {
		wp_redirect( 'https://rynk.ai/', 301 );
		exit;
	}
}
add_action( 'template_redirect', 'rynk_redirect_sample_page' );

/**
 * Retired blog URL: the page was removed, so send its traffic to the hub.
 *
 * @return void
 */
function rynk_redirect_retired_blog_post(): void {
	if ( ! isset( $_SERVER['REQUEST_URI'] ) ) {
		return;
	}

	$uri = strtok( (string) $_SERVER['REQUEST_URI'], '?' );

	$retired = array(
		'/blog/how-to-check-keyword-ranking-google/',
	);
	if ( in_array( $uri, $retired, true ) ) {
		wp_redirect( home_url( '/blog/' ), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'rynk_redirect_retired_blog_post' );

/**
 * Inject internal links into blog post content at render time.
 *
 * For the two target posts we add a natural in-content anchor by filtering
 * the_content. Each filter fires only on the specific post slug so no other
 * content is affected.
 *
 * @param string $content Post content.
 * @return string
 */
function rynk_inject_internal_links( string $content ): string {
	if ( ! is_singular( 'post' ) ) {
		return $content;
	}

	$post = get_post();
	if ( ! ( $post instanceof WP_Post ) ) {
		return $content;
	}

	$slug = $post->post_name;

	// /blog/why-isnt-my-business-showing-up-on-google/ -> link to /how-it-works/.
	if ( 'why-isnt-my-business-showing-up-on-google' === $slug ) {
		$anchor      = 'how Rynk fixes it automatically';
		$linked      = '<a href="' . esc_url( home_url( '/how-it-works/' ) ) . '" class="text-brand-blueSoft underline underline-offset-2 hover:text-brand-text transition-colors">' . $anchor . '</a>';
		$new_content = str_replace( $anchor, $linked, $content );
		if ( $new_content !== $content ) {
			return $new_content;
		}
		// Anchor text not found verbatim: append a contextual sentence before the closing paragraph.
		$append = '<p>See <a href="' . esc_url( home_url( '/how-it-works/' ) ) . '" class="text-brand-blueSoft underline underline-offset-2 hover:text-brand-text transition-colors">how Rynk fixes it automatically</a> - no manual intervention needed.</p>';
		return $content . $append;
	}

	return $content;
}
add_filter( 'the_content', 'rynk_inject_internal_links' );

/**
 * The guides moved under /blog/ (2026-11-30); send their first URLs there.
 *
 * @return void
 */
function rynk_redirect_moved_guides(): void {
	if ( ! isset( $_SERVER['REQUEST_URI'] ) ) {
		return;
	}

	$slug  = trim( (string) strtok( (string) $_SERVER['REQUEST_URI'], '?' ), '/' );
	$moved = array(
		'why-isnt-my-business-showing-up-on-google',
		'generative-engine-optimization',
		'automated-seo-for-small-business',
		'schema-markup-tool',
		'rynk-vs-semrush',
		'seo-for-restaurants',
		'seo-for-salons',
	);
	if ( in_array( $slug, $moved, true ) ) {
		wp_redirect( home_url( '/blog/' . $slug . '/' ), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'rynk_redirect_moved_guides' );

/**
 * Create the marketing pages and point the front page at the landing template.
 *
 * Runs on activation, and is safe to run again — an existing page with the
 * same slug is reused rather than duplicated.
 *
 * @return void
 */
function rynk_scaffold_pages(): void {
	// Track parent IDs so child pages can be nested correctly.
	$parent_ids = array();

	foreach ( rynk_pages() as $slug => $page ) {
		// Determine parent slug for nested pages (e.g. "blog/some-post" -> parent "blog").
		$parent_id  = 0;
		$page_slug  = $slug;
		$slash_pos  = strpos( $slug, '/' );

		if ( false !== $slash_pos ) {
			$parent_slug = substr( $slug, 0, $slash_pos );
			$page_slug   = substr( $slug, $slash_pos + 1 );
			$parent_id   = $parent_ids[ $parent_slug ] ?? 0;
		}

		$existing = get_page_by_path( $slug );

		$page_id = $existing instanceof WP_Post
			? $existing->ID
			: wp_insert_post(
				array(
					'post_type'    => 'page',
					'post_name'    => $page_slug,
					'post_title'   => $page['title'],
					'post_status'  => 'publish',
					'post_content' => '',
					'post_parent'  => $parent_id,
				)
			);

		if ( is_wp_error( $page_id ) || 0 === $page_id ) {
			continue;
		}

		// Self-heal: force back to published on the intended template.
		if ( $existing instanceof WP_Post && 'publish' !== $existing->post_status ) {
			wp_update_post(
				array(
					'ID'          => $page_id,
					'post_status' => 'publish',
				)
			);
		}

		update_post_meta( $page_id, '_wp_page_template', $page['template'] );
		update_post_meta( $page_id, '_rynk_scaffolded', '1' );

		// Store ID so child pages can reference this as a parent.
		$parent_ids[ $slug ] = $page_id;
	}

	// Landing page — front-page.php renders it; the page exists so the site
	// has a real front page in Settings > Reading rather than a post list.
	$home = get_page_by_path( 'home' );

	$home_id = $home instanceof WP_Post
		? $home->ID
		: wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_name'    => 'home',
				'post_title'   => 'Home',
				'post_status'  => 'publish',
				'post_content' => '',
			)
		);

	if ( ! is_wp_error( $home_id ) && 0 !== $home_id ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $home_id );
	}

	rynk_retire_orphaned_pages();
}
add_action( 'after_switch_theme', 'rynk_scaffold_pages' );

/**
 * Trash pages this theme scaffolded whose template is no longer registered.
 *
 * wp_insert_post() writes a database row that reverting the commit cannot undo,
 * so a removed template used to leave a live page with nothing rendering it.
 * Only rows tagged _rynk_scaffolded are considered, so a client's own pages and
 * anything created before this tagging existed are never touched.
 *
 * @return void
 */
function rynk_retire_orphaned_pages(): void {
	$registered = array_keys( rynk_pages() );

	$owned = get_posts(
		array(
			'post_type'      => 'page',
			'post_status'    => array( 'publish', 'draft', 'pending', 'private' ),
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'meta_key'       => '_rynk_scaffolded',
			'meta_value'     => '1',
		)
	);

	foreach ( $owned as $page_id ) {
		$uri = get_page_uri( $page_id );

		if ( ! is_string( $uri ) || '' === $uri || 'home' === $uri ) {
			continue;
		}

		if ( in_array( $uri, $registered, true ) ) {
			continue;
		}

		// Trash, never delete: recoverable if a template comes back.
		wp_trash_post( $page_id );
	}
}

/**
 * Scaffold version. Bump whenever rynk_pages() gains a page so the new pages
 * are created on the next request without a manual theme re-activation.
 */
const RYNK_SCAFFOLD_VERSION = '29';

/**
 * Re-run scaffolding once after a deploy that changed the page set.
 *
 * On the live site the theme is already active, so `after_switch_theme` never
 * fires again — a freshly added page (privacy policy, the coming-soon pages)
 * would otherwise never be created. This runs `rynk_scaffold_pages()` a single
 * time per version bump, guarded by a stored option so it is a cheap no-op on
 * every other request. Scaffolding itself is idempotent (existing pages are
 * reused, never duplicated).
 *
 * @return void
 */
function rynk_maybe_scaffold_pages(): void {
	if ( get_option( 'rynk_scaffold_version' ) === RYNK_SCAFFOLD_VERSION ) {
		return;
	}

	rynk_scaffold_pages();

	// A page created via wp_insert_post() before the rewrite rules were built
	// can 404 on its pretty permalink for the public until the rules are
	// regenerated. Flush once per version bump so /privacy-policy/ (and any
	// other scaffolded page) resolves for logged-out visitors.
	flush_rewrite_rules( false );

	update_option( 'rynk_scaffold_version', RYNK_SCAFFOLD_VERSION );
}
add_action( 'init', 'rynk_maybe_scaffold_pages' );

/**
 * Blog articles registry — the single source of truth for the blog hub card grid.
 *
 * @return array<int, array<string, string>>
 */
function rynk_blog_articles(): array {
	return array(
		array(
			'path'     => '/blog/rynk-vs-ahrefs/',
			'title'    => 'Rynk vs Ahrefs and Other SEO Tools: Which Is Right for a Local Business?',
			'intro'    => 'For the local service provider who researched Ahrefs and other professional SEO tools and realized they are built for experts, not for a business owner with a full day of actual work ahead.',
			'label'    => 'Comparison',
			'image'    => 'blog-rynk-vs-ahrefs-1.jpg',
			'imageAlt' => 'A small barbershop with two empty barber chairs, mirrors, and shelves of products, warm afternoon light through a window, no people, clean and welcoming',
		),
		array(
			'path'     => '/blog/how-to-get-local-business-found-on-google/',
			'title'    => 'How to Get Your Small Local Business Found on Google',
			'intro'    => 'For the small business owner who has a website, has a Google Business Profile, and still cannot understand why customers are not finding them online.',
			'label'    => 'Guide',
			'image'    => 'blog-how-to-get-local-business-found-on-google-1.jpg',
			'imageAlt' => 'A clean plumbing workshop with copper pipes and fittings organized on a metal workbench under fluorescent lighting, no people, tools laid out neatly',
		),
		array(
			'path'     => '/blog/local-business-seo-software/',
			'title'    => 'Local Business SEO Software: What to Look For',
			'intro'    => 'For the local service provider who has looked at SEO tools and found them either too expensive, too complicated, or too much work to actually use.',
			'label'    => 'Guide',
			'image'    => 'blog-local-business-seo-software-1.jpg',
			'imageAlt' => 'A residential cleaning supplies kit with a mop, bucket, and spray bottles organized neatly on a tiled floor, bright natural light from a window, no people',
		),
		array(
			'path'     => '/blog/content-scaling/',
			'title'    => 'Content Scaling for Local Businesses: How to Publish More Without Doing More',
			'intro'    => 'For the local business owner who understands that more pages means more visibility but has no time, budget, or team to produce them.',
			'label'    => 'Guide',
			'image'    => 'blog-content-scaling-1.jpg',
			'imageAlt' => 'A tidy nail salon station with organized tools, nail polish display, and a clean white surface under bright salon lighting, no clients present',
		),
		array(
			'path'     => '/blog/ai-powered-seo-tool/',
			'title'    => 'AI-Powered SEO Tool for Small Business',
			'intro'    => 'For the small business owner who keeps reading about AI SEO tools but cannot find one that actually does the work instead of handing you a report.',
			'label'    => 'Guide',
			'image'    => 'blog-ai-powered-seo-tool-1.jpg',
			'imageAlt' => 'A clean restaurant kitchen pass-through with two finished dishes ready under warm heat lamps, stainless steel surfaces, no people, well-organized and professional',
		),
		array(
			'path'     => '/blog/google-business-profile-optimization/',
			'title'    => 'Google Business Profile Optimization for Small Business',
			'intro'    => 'For the local service provider who has a Google Business Profile but cannot understand why competitors keep showing up above them on Google Maps.',
			'label'    => 'Guide',
			'image'    => 'blog-google-business-profile-optimization-1.jpg',
			'imageAlt' => 'A well-organized hair salon station with styling tools, product bottles on a shelf, and a clean mirror, warm lighting, no people, shot from directly across the station',
		),
		array(
			'path'     => '/blog/seo-for-auto-shops/',
			'title'    => 'SEO for Auto Shops and Detailers',
			'intro'    => 'For the auto shop owner or mobile detailer who does solid work and has happy customers but cannot figure out why the phone is not ringing from new people.',
			'label'    => 'Industry',
			'image'    => 'blog-seo-for-auto-shops-1.jpg',
			'imageAlt' => 'A clean auto detailing bay with a freshly washed dark vehicle, shelves of detailing products neatly arranged, bright overhead lighting, no people, shot from the side of the bay',
		),
		array(
			'path'     => '/blog/seo-for-clinics/',
			'title'    => 'SEO for Clinics and Healthcare Practices',
			'intro'    => 'For the clinic owner or solo practitioner who delivers excellent care but loses patients to larger practices that rank higher on Google.',
			'label'    => 'Industry',
			'image'    => 'blog-seo-for-clinics-1.jpg',
			'imageAlt' => 'A clean clinic reception area with a tidy desk, a small plant, framed certificates on the wall, and warm lighting, no people present',
		),
		array(
			'path'     => '/blog/ai-content-strategy/',
			'title'    => 'AI Content Strategy for Local Businesses',
			'intro'    => 'For the small business founder without SEO knowledge who knows they need more content but has no idea where to start or what to write.',
			'label'    => 'Guide',
			'image'    => 'blog-ai-content-strategy-1.jpg',
			'imageAlt' => 'A tidy plumbing workshop with copper fittings and tools organized on a metal shelf under warm overhead light, no people, clean and professional',
		),
		array(
			'path'     => '/blog/answer-engine-optimization/',
			'title'    => 'Answer Engine Optimization (AEO) for Small Business',
			'intro'    => 'For the small business founder who has realized customers now ask ChatGPT for recommendations and worries their business is not in those answers.',
			'label'    => 'Guide',
			'image'    => 'blog-answer-engine-optimization-1.jpg',
			'imageAlt' => 'A small auto detailing bay with clean product shelves and a freshly polished vehicle, warm overhead lighting, no people, shot from the side showing organized tools and supplies',
		),
		array(
			'path'     => '/blog/why-isnt-my-business-showing-up-on-google/',
			'title'    => 'Why Isn\'t My Business Showing Up on Google?',
			'intro'    => 'For the local service provider who does solid work, has a website, and still cannot understand why Google is not sending customers their way.',
			'label'    => 'Guide',
			'image'    => 'why-isnt-my-business-showing-up-on-google-1.jpg',
			'imageAlt' => 'A residential cleaning kit with a mop, bucket, and spray bottles organized neatly on a tiled floor, bright natural light from a window, no people',
		),
		array(
			'path'     => '/blog/generative-engine-optimization/',
			'title'    => 'Generative Engine Optimization for Local Businesses',
			'intro'    => 'For the small business founder who has realized customers now ask AI assistants for recommendations and wants to show up in those answers without learning a new discipline.',
			'label'    => 'Guide',
			'image'    => 'generative-engine-optimization-1.jpg',
			'imageAlt' => 'A tidy auto detailing bay with a freshly washed vehicle, clean shelves of detailing products, bright overhead lighting, no people, shot from the side of the bay looking across',
		),
		array(
			'path'     => '/blog/automated-seo-for-small-business/',
			'title'    => 'Automated SEO for Small Business',
			'intro'    => 'For the local service provider with no marketing help who is not sure why the phone is not ringing, and does not have hours each week to spend on SEO.',
			'label'    => 'Guide',
			'image'    => 'automated-seo-for-small-business-1.jpg',
			'imageAlt' => 'A clean plumbing workshop with copper pipes, fittings, and tools laid out on a metal workbench under fluorescent lighting, no people, organized and professional',
		),
		array(
			'path'     => '/blog/schema-markup-tool/',
			'title'    => 'Schema Markup Tool for Small Business',
			'intro'    => 'For the small business owner who has heard that schema markup matters for Google and AI search but has no idea what it is or how to add it.',
			'label'    => 'Guide',
			'image'    => 'schema-markup-tool-1.jpg',
			'imageAlt' => 'A chiropractor\'s reception desk with a tidy appointment book, a small plant, and framed certificates on the wall behind, warm clinic lighting, no people',
		),
		array(
			'path'     => '/blog/rynk-vs-semrush/',
			'title'    => 'Rynk vs Semrush: Which Is Right for a Small Local Business?',
			'intro'    => 'For the small business founder who researched Semrush and realized it shows you what to do but expects you to do it yourself, and who is looking for the alternative.',
			'label'    => 'Comparison',
			'image'    => 'rynk-vs-semrush-1.jpg',
			'imageAlt' => 'A small barbershop interior with two empty barber chairs, mirrors, and shelves of products, warm afternoon light through a window, no people, clean and professional',
		),
		array(
			'path'     => '/blog/seo-for-restaurants/',
			'title'    => 'SEO for Restaurants: Get Found When Customers Search',
			'intro'    => 'For the restaurant owner with great food and genuine reviews who still never shows up when locals search for a place to eat.',
			'label'    => 'Industry',
			'image'    => 'seo-for-restaurants-1.jpg',
			'imageAlt' => 'A restaurant kitchen pass-through with two finished plates ready for service, garnished and plated neatly, warm overhead heat lamps, stainless steel surfaces, no people',
		),
		array(
			'path'     => '/blog/seo-for-salons/',
			'title'    => 'SEO for Salons and Spas: Rank Higher, Book More',
			'intro'    => 'For the salon or spa owner who is excellent at their craft but losing bookings to competitors who rank higher on Google Maps.',
			'label'    => 'Industry',
			'image'    => 'seo-for-salons-1.jpg',
			'imageAlt' => 'A tidy nail salon station with organized tools, nail polish display, and a clean white surface under bright salon lighting, no clients present, professional and welcoming',
		),
		array(
			'path'     => '/blog/how-to-search-for-a-keyword-on-a-web-page/',
			'title'    => 'How to Search for a Keyword on a Web Page (And What It Tells You About Your SEO)',
			'intro'    => 'Finding out whether a keyword actually appears on your page takes about five seconds. Knowing what to do with that information is where most small business owners get stuck.',
			'label'    => 'Guide',
			'image'    => 'blog-how-to-search-for-a-keyword-on-a-web-page-1.jpg',
			'imageAlt' => 'Close-up of a laptop keyboard, a single finger pressing the F key, warm natural side light',
		),
		array(
			'path'     => '/blog/ai-powered-content-generation-for-seo/',
			'title'    => 'AI-Powered Content Generation for SEO: What It Is and How Small Businesses Use It',
			'intro'    => 'Most small businesses know they need more content. Almost none of them have the time to write it. AI-powered content generation closes that gap, but only when it is built around the right keywords and published to the right pages.',
			'label'    => 'Guide',
			'image'    => 'blog-ai-powered-content-generation-for-seo-1.jpg',
			'imageAlt' => 'A tidy home office desk with a laptop, a small succulent plant, and a ceramic mug, warm afternoon light through a window, no screens or writing visible, clean and calm atmosphere',
		),
	);
}