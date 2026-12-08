<?php
/**
 * Template Name: Rynk About
 *
 * /about - Why We Started Rynk + Meet the Founders.
 * Port of `(public)/about/page.tsx`.
 *
 * Same layout grid as the rest of the marketing site:
 *   - sections: px-6 md:px-10, py-14 md:py-16
 *   - content: mx-auto max-w-screen-xl
 *
 * The founder photos were static imports handled by next/image; here they are
 * plain <img> tags against the theme's assets directory. The aspect-[4/3]
 * wrapper reserves the layout box, so no intrinsic width/height is needed to
 * avoid a shift while the file loads.
 *
 * @package rynk-ai
 */

get_header();

$founder_styles = rynk_founder_styles();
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
      "name": "About",
      "item": "https://rynk.ai/about/"
    }
  ]
}
</script>

<div class="relative text-brand-text overflow-x-hidden">
	<?php // WHY WE STARTED RYNK. ?>
	<section class="relative px-6 py-14 md:px-10 md:py-20">
		<div class="pointer-events-none absolute inset-0 bg-grid-brand opacity-50" aria-hidden="true"></div>
		<div class="relative mx-auto max-w-screen-xl">
			<div class="max-w-3xl">
				<p class="font-mono text-[11px] uppercase tracking-[0.2em] text-brand-violetSoft animate-rise">
					About
				</p>
				<h1
					class="mt-4 font-serif text-5xl md:text-6xl font-medium leading-[1.05] tracking-tight animate-rise"
					style="animation-delay: 60ms;"
				>
					Our <span class="italic text-brand-blueSoft">story.</span>
				</h1>
				<p class="mt-4 text-[17px] leading-[1.8] text-brand-textMute animate-rise" style="animation-delay: 100ms;">
					Built for the hyperlocal small business that does excellent work but stays invisible online because SEO has always belonged to businesses with bigger budgets.
				</p>
				<div
					class="mt-8 space-y-5 text-[16px] leading-[1.8] text-brand-textMute animate-rise"
					style="animation-delay: 160ms;"
				>
					<p>
						Rynk started with a specific problem: hyperlocal small businesses with 1&ndash;20 employees and one or a few locations were invisible online. Not because their work was poor, but because online visibility had always required either an agency they could not afford or technical knowledge they did not have. A salon owner losing bookings to a competitor who ranked higher on Google Maps. A restaurant with great food and genuine reviews that never showed up when locals searched for a place to eat. A local plumber or cleaner whose phone was quiet because Google was not sending anyone their way.
					</p>
					<p>
						We built Rynk to solve that problem for businesses exactly like those: one automated platform covering traditional SEO, Answer Engine Optimization (AEO), and Generative Engine Optimization (GEO), so a local business gets found on Google, on Google Maps, and inside AI-generated recommendations from ChatGPT, Perplexity, and Gemini. No agency. No jargon. No manual work. The best product should not lose to better marketing.
					</p>
					<p>
						AEO and GEO are distinct, named capabilities in Rynk, not marketing language. AEO is the practice of building the structured signals that make AI assistants cite your business as the direct answer to a question. GEO is the broader practice of making your content findable and quotable across any AI-generated response. Both run automatically in every monthly cycle, alongside the technical SEO and content work. For a full explanation of how the platform works, see
						<a href="<?php echo esc_url( home_url( '/how-it-works/' ) ); ?>" class="text-brand-blueSoft underline underline-offset-2 hover:text-brand-text transition-colors">how the platform works</a>.
						For pricing scoped to a single local business, see
						<a href="<?php echo esc_url( home_url( '/pricing/' ) ); ?>" class="text-brand-blueSoft underline underline-offset-2 hover:text-brand-text transition-colors">plans starting at $149 per month</a>.
					</p>
				</div>
			</div>
		</div>
	</section>

	<?php // MEET THE FOUNDERS. ?>
	<section class="relative px-6 py-14 md:px-10 md:py-16">
		<div
			aria-hidden="true"
			class="pointer-events-none absolute -top-10 right-10 h-72 w-72 rounded-full bg-brand-violet/15 blur-3xl animate-float-slow"
		></div>
		<div
			aria-hidden="true"
			class="pointer-events-none absolute bottom-0 left-10 h-72 w-72 rounded-full bg-brand-pink/12 blur-3xl animate-float-slow"
			style="animation-delay: 4s;"
		></div>

		<div class="relative mx-auto max-w-screen-xl">
			<div class="mb-12">
				<p class="font-mono text-[11px] uppercase tracking-[0.18em] text-brand-emeraldSoft">
					The team
				</p>
				<h2 class="mt-3 font-serif text-4xl md:text-5xl font-medium tracking-tight">
					Meet the team.
				</h2>
				<p class="mt-5 text-[16px] leading-[1.8] text-brand-textMute max-w-3xl">
					Rishik Khandavalli, Co-Founder, focuses on equity research, sector analysis, and business analytics, bringing a rigorous analytical approach to how local businesses compete online. Ashwika Khandavalli, Co-Founder, leads product strategy and go-to-market at Rynk, covering competitive positioning, pricing, and client segmentation across the SEO and AI-visibility space. Asmin Pothula, Technical Lead, holds both a master&rsquo;s and bachelor&rsquo;s degree from the University of Texas at Arlington and owns the platform architecture, engineering, and day-to-day build.
				</p>
			</div>

			<div class="grid gap-6 md:grid-cols-3">
				<?php foreach ( rynk_founders() as $founder ) : ?>
					<?php $s = $founder_styles[ $founder['tint'] ]; ?>
					<div class="<?php echo esc_attr( 'group relative overflow-hidden rounded-3xl bg-white/[0.03] ring-1 ' . $s['ring'] . ' p-7 md:p-8 transition-all duration-300 hover:-translate-y-1' ); ?>">
						<div class="<?php echo esc_attr( 'absolute inset-x-0 top-0 h-[2px] ' . $s['topBar'] ); ?>" aria-hidden="true"></div>
						<div
							aria-hidden="true"
							class="<?php echo esc_attr( 'pointer-events-none absolute -top-14 -right-14 h-44 w-44 rounded-full ' . $s['ambient'] . ' blur-3xl opacity-70' ); ?>"
						></div>

						<div class="relative">
							<div class="aspect-square w-full overflow-hidden rounded-2xl ring-1 ring-white/10">
								<img
									src="<?php echo esc_url( get_theme_file_uri( 'assets/img/' . $founder['image'] ) ); ?>"
									alt="<?php echo esc_attr( $founder['name'] ); ?>"
									class="<?php echo esc_attr( 'block h-full w-full object-cover ' . ( $founder['img_class'] ?? '' ) ); ?>"
									sizes="(max-width: 768px) 100vw, 50vw"
									loading="lazy"
									decoding="async"
								/>
							</div>

							<h3 class="mt-6 font-serif text-2xl font-medium leading-tight tracking-tight">
								<?php echo esc_html( $founder['name'] ); ?>
							</h3>
							<p class="<?php echo esc_attr( 'mt-1 font-mono text-[11px] uppercase tracking-[0.15em] ' . $s['role'] ); ?>">
								<?php echo esc_html( $founder['role'] ); ?>
							</p>
							<p class="mt-4 text-[14px] leading-relaxed text-brand-textMute">
								<?php echo esc_html( $founder['bio'] ); ?>
							</p>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<?php // MENTORS. ?>
	<section class="relative px-6 py-14 md:px-10 md:py-16">
		<div class="relative mx-auto max-w-screen-xl">
			<div class="mb-12">
				<p class="font-mono text-[11px] uppercase tracking-[0.18em] text-brand-emeraldSoft">
					Guidance
				</p>
				<h2 class="mt-3 font-serif text-4xl md:text-5xl font-medium tracking-tight">
					Mentors.
				</h2>
			</div>

			<div class="grid gap-6 md:grid-cols-3">
				<?php foreach ( rynk_mentors() as $mentor ) : ?>
					<?php $s = $founder_styles[ $mentor['tint'] ]; ?>
					<div class="<?php echo esc_attr( 'group relative overflow-hidden rounded-3xl bg-white/[0.03] ring-1 ' . $s['ring'] . ' p-7 md:p-8 transition-all duration-300 hover:-translate-y-1' ); ?>">
						<div class="<?php echo esc_attr( 'absolute inset-x-0 top-0 h-[2px] ' . $s['topBar'] ); ?>" aria-hidden="true"></div>
						<div
							aria-hidden="true"
							class="<?php echo esc_attr( 'pointer-events-none absolute -top-14 -right-14 h-44 w-44 rounded-full ' . $s['ambient'] . ' blur-3xl opacity-70' ); ?>"
						></div>

						<div class="relative">
							<div class="aspect-square w-full overflow-hidden rounded-2xl ring-1 ring-white/10">
								<img
									src="<?php echo esc_url( get_theme_file_uri( 'assets/img/' . $mentor['image'] ) ); ?>"
									alt="<?php echo esc_attr( $mentor['name'] ); ?>"
									class="block h-full w-full object-cover"
									sizes="(max-width: 768px) 100vw, 33vw"
									loading="lazy"
									decoding="async"
								/>
							</div>

							<h3 class="mt-6 font-serif text-2xl font-medium leading-tight tracking-tight">
								<?php echo esc_html( $mentor['name'] ); ?>
							</h3>
							<p class="<?php echo esc_attr( 'mt-1 font-mono text-[11px] uppercase tracking-[0.15em] ' . $s['role'] ); ?>">
								<?php echo esc_html( $mentor['role'] ); ?>
							</p>
							<p class="mt-4 text-[14px] leading-relaxed text-brand-textMute">
								<?php echo esc_html( $mentor['bio'] ); ?>
							</p>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<?php // WHO RYNK IS BUILT FOR. ?>
	<section class="relative px-6 py-14 md:px-10 md:py-16">
		<div
			aria-hidden="true"
			class="pointer-events-none absolute -top-10 right-8 h-72 w-72 rounded-full bg-brand-blue/12 blur-3xl animate-float-slow"
		></div>
		<div class="relative mx-auto max-w-screen-xl">
			<div class="mb-10">
				<p class="font-mono text-[11px] uppercase tracking-[0.18em] text-brand-violetSoft">
					Who we serve
				</p>
				<h2 class="mt-3 font-serif text-4xl md:text-5xl font-medium tracking-tight">
					Who Rynk is built for.
				</h2>
			</div>

			<div class="max-w-3xl space-y-5 text-[16px] leading-[1.8] text-brand-textMute">
				<p>
					Rynk is built specifically for hyperlocal small businesses with 1&ndash;20 employees and one or a few locations. The ideal customer is an owner who does excellent work, has no marketing team, cannot afford an agency, and has no SEO background. Salons, spas, restaurants, clinics, auto shops, cleaners, detailers, plumbers, and local service providers of every kind. If you serve a local area and are invisible online, Rynk is built for you.
				</p>
				<p>
					For a practical look at the visibility gaps most local businesses have, see our guide on
					<a href="<?php echo esc_url( home_url( '/blog/why-isnt-my-business-showing-up-on-google/' ) ); ?>" class="text-brand-blueSoft underline underline-offset-2 hover:text-brand-text transition-colors">why your business is not showing up on Google</a>.
					Or read more about how Rynk generates content for your site in our guide on
					<a href="<?php echo esc_url( home_url( '/blog/ai-powered-content-generation-for-seo/' ) ); ?>" class="text-brand-blueSoft underline underline-offset-2 hover:text-brand-text transition-colors">AI-powered content generation for SEO</a>.
				</p>
			</div>

			<div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
				<?php
				$verticals = array(
					array( 'dot' => 'bg-brand-violet/60', 'ring' => 'ring-brand-violet/20', 'name' => 'Salons and spas' ),
					array( 'dot' => 'bg-brand-blue/60',   'ring' => 'ring-brand-blue/20',   'name' => 'Restaurants and cafes' ),
					array( 'dot' => 'bg-brand-emerald/60','ring' => 'ring-brand-emerald/20','name' => 'Clinics and wellness' ),
					array( 'dot' => 'bg-brand-pink/60',   'ring' => 'ring-brand-pink/20',   'name' => 'Auto shops and detailers' ),
					array( 'dot' => 'bg-brand-cyan/60',   'ring' => 'ring-brand-cyan/20',   'name' => 'Cleaners and home services' ),
					array( 'dot' => 'bg-white/30',        'ring' => 'ring-white/10',         'name' => 'Plumbers and tradespeople' ),
				);
				foreach ( $verticals as $v ) :
				?>
					<div class="<?php echo esc_attr( 'flex items-center gap-3 rounded-2xl bg-white/[0.03] ring-1 ' . $v['ring'] . ' px-5 py-4' ); ?>">
						<span class="<?php echo esc_attr( 'h-2.5 w-2.5 shrink-0 rounded-full ' . $v['dot'] ); ?>" aria-hidden="true"></span>
						<span class="font-serif text-[15px] font-medium text-brand-text"><?php echo esc_html( $v['name'] ); ?></span>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<?php // BLOG CALLOUT - internal link to new AI content generation article. ?>
	<section class="px-6 pb-6 md:px-10 md:pb-8">
		<div class="mx-auto max-w-screen-xl">
			<div class="rounded-2xl bg-white/[0.03] ring-1 ring-white/10 px-7 py-6 md:px-8">
				<p class="font-mono text-[10px] uppercase tracking-[0.16em] text-brand-violetSoft">From the blog</p>
				<p class="mt-2 font-serif text-xl font-medium tracking-tight text-brand-text">
					Curious how Rynk generates content for your site?
				</p>
				<p class="mt-1.5 text-[14px] leading-relaxed text-brand-textMute">
					Our guide on
					<a
						href="<?php echo esc_url( home_url( '/blog/ai-powered-content-generation-for-seo/' ) ); ?>"
						class="text-brand-blueSoft underline underline-offset-2 hover:text-brand-text transition-colors"
					>AI-powered content generation for SEO</a>
					explains exactly how Rynk researches, writes, and publishes pages that help small businesses rank on Google and get cited by AI assistants.
				</p>
			</div>
		</div>
	</section>

	<?php // BOTTOM CTA. ?>
	<section class="relative px-6 py-14 md:px-10 md:py-16">
		<div class="relative mx-auto max-w-screen-xl overflow-hidden rounded-[32px] bg-white/[0.02] px-8 py-12 md:px-14 md:py-14 ring-1 ring-white/8">
			<div
				aria-hidden="true"
				class="pointer-events-none absolute -top-20 right-24 h-72 w-72 rounded-full bg-brand-blue/15 blur-3xl animate-float-slow"
			></div>

			<div class="relative flex flex-col items-start justify-between gap-8 md:flex-row md:items-center">
				<div>
					<h3 class="font-serif text-3xl md:text-4xl font-medium tracking-tight">
						See what Rynk finds on your site. <span class="italic text-brand-blueSoft">Enter your URL for an immediate assessment.</span>
					</h3>
					<p class="mt-2 text-[15px] text-brand-textMute">
						No signup required. Find out exactly what is keeping your business off Google and out of AI-generated recommendations.
					</p>
				</div>
				<div class="w-full md:ml-10 md:flex-1">
					<form
						action="<?php echo esc_url( rynk_app_url( '/try' ) ); ?>"
						class="group relative flex w-full items-center gap-2 rounded-full bg-white/[0.06] ring-1 ring-white/12 py-2 pl-6 pr-2 text-brand-text shadow-[0_20px_50px_-20px_rgba(0,0,0,0.6)]"
					>
						<?php echo rynk_icon( 'sparkles', 'h-4 w-4 text-brand-violetSoft' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<input
							type="text"
							name="domain"
							placeholder="www.yoursite.com"
							aria-label="Your domain"
							class="min-w-0 flex-1 bg-transparent font-serif text-[16px] text-brand-text placeholder:text-brand-textMute focus:outline-none"
						/>
						<button
							type="submit"
							aria-label="Audit my site"
							class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-white text-brand-ink transition-all group-hover:scale-105"
						>
							<?php echo rynk_icon( 'arrow-right', 'h-4 w-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</button>
					</form>
				</div>
			</div>
		</div>
	</section>
</div>

<?php
get_footer();