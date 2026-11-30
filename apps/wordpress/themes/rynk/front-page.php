<?php
/**
 * Landing page — port of `(public)/page.tsx`.
 *
 * Layout system:
 *   - Every section's content sits in the same `mx-auto max-w-screen-xl`
 *     container so all edges align down the page.
 *   - The hero fits above the fold on a typical laptop viewport.
 *   - Hero action cards use a structured 2-column staggered grid (no
 *     absolute positioning), so they can never overlap at any width.
 *
 * All motion is pure CSS from the compiled stylesheet.
 * `prefers-reduced-motion: reduce` disables everything automatically.
 *
 * @package rynk-ai
 */

get_header();

$hero_cards = rynk_hero_cards();
$platforms  = rynk_platforms();
?>

<div class="relative text-brand-text overflow-x-hidden">
	<?php
	/*
	 * HERO - fills the first screen. The card stretches to the viewport
	 * bottom and its content is vertically centered, so there is never dead
	 * space below it and the next section starts exactly at the fold.
	 */
	?>
	<section class="relative px-6 pt-16 pb-6 md:px-10 md:pt-20 md:pb-6 lg:min-h-[700px]">
		<div class="pointer-events-none absolute inset-0 bg-grid-brand opacity-60" aria-hidden="true"></div>

		<div class="relative mx-auto h-full max-w-screen-xl">
			<div class="flex h-full items-center overflow-hidden rounded-[32px] bg-white/[0.02] ring-1 ring-white/8 shadow-[0_1px_0_rgba(255,255,255,0.04)_inset,0_30px_80px_-40px_rgba(0,0,0,0.7)]">

				<div class="grid w-full gap-12 p-8 md:p-12 lg:grid-cols-2 lg:items-right lg:gap-10 lg:px-14 lg:py-10">

					<?php // LEFT - copy + CTAs. ?>
					<div>
						<h1 class="font-serif text-5xl md:text-6xl font-medium leading-[0.98] tracking-tight animate-rise text-brand-text">
							Want more customers?
							<span class="block mt-2 italic text-brand-blueSoft">
								Get found first.
							</span>
						</h1>
						<p
							class="mt-6 max-w-xl text-[15.5px] leading-[1.75] text-brand-textMute animate-rise"
							style="animation-delay: 160ms;"
						>
							Rynk is the automated SEO, AEO, and GEO platform built for hyperlocal small businesses: salons, restaurants, clinics, auto shops, and local service providers with no SEO team. It audits your site, applies the fixes, and publishes the pages that make your business rank on Google and get cited by ChatGPT and Perplexity - every month, automatically.
						</p>

						<div
							class="mt-20 flex w-full flex-col items-stretch gap-8 animate-rise"
							style="animation-delay: 260ms;"
						>
							<div class="w-full">
								<h2 class="w-full font-serif text-10xl md:text-10xl lg:text-[24px] font-medium leading-[1.02] tracking-tight text-brand-text">
									See Rynk working
									on <span class="italic text-brand-blueSoft">your site.</span>
								</h2>
								<p class="mt-2 w-full text-[15.5px] leading-[1.7] text-brand-textMute">
									Enter your website URL and get an immediate assessment of what is holding your rankings back.
								</p>
							</div>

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

					<?php // RIGHT - "rynk at work" action cards in a staggered grid. ?>
					<div class="relative">
						<?php // Ambient orbs behind the cards. ?>
						<div class="pointer-events-none absolute inset-0 flex items-center justify-center" aria-hidden="true">
							<div class="h-80 w-80 rounded-full bg-brand-blue/14 blur-3xl animate-float-slow"></div>
						</div>
						<div class="pointer-events-none absolute inset-0 flex items-center justify-center" aria-hidden="true">
							<div
								class="h-56 w-56 rounded-full bg-brand-violet/18 blur-3xl animate-float-slow"
								style="animation-delay: 3s;"
							></div>
						</div>

						<p class="mb-12 font-serif text-xl md:text-2xl leading-tight tracking-tight text-brand-text text-center">
							AI-Powered SEO, AEO and GEO
						</p>

						<?php
						/*
						 * Criss-cross cascade - cards alternate left/right down the
						 * column. Normal document flow (no absolute positioning), so
						 * they can never hide each other at any viewport width.
						 */
						?>
						<div class="relative mx-auto flex w-full max-w-md flex-col gap-4">
							<?php foreach ( $hero_cards as $i => $card ) : ?>
								<div class="<?php echo esc_attr( 'w-[72%] sm:w-[68%] ' . ( 1 === $i % 2 ? 'self-end' : 'self-start' ) ); ?>">
									<?php rynk_action_card( $card, ( $i * 1.3 ) . 's' ); ?>
								</div>
							<?php endforeach; ?>
						</div>

					</div>
				</div>
			</div>
		</div>
	</section>

	<?php // TRUST BAR (marquee). ?>
	<section class="px-6 py-10 md:px-10 md:py-10">
		<div class="mx-auto max-w-screen-xl border-y border-brand-blue/30">
			<div class="py-4">
				<div class="flex items-center gap-4">
					<span class="hidden shrink-0 font-mono text-[10px] uppercase tracking-[0.2em] text-brand-textMute md:block">
						Get cited by
					</span>
					<span class="h-px flex-1 bg-white/8"></span>
				</div>
			</div>

			<div
				class="mt-3 mb-7 overflow-hidden"
				style="mask-image: linear-gradient(to right, transparent 0%, black 8%, black 92%, transparent 100%); -webkit-mask-image: linear-gradient(to right, transparent 0%, black 8%, black 92%, transparent 100%);"
			>
				<div class="flex w-max animate-marquee gap-0">
					<?php // The list is duplicated so the marquee loops seamlessly at -50%. ?>
					<?php foreach ( array_merge( $platforms, $platforms ) as $name ) : ?>
						<span class="font-serif text-2xl md:text-3xl text-brand-textMute">
							<?php echo esc_html( $name ); ?>
							<span class="mx-8 text-brand-violet/40">&bull;</span>
						</span>
					<?php endforeach; ?>
				</div>
			</div>

		</div>

	</section>

	<?php // WHAT WE OFFER. ?>
	<section class="relative px-6 py-5 md:px-10 md:py-5">
		<div
			aria-hidden="true"
			class="pointer-events-none absolute -top-16 left-8 h-72 w-72 rounded-full bg-brand-violet/20 blur-3xl animate-float-slow"
		></div>
		<div
			aria-hidden="true"
			class="pointer-events-none absolute bottom-0 right-4 h-80 w-80 rounded-full bg-brand-cyan/15 blur-3xl animate-float-slow"
			style="animation-delay: 4s;"
		></div>

		<div class="relative mx-auto max-w-screen-xl">
			<div class="mb-12">
				<p class="font-mono text-[11px] uppercase tracking-[0.18em] text-brand-violetSoft">
					The full package.
				</p>
				<h2 class="mt-3.5 font-serif text-5xl md:text-6xl font-medium tracking-tight text-brand-text">
					What you <span class="italic text-brand-violetSoft">get.</span>
				</h2>
				<p class="mt-6 text-[15px] leading-[1.75] text-brand-textMute">
					Rynk covers the full picture every month: traditional SEO for Google rankings, local SEO and Google Business Profile signals for Maps, Answer Engine Optimization (AEO) to get cited in ChatGPT and Perplexity, and Generative Engine Optimization (GEO) to make your content readable and recommendable by AI systems. AEO and GEO are distinct, named capabilities in Rynk, built into every monthly cycle. <br />
					Every day, potential customers search Google, ChatGPT, and other AI tools for businesses exactly like yours. Rynk makes sure your website is the one they find.
				</p>
			</div>

			<?php // Aligned 5x2 grid on desktop, 2 cols on tablet, 1 on mobile. ?>
			<div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5">
				<?php foreach ( rynk_offerings() as $item ) : ?>
					<?php rynk_offering_tile( $item ); ?>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<?php // WHO IT IS BUILT FOR. ?>
	<section class="relative px-6 py-14 md:px-10 md:py-16">
		<div
			aria-hidden="true"
			class="pointer-events-none absolute -top-10 right-8 h-72 w-72 rounded-full bg-brand-blue/12 blur-3xl animate-float-slow"
		></div>
		<div class="relative mx-auto max-w-screen-xl">
			<div class="mb-10">
				<p class="font-mono text-[11px] uppercase tracking-[0.18em] text-brand-violetSoft">
					Built for one type of business.
				</p>
				<h2 class="mt-3.5 font-serif text-5xl md:text-6xl font-medium tracking-tight text-brand-text">
					Local businesses with <span class="italic text-brand-blueSoft">no SEO team.</span>
				</h2>
				<p class="mt-6 text-[15px] leading-[1.75] text-brand-textMute max-w-3xl">
					Rynk is built specifically for hyperlocal small businesses: salons, restaurants, spas, clinics, auto shops, and local service providers with one or a few locations and 1 to 20 employees. If you do great work but are invisible online, the gap is almost always your website's signals, and Rynk closes it automatically. Plans start at $149 per month for a single location. No agency markup, no long-term contract.
				</p>
			</div>

			<div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
				<?php
				$verticals = array(
					array( 'icon' => 'sparkles', 'tint' => 'text-brand-violetSoft', 'ring' => 'ring-brand-violet/20', 'bar' => 'via-brand-violet/60', 'label' => 'Salons and Spas', 'body' => 'Service-specific pages for every treatment, Google Maps signals, and AI-citation schema built in every month.' ),
					array( 'icon' => 'sparkles', 'tint' => 'text-brand-blueSoft',   'ring' => 'ring-brand-blue/20',   'bar' => 'via-brand-blue/60',   'label' => 'Restaurants',       'body' => 'Cuisine and occasion pages, Menu and Restaurant schema, and FAQ content that answers what customers ask AI assistants.' ),
					array( 'icon' => 'sparkles', 'tint' => 'text-brand-emeraldSoft','ring' => 'ring-brand-emerald/20','bar' => 'via-brand-emerald/60','label' => 'Local Services',    'body' => 'Technical fixes, local keyword pages, and GBP reinforcement so the right customers find you in Maps and organic search.' ),
				);
				foreach ( $verticals as $v ) :
				?>
					<div class="group relative overflow-hidden rounded-2xl bg-white/[0.03] ring-1 <?php echo esc_attr( $v['ring'] ); ?> p-6 transition-all duration-300 hover:-translate-y-0.5">
						<div class="absolute inset-x-0 top-0 h-[2px] bg-gradient-to-r from-transparent <?php echo esc_attr( $v['bar'] ); ?> to-transparent" aria-hidden="true"></div>
						<p class="font-serif text-[17px] font-medium tracking-tight <?php echo esc_attr( $v['tint'] ); ?>"><?php echo esc_html( $v['label'] ); ?></p>
						<p class="mt-2 text-[13.5px] leading-relaxed text-brand-textMute"><?php echo esc_html( $v['body'] ); ?></p>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<?php // PRICING CALLOUT. ?>
	<section class="relative px-6 py-10 md:px-10 md:py-12">
		<div class="relative mx-auto max-w-screen-xl">
			<div class="relative overflow-hidden rounded-[28px] bg-white/[0.02] ring-1 ring-white/8 px-8 py-10 md:px-12 md:py-12">
				<div
					aria-hidden="true"
					class="pointer-events-none absolute -top-20 right-16 h-72 w-72 rounded-full bg-brand-violet/15 blur-3xl animate-float-slow"
				></div>
				<div class="relative flex flex-col items-start justify-between gap-8 md:flex-row md:items-center">
					<div class="max-w-xl">
						<p class="font-mono text-[11px] uppercase tracking-[0.18em] text-brand-violetSoft">Pricing</p>
						<h2 class="mt-3 font-serif text-3xl md:text-4xl font-medium tracking-tight text-brand-text">
							One flat price. Everything included.
						</h2>
						<p class="mt-3 text-[15px] leading-[1.7] text-brand-textMute">
							The Gold plan at $149 per month covers the full audit, technical fixes, five new pages, five updated pages, schema markup, and monthly rank tracking. The Platinum plan at $299 doubles the page output and adds bi-weekly tracking. No agency markup, no long-term contract.
						</p>
					</div>
					<div class="shrink-0 flex flex-col gap-3 sm:flex-row">
						<a
							href="<?php echo esc_url( home_url( '/pricing/' ) ); ?>"
							class="inline-flex h-12 items-center gap-2 rounded-full bg-white/[0.08] ring-1 ring-white/12 px-7 font-serif text-[15px] font-medium text-brand-text transition-all hover:bg-white/[0.12]"
						>
							See pricing
						</a>
						<a
							href="<?php echo esc_url( rynk_app_url( '/sign-up' ) ); ?>"
							class="group inline-flex h-12 items-center gap-2.5 rounded-full bg-white px-7 font-serif text-[15px] font-medium text-brand-ink transition-all hover:shadow-[0_14px_36px_-14px_rgba(255,255,255,0.4)]"
						>
							Get started
							<?php echo rynk_icon( 'arrow-right', 'h-4 w-4 transition-transform group-hover:translate-x-0.5' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
					</div>
				</div>
			</div>
		</div>
	</section>

	<?php // FAQ SECTION. ?>
	<section class="relative px-6 py-14 md:px-10 md:py-16">
		<div
			aria-hidden="true"
			class="pointer-events-none absolute -top-10 right-8 h-72 w-72 rounded-full bg-brand-blue/12 blur-3xl animate-float-slow"
		></div>
		<div
			aria-hidden="true"
			class="pointer-events-none absolute bottom-10 left-8 h-72 w-72 rounded-full bg-brand-violet/12 blur-3xl animate-float-slow"
			style="animation-delay: 5s;"
		></div>

		<div class="relative mx-auto max-w-screen-xl">
			<div class="mb-12">
				<p class="font-mono text-[11px] uppercase tracking-[0.18em] text-brand-violetSoft">
					Questions
				</p>
				<h2 class="mt-3.5 font-serif text-5xl md:text-6xl font-medium tracking-tight text-brand-text">
					Frequently asked <span class="italic text-brand-blueSoft">questions.</span>
				</h2>
			</div>

			<div class="grid grid-cols-1 gap-4 lg:grid-cols-2">

				<div class="group relative overflow-hidden rounded-2xl bg-white/[0.03] ring-1 ring-white/8 p-7 md:p-8 transition-all duration-300 hover:-translate-y-0.5">
					<div class="absolute inset-x-0 top-0 h-[2px] bg-gradient-to-r from-transparent via-brand-violet/60 to-transparent" aria-hidden="true"></div>
					<h3 class="font-serif text-[17px] font-medium leading-snug tracking-tight text-brand-text">
						How can I automate SEO for my small business?
					</h3>
					<p class="mt-3 text-[14px] leading-relaxed text-brand-textMute">
						Rynk is an automated SEO platform built specifically for small local businesses. You connect your website, and Rynk audits it, applies technical fixes directly to your site, and publishes optimized content every month. No SEO knowledge, no agency, and no manual work required.
					</p>
				</div>

				<div class="group relative overflow-hidden rounded-2xl bg-white/[0.03] ring-1 ring-white/8 p-7 md:p-8 transition-all duration-300 hover:-translate-y-0.5">
					<div class="absolute inset-x-0 top-0 h-[2px] bg-gradient-to-r from-transparent via-brand-blue/60 to-transparent" aria-hidden="true"></div>
					<h3 class="font-serif text-[17px] font-medium leading-snug tracking-tight text-brand-text">
						What is the best automated SEO platform for local businesses?
					</h3>
					<p class="mt-3 text-[14px] leading-relaxed text-brand-textMute">
						Rynk is the automated SEO platform built for local small businesses, covering technical fixes, on-page optimization, local SEO, AEO, GEO, and AI content publishing in one place. Unlike tools built for agencies or enterprises, Rynk is scoped and priced for a single local business starting at $149 per month. It does the work for you rather than just reporting what is wrong.
					</p>
				</div>

				<div class="group relative overflow-hidden rounded-2xl bg-white/[0.03] ring-1 ring-white/8 p-7 md:p-8 transition-all duration-300 hover:-translate-y-0.5">
					<div class="absolute inset-x-0 top-0 h-[2px] bg-gradient-to-r from-transparent via-brand-emerald/60 to-transparent" aria-hidden="true"></div>
					<h3 class="font-serif text-[17px] font-medium leading-snug tracking-tight text-brand-text">
						How do I rank on Google and AI assistants like ChatGPT at the same time?
					</h3>
					<p class="mt-3 text-[14px] leading-relaxed text-brand-textMute">
						Google rankings and AI-assistant citations require overlapping but distinct signals. Rynk handles both: traditional SEO for Google organic and Maps rankings, plus AEO and GEO signals for ChatGPT, Perplexity, and AI Overviews, all in one automated monthly workflow. No separate tool or coordination needed.
					</p>
				</div>

				<div class="group relative overflow-hidden rounded-2xl bg-white/[0.03] ring-1 ring-white/8 p-7 md:p-8 transition-all duration-300 hover:-translate-y-0.5">
					<div class="absolute inset-x-0 top-0 h-[2px] bg-gradient-to-r from-transparent via-brand-violet/60 to-transparent" aria-hidden="true"></div>
					<h3 class="font-serif text-[17px] font-medium leading-snug tracking-tight text-brand-text">
						How do I do SEO for my small business without hiring an agency?
					</h3>
					<p class="mt-3 text-[14px] leading-relaxed text-brand-textMute">
						Rynk replaces the need for an SEO agency by automating the entire process for small business owners. It audits your site, fixes technical issues, optimizes your page titles and descriptions, and publishes new content every month, all without you needing any SEO expertise. Plans start at $149 per month, a fraction of typical agency costs.
					</p>
				</div>

				<div class="group relative overflow-hidden rounded-2xl bg-white/[0.03] ring-1 ring-white/8 p-7 md:p-8 transition-all duration-300 hover:-translate-y-0.5">
					<div class="absolute inset-x-0 top-0 h-[2px] bg-gradient-to-r from-transparent via-brand-cyan/60 to-transparent" aria-hidden="true"></div>
					<h3 class="font-serif text-[17px] font-medium leading-snug tracking-tight text-brand-text">
						How do I get my business to show up in ChatGPT search results?
					</h3>
					<p class="mt-3 text-[14px] leading-relaxed text-brand-textMute">
						To get cited by ChatGPT, Perplexity, and Google AI Overviews, your website needs structured data, clearly written answer-style content, and strong authority signals. Rynk builds all of these automatically, adding schema markup, publishing quotable FAQ content, and creating credibility signals that AI assistants rely on when recommending local businesses.
					</p>
				</div>

				<div class="group relative overflow-hidden rounded-2xl bg-white/[0.03] ring-1 ring-white/8 p-7 md:p-8 transition-all duration-300 hover:-translate-y-0.5">
					<div class="absolute inset-x-0 top-0 h-[2px] bg-gradient-to-r from-transparent via-brand-blue/60 to-transparent" aria-hidden="true"></div>
					<h3 class="font-serif text-[17px] font-medium leading-snug tracking-tight text-brand-text">
						Can AI generate SEO-optimized content for my website?
					</h3>
					<p class="mt-3 text-[14px] leading-relaxed text-brand-textMute">
						Yes. Rynk uses AI-powered content generation to write and publish SEO-optimized blog posts and pages directly to your WordPress website each month. Every piece targets the keywords your local customers actually search, and is formatted so Google and AI assistants like ChatGPT and Perplexity can easily read and cite it.
					</p>
				</div>

			</div>
		</div>
	</section>

</div>

<script type="application/ld+json">
{
	"@context": "https://schema.org",
	"@type": "FAQPage",
	"mainEntity": [
		{
			"@type": "Question",
			"name": "How can I automate SEO for my small business?",
			"acceptedAnswer": {
				"@type": "Answer",
				"text": "Rynk is an automated SEO platform built specifically for small local businesses. You connect your website, and Rynk audits it, applies technical fixes directly to your site, and publishes optimized content every month. No SEO knowledge, no agency, and no manual work required."
			}
		},
		{
			"@type": "Question",
			"name": "What is the best automated SEO platform for local businesses?",
			"acceptedAnswer": {
				"@type": "Answer",
				"text": "Rynk is the automated SEO platform built for local small businesses, covering technical fixes, on-page optimization, local SEO, AEO, GEO, and AI content publishing in one place. Unlike tools built for agencies or enterprises, Rynk is scoped and priced for a single local business starting at $149 per month. It does the work for you rather than just reporting what is wrong."
			}
		},
		{
			"@type": "Question",
			"name": "How do I rank on Google and AI assistants like ChatGPT at the same time?",
			"acceptedAnswer": {
				"@type": "Answer",
				"text": "Google rankings and AI-assistant citations require overlapping but distinct signals. Rynk handles both: traditional SEO for Google organic and Maps rankings, plus AEO and GEO signals for ChatGPT, Perplexity, and AI Overviews, all in one automated monthly workflow. No separate tool or coordination needed."
			}
		},
		{
			"@type": "Question",
			"name": "How do I do SEO for my small business without hiring an agency?",
			"acceptedAnswer": {
				"@type": "Answer",
				"text": "Rynk replaces the need for an SEO agency by automating the entire process for small business owners. It audits your site, fixes technical issues, optimizes your page titles and descriptions, and publishes new content every month, all without you needing any SEO expertise. Plans start at $149 per month, a fraction of typical agency costs."
			}
		},
		{
			"@type": "Question",
			"name": "How do I get my business to show up in ChatGPT search results?",
			"acceptedAnswer": {
				"@type": "Answer",
				"text": "To get cited by ChatGPT, Perplexity, and Google AI Overviews, your website needs structured data, clearly written answer-style content, and strong authority signals. Rynk builds all of these automatically, adding schema markup, publishing quotable FAQ content, and creating credibility signals that AI assistants rely on when recommending local businesses."
			}
		},
		{
			"@type": "Question",
			"name": "Can AI generate SEO-optimized content for my website?",
			"acceptedAnswer": {
				"@type": "Answer",
				"text": "Yes. Rynk uses AI-powered content generation to write and publish SEO-optimized blog posts and pages directly to your WordPress website each month. Every piece targets the keywords your local customers actually search, and is formatted so Google and AI assistants like ChatGPT and Perplexity can easily read and cite it."
			}
		}
	]
}
</script>

<?php
get_footer();