<?php
/**
 * Template Name: Rynk SEO for Auto Shops and Detailers
 *
 * /blog/seo-for-auto-shops/ - vertical-specific landing page for auto shop
 * owners and mobile detailers searching for SEO help without an agency.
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
      "name": "SEO for Auto Shops and Detailers",
      "item": "https://rynk.ai/blog/seo-for-auto-shops/"
    }
  ]
}
</script>

<script type="application/ld+json">
{
	"@context": "https://schema.org",
	"@type": "Article",
	"headline": "SEO for Auto Shops and Detailers",
	"description": "Rynk automates SEO for auto shops, detailers, and mechanics - publishing optimized pages and getting your business found on Google and AI assistants like ChatGPT automatically.",
	"url": "<?php echo esc_url( home_url( '/blog/seo-for-auto-shops/' ) ); ?>",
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
			"name": "How do I rank higher on Google Maps for my auto shop?",
			"acceptedAnswer": {
				"@type": "Answer",
				"text": "Google Maps rankings depend on your Google Business Profile signals, your website's technical health, and consistent business information across directories. Rynk reinforces all three automatically each month, publishing new service pages, adding LocalBusiness schema, and strengthening your Google Business Profile signals without you managing any of it."
			}
		},
		{
			"@type": "Question",
			"name": "How can AI search engine optimization help my auto shop rank higher?",
			"acceptedAnswer": {
				"@type": "Answer",
				"text": "AI search optimization adds the structured signals that ChatGPT, Perplexity, and Google AI Overviews look for when composing a recommendation. For an auto shop, that means FAQPage schema, service-specific pages written in a question-and-answer format, and consistent local entity signals. Rynk builds all of this automatically as part of its monthly cycle."
			}
		},
		{
			"@type": "Question",
			"name": "Why isn't my auto shop showing up on Google?",
			"acceptedAnswer": {
				"@type": "Answer",
				"text": "The most common reasons are a thin website with no service-specific pages, missing schema markup, an incomplete Google Business Profile, and no new content being published. Google ranks shops whose websites send clear, structured signals about what they offer and where they operate. Rynk audits your site for these gaps and fixes them automatically every month."
			}
		},
		{
			"@type": "Question",
			"name": "Can ChatGPT and Perplexity recommend my auto shop or detailing business?",
			"acceptedAnswer": {
				"@type": "Answer",
				"text": "Yes, if your site has the structured signals they look for. That means FAQPage schema, LocalBusiness and AutoRepair markup, service-specific content, and consistent entity information. Rynk adds all of these as part of its monthly cycle, covering Answer Engine Optimization (AEO) and Generative Engine Optimization (GEO) alongside traditional SEO."
			}
		},
		{
			"@type": "Question",
			"name": "What SEO does an auto shop or detailer actually need?",
			"acceptedAnswer": {
				"@type": "Answer",
				"text": "An auto shop needs service-specific pages for each job it offers, LocalBusiness and AutoRepair schema markup, a fully optimized Google Business Profile, FAQ content that answers the questions drivers ask before calling, and consistent monthly publishing to keep rankings moving. Rynk handles all of this automatically for $149 per month."
			}
		},
		{
			"@type": "Question",
			"name": "How is Rynk different from paying an SEO agency for my shop?",
			"acceptedAnswer": {
				"@type": "Answer",
				"text": "An SEO agency usually works on a monthly retainer and needs your time for briefings and approvals. Rynk automates the same kinds of tasks, audit, fixes, content, publishing, for $149 per month with no involvement from you. It is built specifically for a single local business, not an enterprise client."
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
				<span class="text-brand-violetSoft">SEO for Auto Shops and Detailers</span>
			</nav>

			<div class="max-w-3xl">
				<p class="font-mono text-[11px] uppercase tracking-[0.2em] text-brand-violetSoft animate-rise">
					Industry
				</p>
				<h1
					class="mt-4 font-serif text-4xl md:text-5xl font-medium leading-[1.08] tracking-tight animate-rise"
					style="animation-delay: 60ms;"
				>
					SEO for Auto Shops and Detailers
				</h1>
				<p
					class="mt-6 text-[17px] leading-[1.8] text-brand-textMute animate-rise"
					style="animation-delay: 160ms;"
				>
					For the auto shop owner or mobile detailer who does solid work and has happy customers but cannot figure out why the phone is not ringing from new people.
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
						src="<?php echo esc_url( $image_base . 'blog-seo-for-auto-shops-1.jpg' ); ?>"
						alt="Close-up of a freshly washed dark blue car in a detailing bay with product shelves behind it"
						class="block h-full w-full object-cover"
						loading="eager"
						decoding="async"
					/>
				</div>
				<figcaption class="mt-3 text-center font-mono text-[11px] uppercase tracking-[0.14em] text-brand-textMute">
					Rynk builds the structured signals that help an auto shop like this get recommended by Google Maps and AI assistants when drivers search for services nearby.
				</figcaption>
			</figure>
		</div>
	</section>

	<?php // INTRO PARA. ?>
	<section class="px-6 py-8 md:px-10 md:py-10">
		<div class="mx-auto max-w-screen-xl">
			<div class="mx-auto max-w-3xl">
				<p class="text-[16px] leading-[1.8] text-brand-textMute">
					When a driver needs a detailer, a brake job, or an oil change, they search Google or ask ChatGPT. The shop that shows up first gets the call. The shop that does not show up does not. The difference is almost never the quality of the work. It is the signals on the website: service-specific pages, schema markup, a fully optimized Google Business Profile, and consistent business information across every directory. Rynk builds all of that automatically every month.
				</p>
			</div>
		</div>
	</section>

	<?php // H2: Why good shops stay invisible. ?>
	<section class="px-6 py-8 md:px-10 md:py-10">
		<div class="mx-auto max-w-screen-xl">
			<div class="mx-auto max-w-3xl">
				<h2 class="font-serif text-3xl md:text-4xl font-medium tracking-tight text-brand-text">
					Why good shops stay invisible online
				</h2>
				<p class="mt-5 text-[16px] leading-[1.8] text-brand-textMute">
					A competitor with a basic website but good SEO will outrank you even if your work is superior. Google reads signals, not skills. Most auto shop websites have a homepage, a list of services, and a phone number. That is not enough to rank above a shop whose site has individual pages for each service, structured data telling Google exactly what they offer, and FAQ content answering the questions drivers type into search before they call. Rynk builds that entire structure for you, without you writing a single page.
				</p>
				<p class="mt-4 text-[16px] leading-[1.8] text-brand-textMute">
					This is the same visibility gap that affects every local service business. Our guide on <a href="<?php echo esc_url( home_url( '/blog/why-isnt-my-business-showing-up-on-google/' ) ); ?>" class="text-brand-blueSoft underline underline-offset-2 hover:text-brand-text transition-colors">why your business is not showing up on Google</a> covers the specific technical gaps in depth. For other service businesses, see how the same approach works for <a href="<?php echo esc_url( home_url( '/blog/seo-for-salons/' ) ); ?>" class="text-brand-blueSoft underline underline-offset-2 hover:text-brand-text transition-colors">SEO for salons and spas</a> and <a href="<?php echo esc_url( home_url( '/blog/seo-for-restaurants/' ) ); ?>" class="text-brand-blueSoft underline underline-offset-2 hover:text-brand-text transition-colors">SEO for restaurants</a>.
				</p>
			</div>
		</div>
	</section>

	<?php // H2: What Rynk does each month. ?>
	<section class="px-6 py-8 md:px-10 md:py-10">
		<div class="mx-auto max-w-screen-xl">
			<div class="mx-auto max-w-3xl">
				<h2 class="font-serif text-3xl md:text-4xl font-medium tracking-tight text-brand-text">
					What Rynk does for your auto shop each month
				</h2>
				<p class="mt-5 text-[16px] leading-[1.8] text-brand-textMute">
					Every month, Rynk runs a complete cycle on your site: audit, fix, generate, publish. Here is exactly what that covers for an auto shop or detailing business.
				</p>
			</div>

			<div class="mx-auto mt-8 max-w-3xl">
				<ul class="grid gap-3 sm:grid-cols-2">
					<?php
					$items = array(
						array(
							'dot'  => 'bg-brand-violet/60',
							'ring' => 'ring-brand-violet/20',
							'text' => 'Service-specific pages for each job you do: oil changes, brake service, detailing packages, tire rotation, ceramic coating, and more.',
						),
						array(
							'dot'  => 'bg-brand-blue/60',
							'ring' => 'ring-brand-blue/20',
							'text' => 'LocalBusiness and AutoRepair schema so Google Maps and AI assistants understand exactly what your shop offers.',
						),
						array(
							'dot'  => 'bg-brand-emerald/60',
							'ring' => 'ring-brand-emerald/20',
							'text' => 'Meta titles and descriptions rewritten to match the searches drivers use when they need a shop fast.',
						),
						array(
							'dot'  => 'bg-brand-pink/60',
							'ring' => 'ring-brand-pink/20',
							'text' => 'FAQ content that answers the questions customers ask before calling: price ranges, turnaround time, whether appointments are needed.',
						),
						array(
							'dot'  => 'bg-brand-cyan/60',
							'ring' => 'ring-brand-cyan/20',
							'text' => 'Google Business Profile signals reinforced so your shop ranks in the local map pack.',
						),
						array(
							'dot'  => 'bg-brand-violet/40',
							'ring' => 'ring-brand-violet/15',
							'text' => 'Answer Engine Optimization (AEO) signals built into every page so ChatGPT and Perplexity can cite your shop when customers ask for a recommendation.',
						),
						array(
							'dot'  => 'bg-white/30',
							'ring' => 'ring-white/10',
							'text' => 'Monthly rank tracking to show which services and searches are bringing in new customers.',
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

	<?php // H2: Visible on Google Maps and AI. ?>
	<section class="px-6 py-8 md:px-10 md:py-10">
		<div class="mx-auto max-w-screen-xl">
			<div class="mx-auto max-w-3xl">
				<h2 class="font-serif text-3xl md:text-4xl font-medium tracking-tight text-brand-text">
					Visible on Google Maps and in AI recommendations
				</h2>
				<p class="mt-5 text-[16px] leading-[1.8] text-brand-textMute">
					Drivers searching for auto services now use Google, Google Maps, and AI assistants like ChatGPT and Perplexity. When someone asks for the best detailer in their area, only businesses with structured local signals get cited. Rynk automates the technical SEO, the content, and the AI-readability signals in a single monthly cycle. It is built for small shops with 1-20 staff and scoped for a single location, not a dealership chain. No agency, no technical knowledge, no manual work required.
				</p>
				<p class="mt-4 text-[16px] leading-[1.8] text-brand-textMute">
					The content Rynk publishes each month follows a deliberate <a href="<?php echo esc_url( home_url( '/blog/ai-content-strategy/' ) ); ?>" class="text-brand-blueSoft underline underline-offset-2 hover:text-brand-text transition-colors">AI content strategy for local businesses</a>, pairing keyword-targeted service pages with answer-first formatting so each piece works across both traditional search and AI-generated results. For the full picture of what that covers each month, see the <a href="<?php echo esc_url( home_url( '/how-it-works/' ) ); ?>" class="text-brand-blueSoft underline underline-offset-2 hover:text-brand-text transition-colors">how it works page</a>. To see pricing for a single location, visit <a href="<?php echo esc_url( home_url( '/pricing/' ) ); ?>" class="text-brand-blueSoft underline underline-offset-2 hover:text-brand-text transition-colors">plans starting at $149 per month</a>.
				</p>

				<?php // Comparison grid. ?>
				<div class="mt-8 grid gap-4 sm:grid-cols-2">
					<div class="rounded-2xl bg-white/[0.03] ring-1 ring-brand-blue/20 p-6">
						<div class="flex items-center gap-2 mb-3">
							<span class="h-2 w-2 shrink-0 rounded-full bg-brand-blue/60" aria-hidden="true"></span>
							<span class="font-serif text-[16px] font-medium text-brand-blueSoft">Hiring an SEO agency</span>
						</div>
						<ul class="space-y-2">
							<?php
							$agency_points = array(
								'More than half charge over $1,000 per month, according to <a href="https://ahrefs.com/blog/seo-pricing/" class="text-brand-blueSoft underline underline-offset-2 hover:text-brand-text transition-colors">a survey by Ahrefs</a>',
								'Requires briefings and approvals from you',
								'Built for many clients at once, not your shop',
							);
							foreach ( $agency_points as $pt ) :
							?>
								<li class="flex items-start gap-2 text-[13.5px] leading-relaxed text-brand-textMute">
									<?php echo rynk_icon( 'check', 'mt-0.5 h-4 w-4 shrink-0 text-brand-blueSoft' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<?php echo wp_kses_post( $pt ); ?>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
					<div class="rounded-2xl bg-white/[0.03] ring-1 ring-brand-violet/20 p-6">
						<div class="flex items-center gap-2 mb-3">
							<span class="h-2 w-2 shrink-0 rounded-full bg-brand-violet/60" aria-hidden="true"></span>
							<span class="font-serif text-[16px] font-medium text-brand-violetSoft">Rynk</span>
						</div>
						<ul class="space-y-2">
							<?php
							$rynk_points = array(
								'$149 per month, one location',
								'Runs fully on autopilot, no input from you',
								'Optimizes for Google and AI assistants together',
								'Built specifically for a single local auto shop',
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
							Connect your auto shop website and let Rynk handle the SEO and AI visibility every month.
						</h2>
						<p class="mt-2 text-[15px] leading-[1.7] text-brand-textMute">
							Enter your website URL and Rynk shows you the gaps right away, then starts fixing them automatically.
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
							'q' => 'How do I rank higher on Google Maps for my auto shop?',
							'a' => 'Google Maps rankings depend on your Google Business Profile signals, your website\'s technical health, and consistent business information across directories. Rynk reinforces all three automatically each month, publishing new service pages, adding LocalBusiness schema, and strengthening your Google Business Profile signals without you managing any of it.',
						),
						array(
							'q' => 'How can AI search engine optimization help my auto shop rank higher?',
							'a' => 'AI search optimization adds the structured signals that ChatGPT, Perplexity, and Google AI Overviews look for when composing a recommendation. For an auto shop, that means FAQPage schema, service-specific pages written in a question-and-answer format, and consistent local entity signals. Rynk builds all of this automatically as part of its monthly cycle.',
						),
						array(
							'q' => 'Why isn\'t my auto shop showing up on Google?',
							'a' => 'The most common reasons are a thin website with no service-specific pages, missing schema markup, an incomplete Google Business Profile, and no new content being published. Google ranks shops whose websites send clear, structured signals about what they offer and where they operate. Rynk audits your site for these gaps and fixes them automatically every month.',
						),
						array(
							'q' => 'Can ChatGPT and Perplexity recommend my auto shop or detailing business?',
							'a' => 'Yes, if your site has the structured signals they look for. That means FAQPage schema, LocalBusiness and AutoRepair markup, service-specific content, and consistent entity information. Rynk adds all of these as part of its monthly cycle, covering Answer Engine Optimization (AEO) and Generative Engine Optimization (GEO) alongside traditional SEO.',
						),
						array(
							'q' => 'What SEO does an auto shop or detailer actually need?',
							'a' => 'An auto shop needs service-specific pages for each job it offers, LocalBusiness and AutoRepair schema markup, a fully optimized Google Business Profile, FAQ content that answers the questions drivers ask before calling, and consistent monthly publishing to keep rankings moving. Rynk handles all of this automatically for $149 per month.',
						),
						array(
							'q' => 'How is Rynk different from paying an SEO agency for my shop?',
							'a' => 'An SEO agency usually works on a monthly retainer and needs your time for briefings and approvals. Rynk automates the same kinds of tasks, audit, fixes, content, publishing, for $149 per month with no involvement from you. It is built specifically for a single local business, not an enterprise client.',
						),
						array(
							'q' => 'Do I need to know SEO to use Rynk for my auto shop?',
							'a' => 'No. Rynk is built for local business owners with no SEO background. You connect your website and Rynk handles the auditing, fixing, writing, and publishing. There is nothing to configure and no reports to interpret.',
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