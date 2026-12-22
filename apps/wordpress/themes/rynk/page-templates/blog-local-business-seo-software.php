<?php
/**
 * Template Name: Rynk Blog - Local Business SEO Software: What to Look For
 *
 * /blog/local-business-seo-software/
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
      "name": "Local Business SEO Software: What to Look For",
      "item": "https://rynk.ai/blog/local-business-seo-software/"
    }
  ]
}
</script>

<script type="application/ld+json">
{
	"@context": "https://schema.org",
	"@type": "Article",
	"headline": "Local Business SEO Software: What to Look For",
	"description": "The right local business SEO software does the work for you, not just tells you what to do. See what to look for and how Rynk compares for hyperlocal small businesses.",
	"url": "<?php echo esc_url( home_url( '/blog/local-business-seo-software/' ) ); ?>",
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
			"name": "What local business SEO software actually does the work for me?",
			"acceptedAnswer": {
				"@type": "Answer",
				"text": "Rynk is an automated platform that audits your site, applies technical fixes, publishes new content, and optimizes for Google and AI search every month, without you writing a word or logging into a dashboard. It is built for hyperlocal small businesses with no in-house marketing team and no SEO knowledge, priced from $149 per month for a single location."
			}
		},
		{
			"@type": "Question",
			"name": "How is Rynk different from tools like Semrush or Moz?",
			"acceptedAnswer": {
				"@type": "Answer",
				"text": "Semrush and Moz are research tools: they show you what is wrong and what to do. Rynk is a done-for-you platform: it applies the fixes and publishes the content itself. They are built for agencies and marketing teams. Rynk is built for local business owners who have no marketing team and no time to interpret an SEO report."
			}
		},
		{
			"@type": "Question",
			"name": "Does local business SEO software work for businesses without a marketing background?",
			"acceptedAnswer": {
				"@type": "Answer",
				"text": "Rynk is designed specifically for owners with no SEO background. You connect your website and Rynk handles the rest. There are no dashboards to learn, no jargon to decode, and no tasks handed back to you. The only signal you need to watch is whether more customers are finding you."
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

			<?php // Breadcrumb. ?>
			<nav class="mb-6 flex items-center gap-2 font-mono text-[11px] uppercase tracking-[0.16em] text-brand-textMute" aria-label="Breadcrumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="transition-colors hover:text-brand-text">Home</a>
				<span aria-hidden="true">/</span>
				<a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="transition-colors hover:text-brand-text">Blog</a>
				<span aria-hidden="true">/</span>
				<span class="text-brand-violetSoft">Local Business SEO Software</span>
			</nav>

			<div class="max-w-3xl">
				<p class="font-mono text-[11px] uppercase tracking-[0.2em] text-brand-violetSoft animate-rise">
					Guide
				</p>
				<h1
					class="mt-4 font-serif text-4xl md:text-5xl font-medium leading-[1.08] tracking-tight animate-rise"
					style="animation-delay: 60ms;"
				>
					Local Business SEO Software: What to Look For
				</h1>
				<p
					class="mt-6 text-[17px] leading-[1.8] text-brand-textMute animate-rise"
					style="animation-delay: 160ms;"
				>
					For the local service provider who has looked at SEO tools and found them either too expensive, too complicated, or too much work to actually use.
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
						src="<?php echo esc_url( $image_base . 'blog-local-business-seo-software-1.jpg' ); ?>"
						alt="A residential cleaning supplies kit with a mop, bucket, and spray bottles organized neatly on a tiled floor, bright natural light from a window, no people"
						class="block h-full w-full object-cover"
						loading="eager"
						decoding="async"
					/>
				</div>
				<figcaption class="mt-3 text-center font-mono text-[11px] uppercase tracking-[0.14em] text-brand-textMute">
					A residential cleaner's time is in the job. Local SEO software that just reports problems without fixing them adds work to an already full day.
				</figcaption>
			</figure>
		</div>
	</section>

	<?php // INTRO PARA. ?>
	<section class="px-6 py-8 md:px-10 md:py-10">
		<div class="mx-auto max-w-screen-xl">
			<div class="mx-auto max-w-3xl">
				<p class="text-[16px] leading-[1.8] text-brand-textMute">
					Local business SEO software comes in two very different shapes. The first is built for agencies and marketing teams: powerful research tools that audit your site, surface the problems, and hand you a list of things to fix. The second is built for business owners: platforms that do the fixing for you. If you are a plumber, a salon owner, or a restaurant operator with no marketing staff, only one of those shapes actually helps you.
				</p>
			</div>
		</div>
	</section>

	<?php // H2: What most SEO tools get wrong. ?>
	<section class="px-6 py-8 md:px-10 md:py-10">
		<div class="mx-auto max-w-screen-xl">
			<div class="mx-auto max-w-3xl">
				<h2 class="font-serif text-3xl md:text-4xl font-medium tracking-tight text-brand-text">
					What most SEO tools get wrong for local businesses
				</h2>
				<p class="mt-5 text-[16px] leading-[1.8] text-brand-textMute">
					The platforms that dominate SEO software were built for professional SEOs managing many clients, or for in-house marketing teams at mid-size companies. They assume you can read a technical audit, write content, configure schema plugins, and check dashboards weekly. That assumption is correct for their original audience. For a local business owner who has 60 covers tonight or a full appointment book tomorrow, it means paying monthly for a tool that tells you what is wrong and then expects you to fix it on your own time.
				</p>
				<p class="mt-4 text-[16px] leading-[1.8] text-brand-textMute">
					This is not a small inconvenience. For most local service businesses, SEO never gets done because nobody has the time to act on a report. The gap between knowing what is wrong and having it fixed stays open for months or years, while competitors who either hired an agency or found a done-for-you platform continue pulling ahead. If you have already noticed that your business is not showing up where it should, our guide on <a href="<?php echo esc_url( home_url( '/blog/why-isnt-my-business-showing-up-on-google/' ) ); ?>" class="text-brand-blueSoft underline underline-offset-2 hover:text-brand-text transition-colors">why your business is not showing up on Google</a> covers the specific gaps in depth.
				</p>
			</div>
		</div>
	</section>

	<?php // H2: What to look for. ?>
	<section class="px-6 py-8 md:px-10 md:py-10">
		<div class="mx-auto max-w-screen-xl">
			<div class="mx-auto max-w-3xl">
				<h2 class="font-serif text-3xl md:text-4xl font-medium tracking-tight text-brand-text">
					What to look for in local business SEO software
				</h2>
				<p class="mt-5 text-[16px] leading-[1.8] text-brand-textMute">
					When evaluating SEO software for a local business, the most important question is not how many features it has. It is how much of the work it does for you versus how much it hands back to you.
				</p>
			</div>

			<div class="mx-auto mt-8 max-w-3xl">
				<ul class="grid gap-3 sm:grid-cols-2">
					<?php
					$criteria = array(
						array(
							'dot'  => 'bg-brand-violet/60',
							'ring' => 'ring-brand-violet/20',
							'text' => 'Done-for-you fixes: the platform applies changes to your site, it does not just list them.',
						),
						array(
							'dot'  => 'bg-brand-blue/60',
							'ring' => 'ring-brand-blue/20',
							'text' => 'Content publishing: new pages written and published for you each month, not content briefs handed to you to write.',
						),
						array(
							'dot'  => 'bg-brand-emerald/60',
							'ring' => 'ring-brand-emerald/20',
							'text' => 'Local SEO signals: Google Business Profile signal reinforcement and LocalBusiness schema applied automatically.',
						),
						array(
							'dot'  => 'bg-brand-pink/60',
							'ring' => 'ring-brand-pink/20',
							'text' => 'AI-search optimization: AEO and GEO signals built in, not bolted on as an extra product.',
						),
						array(
							'dot'  => 'bg-brand-cyan/60',
							'ring' => 'ring-brand-cyan/20',
							'text' => 'Pricing scoped for one location: flat monthly rate designed for a single small business, not an agency bundle.',
						),
						array(
							'dot'  => 'bg-white/30',
							'ring' => 'ring-white/10',
							'text' => 'No technical knowledge required: no dashboards to master, no plugins to configure, no developer to hire.',
						),
					);
					foreach ( $criteria as $item ) :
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

	<?php // H2: Research tools vs done-for-you. ?>
	<section class="px-6 py-8 md:px-10 md:py-10">
		<div class="mx-auto max-w-screen-xl">
			<div class="mx-auto max-w-3xl">
				<h2 class="font-serif text-3xl md:text-4xl font-medium tracking-tight text-brand-text">
					Research tools vs done-for-you platforms: the practical difference
				</h2>
				<p class="mt-5 text-[16px] leading-[1.8] text-brand-textMute">
					The major SEO research tools, including Semrush, Moz, and Ahrefs, are genuinely powerful. They surface every technical problem, every keyword gap, and every competitor ranking. But they all stop at the report. What you do with the report is on you. That is a sensible model when your business is SEO: an agency or in-house team reads the report and implements the recommendations. It is not a sensible model when your business is a barbershop and your day is fully booked.
				</p>
				<p class="mt-4 text-[16px] leading-[1.8] text-brand-textMute">
					A done-for-you platform takes the same analysis and acts on it. Fixes are deployed to your site. Content is written and published. Schema markup is added. Rankings are tracked. The difference is not the quality of the analysis. It is what happens after it.
				</p>

				<div class="mt-8 grid gap-4 sm:grid-cols-2">
					<div class="rounded-2xl bg-white/[0.03] ring-1 ring-brand-blue/20 p-6">
						<div class="flex items-center gap-2 mb-3">
							<span class="h-2 w-2 shrink-0 rounded-full bg-brand-blue/60" aria-hidden="true"></span>
							<span class="font-serif text-[16px] font-medium text-brand-blueSoft">Research tools</span>
						</div>
						<ul class="space-y-2">
							<?php
							$research_points = array(
								'Audit your site and produce a report',
								'Identify keyword gaps and competitor rankings',
								'Surface technical issues and schema errors',
								'Leave every fix and all content creation to you',
								'Require SEO knowledge to interpret and act on',
							);
							foreach ( $research_points as $pt ) :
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
							<span class="font-serif text-[16px] font-medium text-brand-violetSoft">Done-for-you platforms</span>
						</div>
						<ul class="space-y-2">
							<?php
							$done_points = array(
								'Audit your site and apply the fixes directly',
								'Write and publish content targeting your keywords',
								'Add schema markup across your whole site',
								'Optimize for both Google and AI assistants',
								'Require no SEO knowledge from you at all',
							);
							foreach ( $done_points as $pt ) :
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

	<?php // H2: How Rynk fits those criteria. ?>
	<section class="px-6 py-8 md:px-10 md:py-10">
		<div class="mx-auto max-w-screen-xl">
			<div class="mx-auto max-w-3xl">
				<h2 class="font-serif text-3xl md:text-4xl font-medium tracking-tight text-brand-text">
					How Rynk fits those criteria
				</h2>
				<p class="mt-5 text-[16px] leading-[1.8] text-brand-textMute">
					Rynk is built specifically for hyperlocal small businesses with 1-20 employees and one or a few locations. It audits your site, applies technical fixes directly to your WordPress installation, writes and publishes new pages each month, adds the full set of schema markup your site needs, and optimizes for both Google search and AI assistants including ChatGPT, Perplexity, and Gemini. It starts at $149 per month. There is no long-term commitment and no technical knowledge required.
				</p>
				<p class="mt-4 text-[16px] leading-[1.8] text-brand-textMute">
					Every monthly cycle covers four steps: audit, fix, generate, and monitor. The audit identifies every visibility gap. The fix step applies technical corrections directly to your site. The generate step writes and publishes new keyword-targeted pages. The monitor step tracks your rankings and feeds the results back into the next cycle. For a full walkthrough, see the <a href="<?php echo esc_url( home_url( '/how-it-works/' ) ); ?>" class="text-brand-blueSoft underline underline-offset-2 hover:text-brand-text transition-colors">how it works page</a>.
				</p>
				<p class="mt-4 text-[16px] leading-[1.8] text-brand-textMute">
					Rynk also covers three distinct channels in one platform: traditional SEO for Google rankings, <a href="<?php echo esc_url( home_url( '/blog/answer-engine-optimization/' ) ); ?>" class="text-brand-blueSoft underline underline-offset-2 hover:text-brand-text transition-colors">Answer Engine Optimization (AEO)</a> for citations in ChatGPT and Perplexity, and <a href="<?php echo esc_url( home_url( '/blog/generative-engine-optimization/' ) ); ?>" class="text-brand-blueSoft underline underline-offset-2 hover:text-brand-text transition-colors">Generative Engine Optimization (GEO)</a> for AI-generated recommendations. Most local SEO tools cover only one. For a direct comparison with the most widely used research tool, see the <a href="<?php echo esc_url( home_url( '/blog/rynk-vs-semrush/' ) ); ?>" class="text-brand-blueSoft underline underline-offset-2 hover:text-brand-text transition-colors">Rynk vs Semrush guide</a>.
				</p>
				<p class="mt-4 text-[16px] leading-[1.8] text-brand-textMute">
					Schema markup is one of the most impactful technical signals for both Google rich results and AI-search citations. If you want to understand what schema does and how Rynk adds it, our guide on the <a href="<?php echo esc_url( home_url( '/blog/schema-markup-tool/' ) ); ?>" class="text-brand-blueSoft underline underline-offset-2 hover:text-brand-text transition-colors">schema markup tool for small business</a> covers the full process without any technical jargon. And if you want to see the full picture of what automated SEO does each month in practice, our guide on <a href="<?php echo esc_url( home_url( '/blog/automated-seo-for-small-business/' ) ); ?>" class="text-brand-blueSoft underline underline-offset-2 hover:text-brand-text transition-colors">automated SEO for small business</a> walks through it end to end. Part of that is the <a href="<?php echo esc_url( home_url( '/blog/ai-powered-seo-tool/' ) ); ?>" class="text-brand-blueSoft underline underline-offset-2 hover:text-brand-text transition-colors">AI-powered SEO tool</a> that sits at the core of Rynk and decides what to fix and what to publish each month.
				</p>
			</div>
		</div>
	</section>

	<?php // H2: What local industries Rynk covers. ?>
	<section class="px-6 py-8 md:px-10 md:py-10">
		<div class="mx-auto max-w-screen-xl">
			<div class="mx-auto max-w-3xl">
				<h2 class="font-serif text-3xl md:text-4xl font-medium tracking-tight text-brand-text">
					Which local businesses Rynk is built for
				</h2>
				<p class="mt-5 text-[16px] leading-[1.8] text-brand-textMute">
					Rynk is scoped for single-location and small multi-location businesses with 1-20 staff and no in-house marketing team. It is not built for agencies, enterprise clients, or businesses with a dedicated SEO resource. The businesses it serves best are the ones that need the work done, not just reported: salons, restaurants, clinics, auto shops, cleaners, detailers, plumbers, and local service providers of every kind.
				</p>
			</div>

			<div class="mx-auto mt-8 max-w-3xl grid gap-3 sm:grid-cols-2">
				<?php
				$verticals = array(
					array(
						'dot'   => 'bg-brand-violet/60',
						'ring'  => 'ring-brand-violet/20',
						'name'  => 'Salons and spas',
						'href'  => '/blog/seo-for-salons/',
					),
					array(
						'dot'   => 'bg-brand-blue/60',
						'ring'  => 'ring-brand-blue/20',
						'name'  => 'Restaurants and cafes',
						'href'  => '/blog/seo-for-restaurants/',
					),
					array(
						'dot'   => 'bg-brand-emerald/60',
						'ring'  => 'ring-brand-emerald/20',
						'name'  => 'Clinics and healthcare practices',
						'href'  => '/blog/seo-for-clinics/',
					),
					array(
						'dot'   => 'bg-brand-pink/60',
						'ring'  => 'ring-brand-pink/20',
						'name'  => 'Auto shops and detailers',
						'href'  => '/blog/seo-for-auto-shops/',
					),
					array(
						'dot'   => 'bg-brand-cyan/60',
						'ring'  => 'ring-brand-cyan/20',
						'name'  => 'Cleaners and home services',
						'href'  => null,
					),
					array(
						'dot'   => 'bg-white/30',
						'ring'  => 'ring-white/10',
						'name'  => 'Plumbers and tradespeople',
						'href'  => null,
					),
				);
				foreach ( $verticals as $v ) :
				?>
					<div class="<?php echo esc_attr( 'flex items-center gap-3 rounded-2xl bg-white/[0.03] ring-1 ' . $v['ring'] . ' px-5 py-4' ); ?>">
						<span class="<?php echo esc_attr( 'h-2.5 w-2.5 shrink-0 rounded-full ' . $v['dot'] ); ?>" aria-hidden="true"></span>
						<?php if ( $v['href'] ) : ?>
							<a href="<?php echo esc_url( home_url( $v['href'] ) ); ?>" class="font-serif text-[15px] font-medium text-brand-text hover:text-brand-blueSoft transition-colors">
								<?php echo esc_html( $v['name'] ); ?>
							</a>
						<?php else : ?>
							<span class="font-serif text-[15px] font-medium text-brand-text"><?php echo esc_html( $v['name'] ); ?></span>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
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
							Connect your site and let Rynk do the local SEO work for you, every month.
						</h2>
						<p class="mt-2 text-[15px] leading-[1.7] text-brand-textMute">
							No agency, no SEO knowledge, no manual work. The first audit begins the moment you connect.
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
							'q' => 'What local business SEO software actually does the work for me?',
							'a' => 'Rynk is an automated platform that audits your site, applies technical fixes, publishes new content, and optimizes for Google and AI search every month, without you writing a word or logging into a dashboard. It is built for hyperlocal small businesses with no in-house marketing team and no SEO knowledge, priced from $149 per month for a single location.',
						),
						array(
							'q' => 'How is Rynk different from tools like Semrush or Moz?',
							'a' => 'Semrush and Moz are research tools: they show you what is wrong and what to do. Rynk is a done-for-you platform: it applies the fixes and publishes the content itself. They are built for agencies and marketing teams. Rynk is built for local business owners who have no marketing team and no time to interpret an SEO report.',
						),
						array(
							'q' => 'Does local business SEO software work for businesses without a marketing background?',
							'a' => 'Rynk is designed specifically for owners with no SEO background. You connect your website and Rynk handles the rest. There are no dashboards to learn, no jargon to decode, and no tasks handed back to you. The only signal you need to watch is whether more customers are finding you.',
						),
						array(
							'q' => 'What is the best SEO software for a small local business with no marketing team?',
							'a' => 'The best software for a local business with no marketing team is one that applies fixes and publishes content automatically rather than handing you a report. Rynk is built for exactly that: hyperlocal businesses with 1-20 employees, one or a few locations, and no in-house SEO resource, starting at $149 per month.',
						),
						array(
							'q' => 'Does Rynk optimize for AI search like ChatGPT and Perplexity as well as Google?',
							'a' => 'Yes. Rynk includes Answer Engine Optimization (AEO) and Generative Engine Optimization (GEO) as named, built-in capabilities in every monthly cycle. It publishes answer-first content, adds FAQPage and LocalBusiness schema, and builds the signals that make ChatGPT, Perplexity, and Google AI Overviews cite your business alongside traditional Google rankings.',
						),
						array(
							'q' => 'How much does local business SEO software cost?',
							'a' => 'Research tools like Semrush Pro start around $140 per month but require you to implement everything yourself. Rynk\'s Gold plan is $149 per month and does the work for you: auditing, fixing, writing, and publishing. For a local business without an SEO team, Rynk delivers far more practical value at a comparable price.',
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