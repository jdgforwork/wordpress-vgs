<?php
/**
 * Hero slider component.
 *
 * @package _tw
 */

$slides = vgs_get_home_slides();

if ( empty( $slides ) ) {
	return;
}

$slide_count = count( $slides );
?>

<section class="vgs-hero-slider relative overflow-hidden bg-neutral-900" aria-label="<?php esc_attr_e( 'Destacados', '_tw' ); ?>">
	<div class="vgs-hero-slider__track relative">
		<?php foreach ( $slides as $index => $slide ) : ?>
			<div
				class="vgs-hero-slide <?php echo 0 === $index ? 'is-active' : ''; ?>"
				data-slide="<?php echo esc_attr( (string) $index ); ?>"
				<?php echo 0 === $index ? '' : 'hidden'; ?>
			>
				<div class="relative min-h-[280px] sm:min-h-[360px] lg:min-h-[480px]">
					<img
						src="<?php echo esc_url( $slide['image'] ); ?>"
						alt="<?php echo esc_attr( $slide['title'] ); ?>"
						class="absolute inset-0 h-full w-full object-cover"
						<?php echo 0 === $index ? 'fetchpriority="high"' : 'loading="lazy"'; ?>
					>
					<div class="absolute inset-0 bg-black/45"></div>

					<div class="relative mx-auto flex h-full max-w-6xl items-center px-4 py-12 sm:px-6 lg:px-8">
						<div class="max-w-xl text-white">
							<?php if ( $slide['title'] ) : ?>
								<h2 class="mb-3 text-3xl font-bold leading-tight sm:text-4xl lg:text-5xl">
									<?php echo esc_html( $slide['title'] ); ?>
								</h2>
							<?php endif; ?>

							<?php if ( $slide['subtitle'] ) : ?>
								<p class="mb-6 text-base text-neutral-100 sm:text-lg">
									<?php echo esc_html( $slide['subtitle'] ); ?>
								</p>
							<?php endif; ?>

							<?php if ( $slide['button_text'] && $slide['button_url'] ) : ?>
								<a
									href="<?php echo esc_url( $slide['button_url'] ); ?>"
									class="inline-flex items-center rounded-md bg-primary px-5 py-3 text-sm font-semibold text-white transition hover:opacity-90"
								>
									<?php echo esc_html( $slide['button_text'] ); ?>
								</a>
							<?php endif; ?>
						</div>
					</div>
				</div>
			</div>
		<?php endforeach; ?>
	</div>

	<?php if ( $slide_count > 1 ) : ?>
		<button
			type="button"
			class="vgs-hero-slider__prev absolute left-3 top-1/2 z-10 -translate-y-1/2 rounded-full bg-white/90 p-2 text-neutral-800 shadow hover:bg-white sm:left-5"
			aria-label="<?php esc_attr_e( 'Diapositiva anterior', '_tw' ); ?>"
		>
			<span aria-hidden="true">‹</span>
		</button>
		<button
			type="button"
			class="vgs-hero-slider__next absolute right-3 top-1/2 z-10 -translate-y-1/2 rounded-full bg-white/90 p-2 text-neutral-800 shadow hover:bg-white sm:right-5"
			aria-label="<?php esc_attr_e( 'Diapositiva siguiente', '_tw' ); ?>"
		>
			<span aria-hidden="true">›</span>
		</button>

		<div class="vgs-hero-slider__dots absolute bottom-4 left-1/2 z-10 flex -translate-x-1/2 gap-2">
			<?php for ( $i = 0; $i < $slide_count; $i++ ) : ?>
				<button
					type="button"
					class="vgs-hero-slider__dot h-2.5 w-2.5 rounded-full bg-white/50 <?php echo 0 === $i ? 'is-active bg-white' : ''; ?>"
					data-slide-to="<?php echo esc_attr( (string) $i ); ?>"
					aria-label="<?php echo esc_attr( sprintf( __( 'Ir a la diapositiva %d', '_tw' ), $i + 1 ) ); ?>"
				></button>
			<?php endfor; ?>
		</div>
	<?php endif; ?>
</section>
