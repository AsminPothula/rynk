<?php
/**
 * Template Name: Rynk Blog - Content Scaling for Local Businesses
 *
 * /blog/content-scaling/
 *
 * @package rynk-ai
 */

get_header();

$image_base = get_theme_file_uri( 'assets/img/rynk/' );
?>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {
      "@type": "ListItem",
      "position": 1,
      "name": "Home",
      "item": "https://rynk.ai/"
    },
    {
      "@type": "ListItem",
      "position": 2,
      "name": "Blog",
      "item": "https://rynk.ai/blog/"
    },
    {
      "@type": "ListItem",
      "position": 3,
      "name": "Content Scaling for Local Businesses",
      "item": "https://rynk.ai/blog/content-scaling/"
    }
  ]
}
</script>

<script type="application/ld+json">
{
	"@context": "https://schema.org",
	"@type": "Article",
	"headline": "Content Scaling for Local Businesses: How to Publish More Without Doing More",
	"description": "Content scaling means publishing more optimized pages each month without more work. Rynk automates content scaling for local small businesses so your site keeps growing.",
	"url": "<?php echo esc_url( home_url( '/blog/content-scaling/' ) ); ?>",
	"publisher": {
		"@type": "Organization",
		"name": "Rynk",
		"url": "https://rynk.ai"
	}
}
</script>

<script type="application/ld+json">
{
	"@context": "https://schema.org",
	"@type": "FAQPage",
	"mainEntity": [
		{
			"@type": "Question",
			"name": "How does content scaling help a local business rank on Google?",
			"acceptedAnswer": {
				"@type": "Answer",
				"text": "Each new page on your site targets a specific search query. The more queries your site covers with dedicated, well-optimized pages, the more searches it can rank for. Rynk publishes up to twenty new pages per month for local businesses, each targeting a different keyword or customer question, without any writing or management from the owner."
			}
		},
		{
			"@type": "Question",
			"name": "What is the difference between AI content generation and regular content writing?",
			"acceptedAnswer": {
				"@type": "Answer",
				"text": "AI content generation uses machine intelligence to research, write, and structure pages at a pace no human writing team could match at this price point. Rynk's AI content generation is built for SEO: every page it produces is keyword-targeted, schema-marked, and structured to rank on Google and get cited by AI assistants, not just to fill the site with text."
			}
		},
		{
			"@type": "Question",
			"name": "How many pages does Rynk publish each month?",
			"acceptedAnswer": {
				"@type": "Answer",
				"text": "The Gold plan publishes ten new pages each month: five hyperlocal pages and five keyword-targeted pages. The Platinum plan doubles that to twenty. Each page is written to rank on Google and to give AI assistants the structured, answer-ready content they need to cite your business."
			}
		},
		{
			"@type": "Question",
			"name": "Does content scaling help with AI search as well as Google?",
			"acceptedAnswer": {
				"@type": "Answer",
				"text": "Yes. AI platforms strongly favor recently updated content when composing recommendations. Rynk's monthly cycle keeps your content fresh by publishing new pages, updating existing ones, and refreshing schema markup each cycle. Your site grows in volume and stays current, which matters more each month as AI search handles a larger share of local searches."
			}
		},
		{
			"@type": "Question",
			"name": "Do I need to write or approve any content?",
			"acceptedAnswer": {
				"@type": "Answer",
				"text": "No. Rynk researches the keywords and questions your customers are searching for, writes the pages that target them, and publishes them directly to your WordPress site every month. You do not write a word and you do not approve a draft. The pages go live and your site grows every month."
			}
		}
	]
}
</script>

<div class="relative text-brand-text overflow-x-hidden">

	<?php // HERO / BREADCRUMB. ?>
	<section class="relative px-6 pt-14 pb-6 md:px-10 md:pt-18 md:pb-8">
		<div class="pointer-events-none absolute inset-0 bg-grid-brand opacity-50" aria-hidden="true"></div>
		<div class="relative mx-auto max-w-screen-xl">

			<nav class="mb-6 flex items-center gap-2 font-mono text-[11px] uppercase tracking-[0.16em] text-brand-textMute" aria-label="Breadcrumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="transition-colors hover:text-brand-text">Home</a>
				<span aria-hidden="true">/</span>
				<a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="transition-colors hover:text-brand-text">Blog</a>
				<span aria-hidden="true">/</span>
				<span class="text-brand-violetSoft">Content Scaling</span>
			</nav>

			<div class="max-w-3xl">
				<p class="font-mono text-[11px] uppercase tracking-[0.2em] text-brand-violetSoft animate-rise">
					Guide
				</p>
				<h1
					class="mt-4 font-serif text-4xl md:text-5xl font-medium leading-[1.08] tracking-tight animate-rise"
					style="animation-delay: 60ms;"
				>
					Content Scaling for Local Businesses: How to Publish More Without Doing More
				</h1>
				<p
					class="mt-6 text-[17px] leading-[1.8] text-brand-textMute animate-rise"
					style="animation-delay: 160ms;"
				>
					For the local business owner who understands that more pages means more visibility but has no time, budget, or team to produce them.
				</p>
			</div>
		</div>
	</section>

	<?php // HERO IMAGE - wide. ?>
	<section class="px-6 pb-4 md:px-10 md:pb-6">
		<div class="mx-auto max-w-screen-xl">
			<figure class="m-0">
				<div class="aspect-[16/7] w-full overflow-hidden rounded-[20px]">
					<img
						src="<?php echo esc_url( $image_base . 'blog-content-scaling-1.jpg' ); ?>"
						alt="A tidy nail salon station with organized tools, nail polish display, and a clean white surface under bright salon lighting, no clients present"
						class="block h-full w-full object-cover"
						loading="eager"
						decoding="async"
					/>
				</div>
				<figcaption class="mt-3 text-center font-mono text-[11px] uppercase tracking-[0.14em] text-brand-textMute">
					A salon that publishes individual pages for each service it offers will appear in far more searches than one that lists everything on a single page.
				</figcaption>
			</figure>
		</div>
	</section>

	<?php // INTRO PARA. ?>
	<section class="px-6 py-8 md:px-10 md:py-10">
		<div class="mx-auto max-w-screen-xl">
			<div class="mx-auto max-w-3xl">
				<p class="text-[16px] leading-[1.8] text-brand-textMute">
					Every service you offer, every question a customer might ask before booking, and every type of customer you serve is a potential page on your website. Each page is an opportunity to rank on Google and get cited by AI assistants. The businesses that build out that content at scale are the ones that dominate local search. The problem for most small businesses is that publishing even a handful of well-optimized pages each month requires hours of writing, research, and technical work they simply do not have.
				</p>
			</div>
		</div>
	</section>

	<?php // H2: What content scaling means for a local business. ?>
	<section class="px-6 py-8 md:px-10 md:py-10">
		<div class="mx-auto max-w-screen-xl">
			<div class="mx-auto max-w-3xl">
				<h2 class="font-serif text-3xl md:text-4xl font-medium tracking-tight text-brand-text">
					What content scaling means for a local business
				</h2>
				<p class="mt-5 text-[16px] leading-[1.8] text-brand-textMute">
					Content scaling is the practice of systematically expanding your website with new, optimized pages on a consistent schedule. For a local business, that means service pages for each treatment or job you offer, FAQ pages that answer common customer questions, and blog posts that build your authority on topics your customers search for. The goal is not to publish for the sake of volume. Every page targets a specific search, answers a specific question, and adds structured signals that make your site more visible on Google and inside AI-generated recommendations.
				</p>
				<p class="mt-4 text-[16px] leading-[1.8] text-brand-textMute">
					A salon with one homepage listing all its services will rank for almost nothing specifically. A salon with individual pages for balayage, gel nails, deep conditioning treatments, and bridal hair will rank for all of them. That is content scaling in practice, and it is the single biggest driver of search visibility for local service businesses.
				</p>
			</div>
		</div>
	</section>

	<?php // H2: Why volume matters. ?>
	<section class="px-6 py-8 md:px-10 md:py-10">
		<div class="mx-auto max-w-screen-xl">
			<div class="mx-auto max-w-3xl">
				<h2 class="font-serif text-3xl md:text-4xl font-medium tracking-tight text-brand-text">
					Why publishing volume matters more than most local businesses realise
				</h2>
				<p class="mt-5 text-[16px] leading-[1.8] text-brand-textMute">
					Google rewards sites that answer questions. A site with ten pages gives Google ten chances to match your business to a customer search. A site with a hundred relevant pages gives it a hundred. The gap between a business that ranks for thirty local searches and one that ranks for three is almost always a content volume gap, not a quality gap.
				</p>
			</div>

			<div class="mx-auto mt-8 max-w-3xl">
				<ul class="grid gap-3 sm:grid-cols-2">
					<?php
					$items = array(
						array(
							'dot'  => 'bg-brand-violet/60',
							'ring' => 'ring-brand-violet/20',
							'text' => 'Each service page targets a different keyword, multiplying the number of searches your site can appear for.',
						),
						array(
							'dot'  => 'bg-brand-blue/60',
							'ring' => 'ring-brand-blue/20',
							'text' => 'FAQ pages answer the questions customers ask before booking, capturing searches that generic service pages miss.',
						),
						array(
							'dot'  => 'bg-brand-emerald/60',
							'ring' => 'ring-brand-emerald/20',
							'text' => 'Blog posts build topical authority, signalling to Google that your site is a credible resource in your category.',
						),
						array(
							'dot'  => 'bg-brand-pink/60',
							'ring' => 'ring-brand-pink/20',
							'text' => 'Hyperlocal pages target your city, neighbourhood, and service area, capturing the searches with the strongest commercial intent.',
						),
						array(
							'dot'  => 'bg-brand-cyan/60',
							'ring' => 'ring-brand-cyan/20',
							'text' => 'Consistent monthly publishing signals to Google that your site is active, which is a direct ranking factor for local businesses.',
						),
						array(
							'dot'  => 'bg-white/30',
							'ring' => 'ring-white/10',
							'text' => 'Internal links between your new pages help Google discover and index all of them, so none of the new content goes unnoticed.',
						),
					);
					foreach ( $items as $item ) :
					?>
						<li class="<?php echo esc_attr( 'flex items-start gap-3 rounded-2xl bg-white/[0.03] ring-1 ' . $item['ring'] . ' p-5' ); ?>">
							<span class="<?php echo esc_attr( 'mt-1.5 h-2 w-2 shrink-0 rounded-full ' . $item['dot'] ); ?>" aria-hidden="true"></span>
							<p class="text-[13.5px] leading-relaxed text-brand-textMute m-0">
								<?php echo esc_html( $item['text'] ); ?>
							</p>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
	</section>

	<?php // H2: How Rynk scales content automatically. ?>
	<section class="px-6 py-8 md:px-10 md:py-10">
		<div class="mx-auto max-w-screen-xl">
			<div class="mx-auto max-w-3xl">
				<h2 class="font-serif text-3xl md:text-4xl font-medium tracking-tight text-brand-text">
					How Rynk scales your content automatically
				</h2>
				<p class="mt-5 text-[16px] leading-[1.8] text-brand-textMute">
					Rynk researches the keywords and questions your customers are searching for, writes the pages that target them, and publishes them directly to your WordPress site every month. The Gold plan adds ten new pages each month: five hyperlocal pages and five keyword-targeted pages. The Platinum plan doubles that to twenty. Each page is written to rank on Google and to give AI assistants the structured, answer-ready content they need to cite your business. You do not write a word. You do not approve a draft. The pages go live and your site grows every month.
				</p>
				<p class="mt-4 text-[16px] leading-[1.8] text-brand-textMute">
					This is not generic AI content. Every page Rynk produces is built around real keyword data, your specific business and location, and the structured formatting that Google and AI assistants prefer. For a deeper look at how the generation process works, see our guide on <a href="<?php echo esc_url( home_url( '/blog/ai-powered-content-generation-for-seo/' ) ); ?>" class="text-brand-blueSoft underline underline-offset-2 hover:text-brand-text transition-colors">AI-powered content generation for SEO</a>. For the full picture of what Rynk does each month beyond content, see the <a href="<?php echo esc_url( home_url( '/how-it-works/' ) ); ?>" class="text-brand-blueSoft underline underline-offset-2 hover:text-brand-text transition-colors">how it works page</a>.
				</p>
			</div>
		</div>
	</section>

	<?php // H2: Content scaling and AI search. ?>
	<section class="px-6 py-8 md:px-10 md:py-10">
		<div class="mx-auto max-w-screen-xl">
			<div class="mx-auto max-w-3xl">
				<h2 class="font-serif text-3xl md:text-4xl font-medium tracking-tight text-brand-text">
					Content scaling and AI search: why consistent publishing matters
				</h2>
				<p class="mt-5 text-[16px] leading-[1.8] text-brand-textMute">
					AI platforms strongly favor recently updated content when composing recommendations. Pages not refreshed regularly are significantly more likely to drop out of AI citations over time. Rynk's monthly cycle keeps your content fresh: it publishes new pages, updates existing ones, and refreshes schema markup each cycle. Your site does not just grow in volume. It stays current, which matters more each month as AI search handles a larger share of the searches your customers make.
				</p>
				<p class="mt-4 text-[16px] leading-[1.8] text-brand-textMute">
					For more on how AI tools decide which businesses to cite, see our guide on <a href="<?php echo esc_url( home_url( '/blog/answer-engine-optimization/' ) ); ?>" class="text-brand-blueSoft underline underline-offset-2 hover:text-brand-text transition-colors">answer engine optimization for small business</a>. For a broader look at the content strategy behind what Rynk publishes each month, see our guide on <a href="<?php echo esc_url( home_url( '/blog/ai-content-strategy/' ) ); ?>" class="text-brand-blueSoft underline underline-offset-2 hover:text-brand-text transition-colors">AI content strategy for local businesses</a>.
				</p>

				<div class="mt-8 grid gap-4 sm:grid-cols-2">
					<div class="rounded-2xl bg-white/[0.03] ring-1 ring-brand-blue/20 p-6">
						<div class="flex items-center gap-2 mb-3">
							<span class="h-2 w-2 shrink-0 rounded-full bg-brand-blue/60" aria-hidden="true"></span>
							<span class="font-serif text-[16px] font-medium text-brand-blueSoft">Sporadic content</span>
						</div>
						<ul class="space-y-2">
							<?php
							$sporadic = array(
								'Rankings stall after an initial improvement',
								'AI citations drop as content ages',
								'Competitors with more pages overtake you',
								'Google sees an inactive, low-priority site',
							);
							foreach ( $sporadic as $pt ) :
							?>
								<li class="flex items-start gap-2 text-[13.5px] leading-relaxed text-brand-textMute">
									<?php echo rynk_icon( 'check', 'mt-0.5 h-4 w-4 shrink-0 text-brand-blueSoft' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<?php echo esc_html( $pt ); ?>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
					<div class="rounded-2xl bg-white/[0.03] ring-1 ring-brand-violet/20 p-6">
						<div class="flex items-center gap-2 mb-3">
							<span class="h-2 w-2 shrink-0 rounded-full bg-brand-violet/60" aria-hidden="true"></span>
							<span class="font-serif text-[16px] font-medium text-brand-violetSoft">Rynk's monthly cycle</span>
						</div>
						<ul class="space-y-2">
							<?php
							$rynk_points = array(
								'Rankings compound each month as new pages are indexed',
								'Fresh content keeps AI citations active',
								'Your page count grows faster than any competitor doing it manually',
								'Google sees a consistently active, credible site',
							);
							foreach ( $rynk_points as $pt ) :
							?>
								<li class="flex items-start gap-2 text-[13.5px] leading-relaxed text-brand-textMute">
									<?php echo rynk_icon( 'check', 'mt-0.5 h-4 w-4 shrink-0 text-brand-violetSoft' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<?php echo esc_html( $pt ); ?>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</section>

	<?php // H2: What good scaled content looks like. ?>
	<section class="px-6 py-8 md:px-10 md:py-10">
		<div class="mx-auto max-w-screen-xl">
			<div class="mx-auto max-w-3xl">
				<h2 class="font-serif text-3xl md:text-4xl font-medium tracking-tight text-brand-text">
					What good scaled content looks like for a local business
				</h2>
				<p class="mt-5 text-[16px] leading-[1.8] text-brand-textMute">
					Scaling content does not mean repeating the same page ten times with different city names. Each page needs a genuine purpose, a specific keyword target, and information that answers a real customer question. Rynk builds this into every page it generates.
				</p>
				<div class="mt-6 grid gap-4 sm:grid-cols-2">
					<?php
					$types = array(
						array(
							'label' => 'Hyperlocal pages',
							'body'  => 'Pages that target your specific city, neighbourhood, or service area alongside your core service. These capture the searches with the highest purchase intent.',
							'ring'  => 'ring-brand-violet/20',
							'tint'  => 'text-brand-violetSoft',
						),
						array(
							'label' => 'Service-specific pages',
							'body'  => 'Individual pages for each service or treatment you offer, targeting the exact terms customers use to search for them, not a generic list on one page.',
							'ring'  => 'ring-brand-blue/20',
							'tint'  => 'text-brand-blueSoft',
						),
						array(
							'label' => 'FAQ and question pages',
							'body'  => 'Pages built around the questions customers ask before booking, structured so both Google and AI assistants can extract and cite the answers directly.',
							'ring'  => 'ring-brand-emerald/20',
							'tint'  => 'text-brand-emeraldSoft',
						),
						array(
							'label' => 'Authority blog posts',
							'body'  => 'Educational content that positions your business as a knowledgeable local expert and builds the topical authority Google uses to decide how much to trust your site overall.',
							'ring'  => 'ring-brand-pink/20',
							'tint'  => 'text-brand-pinkSoft',
						),
					);
					foreach ( $types as $type ) :
					?>
						<div class="<?php echo esc_attr( 'rounded-2xl bg-white/[0.03] ring-1 ' . $type['ring'] . ' p-5' ); ?>">
							<p class="<?php echo esc_attr( 'font-serif text-[15px] font-medium ' . $type['tint'] ); ?>"><?php echo esc_html( $type['label'] ); ?></p>
							<p class="mt-1.5 text-[13.5px] leading-relaxed text-brand-textMute"><?php echo esc_html( $type['body'] ); ?></p>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</section>

	<?php // H2: Automated content scaling. ?>
	<section class="px-6 py-8 md:px-10 md:py-10">
		<div class="mx-auto max-w-screen-xl">
			<div class="mx-auto max-w-3xl">
				<h2 class="font-serif text-3xl md:text-4xl font-medium tracking-tight text-brand-text">
					Automated content scaling without an agency or a writing team
				</h2>
				<p class="mt-5 text-[16px] leading-[1.8] text-brand-textMute">
					Content scaling has traditionally been the domain of businesses with marketing teams or agency budgets. Rynk makes it available to a local business with 1-20 employees and no marketing function. The platform handles the keyword research, the writing, the on-page structure, the schema markup, and the publishing, every month, automatically. Plans start at $149 per month with no long-term commitment.
				</p>
				<p class="mt-4 text-[16px] leading-[1.8] text-brand-textMute">
					This is what <a href="<?php echo esc_url( home_url( '/blog/automated-seo-for-small-business/' ) ); ?>" class="text-brand-blueSoft underline underline-offset-2 hover:text-brand-text transition-colors">automated SEO for small business</a> looks like in practice: not a report telling you what to write, but the pages already published to your site. If you want to understand how this compares to tools that only report problems, see <a href="<?php echo esc_url( home_url( '/blog/rynk-vs-semrush/' ) ); ?>" class="text-brand-blueSoft underline underline-offset-2 hover:text-brand-text transition-colors">Rynk vs Semrush</a>. For a look at what plans include and how much it costs, see the <a href="<?php echo esc_url( home_url( '/pricing/' ) ); ?>" class="text-brand-blueSoft underline underline-offset-2 hover:text-brand-text transition-colors">pricing page</a>.
				</p>
			</div>
		</div>
	</section>

	<?php // CTA BANNER. ?>
	<section class="relative px-6 py-10 md:px-10 md:py-12">
		<div class="mx-auto max-w-screen-xl">
			<div class="relative overflow-hidden rounded-[28px] bg-white/[0.02] ring-1 ring-white/8 px-8 py-10 md:px-12 md:py-12">
				<div
					aria-hidden="true"
					class="pointer-events-none absolute -top-20 right-16 h-72 w-72 rounded-full bg-brand-violet/15 blur-3xl animate-float-slow"
				></div>
				<div class="relative flex flex-col items-start justify-between gap-8 md:flex-row md:items-center">
					<div>
						<h2 class="font-serif text-3xl md:text-4xl font-medium tracking-tight text-brand-text">
							Let Rynk scale your content automatically. New pages published to your site every month.
						</h2>
						<p class="mt-2 text-[15px] leading-[1.7] text-brand-textMute">
							No writing, no briefs, no approvals. The first pages go live in the first cycle.
						</p>
					</div>
					<div class="shrink-0">
						<a
							href="<?php echo esc_url( rynk_app_url( '/sign-up' ) ); ?>"
							class="group inline-flex h-12 items-center gap-2.5 rounded-full bg-white px-7 font-serif text-[16px] font-medium text-brand-ink transition-all hover:shadow-[0_14px_36px_-14px_rgba(255,255,255,0.4)]"
						>
							Get started
							<?php echo rynk_icon( 'arrow-right', 'h-4 w-4 transition-transform group-hover:translate-x-0.5' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
					</div>
				</div>
			</div>
		</div>
	</section>

	<?php // FAQ. ?>
	<section class="relative px-6 py-10 md:px-10 md:py-12">
		<div
			aria-hidden="true"
			class="pointer-events-none absolute -top-10 left-10 h-64 w-64 rounded-full bg-brand-violet/12 blur-3xl animate-float-slow"
		></div>
		<div class="relative mx-auto max-w-screen-xl">
			<div class="mx-auto max-w-3xl">
				<h2 class="font-serif text-3xl md:text-4xl font-medium tracking-tight text-brand-text">
					Frequently asked questions
				</h2>
				<div class="mt-8 grid gap-4">

					<?php
					$faqs = array(
						array(
							'q' => 'How does content scaling help a local business rank on Google?',
							'a' => 'Each new page on your site targets a specific search query. The more queries your site covers with dedicated, well-optimized pages, the more searches it can rank for. Rynk publishes up to twenty new pages per month for local businesses, each targeting a different keyword or customer question, without any writing or management from the owner.',
						),
						array(
							'q' => 'What is the difference between AI content generation and regular content writing?',
							'a' => 'AI content generation uses machine intelligence to research, write, and structure pages at a pace no human writing team could match at this price point. Rynk\'s AI content generation is built for SEO: every page it produces is keyword-targeted, schema-marked, and structured to rank on Google and get cited by AI assistants, not just to fill the site with text.',
						),
						array(
							'q' => 'How many pages does Rynk publish each month?',
							'a' => 'The Gold plan publishes ten new pages each month: five hyperlocal pages and five keyword-targeted pages. The Platinum plan doubles that to twenty. Each page is written to rank on Google and to give AI assistants the structured, answer-ready content they need to cite your business.',
						),
						array(
							'q' => 'Does content scaling help with AI search as well as Google?',
							'a' => 'Yes. AI platforms strongly favor recently updated content when composing recommendations. Rynk\'s monthly cycle keeps your content fresh by publishing new pages, updating existing ones, and refreshing schema markup each cycle. Your site grows in volume and stays current, which matters more each month as AI search handles a larger share of local searches.',
						),
						array(
							'q' => 'Do I need to write or approve any content?',
							'a' => 'No. Rynk researches the keywords and questions your customers are searching for, writes the pages that target them, and publishes them directly to your WordPress site every month. You do not write a word and you do not approve a draft. The pages go live and your site grows every month.',
						),
						array(
							'q' => 'Is automated content scaling safe for my site\'s SEO?',
							'a' => 'Yes, when done correctly. Generic AI content published in bulk can hurt a site, but Rynk\'s content is built around real keyword research, your specific business and location, and the structured formatting Google requires. Each page has a distinct purpose and target keyword. That is what separates content scaling from content stuffing.',
						),
					);
					foreach ( $faqs as $faq ) :
					?>
						<div class="rounded-2xl bg-white/[0.03] ring-1 ring-white/10 p-6">
							<h3 class="font-serif text-[18px] font-medium leading-snug tracking-tight text-brand-text">
								<?php echo esc_html( $faq['q'] ); ?>
							</h3>
							<p class="mt-3 text-[14.5px] leading-[1.75] text-brand-textMute">
								<?php echo esc_html( $faq['a'] ); ?>
							</p>
						</div>
					<?php endforeach; ?>

				</div>
			</div>
		</div>
	</section>

</div>

<?php
get_footer();