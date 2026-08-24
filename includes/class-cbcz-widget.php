<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Elementor\Widget_Base;

class Codex_Bento_Collage_Zoom_Widget extends Widget_Base {

	public function get_name() {
		return 'cbcz-bento-collage-zoom';
	}

	public function get_title() {
		return esc_html__( 'Bento Collage Zoom', 'codex-bento-collage-zoom' );
	}

	public function get_icon() {
		return 'eicon-gallery-grid';
	}

	public function get_categories() {
		return array( 'general' );
	}

	public function get_keywords() {
		return array( 'gallery', 'bento', 'collage', 'zoom', 'scroll', 'portrait', 'focus' );
	}

	public function get_script_depends() {
		return array( 'cbcz-widget' );
	}

	public function get_style_depends() {
		return array( 'cbcz-widget' );
	}

	protected function register_controls() {
		$this->register_content_controls();
		$this->register_layout_controls();
		$this->register_motion_controls();
		$this->register_style_controls();
	}

	private function register_content_controls() {
		$this->start_controls_section(
			'content_section',
			array(
				'label' => esc_html__( 'Images & Headline', 'codex-bento-collage-zoom' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$repeater = new Repeater();
		$repeater->add_control(
			'label',
			array(
				'label'       => esc_html__( 'Label', 'codex-bento-collage-zoom' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Portrait', 'codex-bento-collage-zoom' ),
				'label_block' => true,
			)
		);
		$repeater->add_control(
			'image',
			array(
				'label'   => esc_html__( 'Image', 'codex-bento-collage-zoom' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => array( 'active' => true ),
			)
		);
		$repeater->add_control(
			'alt',
			array(
				'label'       => esc_html__( 'Alternative text', 'codex-bento-collage-zoom' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'label_block' => true,
			)
		);
		$repeater->add_control(
			'position',
			array(
				'label'   => esc_html__( 'Focal position', 'codex-bento-collage-zoom' ),
				'type'    => Controls_Manager::SELECT,
				'default' => '50% 50%',
				'options' => array(
					'50% 50%'   => esc_html__( 'Center', 'codex-bento-collage-zoom' ),
					'50% 0%'    => esc_html__( 'Top', 'codex-bento-collage-zoom' ),
					'50% 100%'  => esc_html__( 'Bottom', 'codex-bento-collage-zoom' ),
					'0% 50%'    => esc_html__( 'Left', 'codex-bento-collage-zoom' ),
					'100% 50%'  => esc_html__( 'Right', 'codex-bento-collage-zoom' ),
					'25% 25%'   => esc_html__( 'Top left', 'codex-bento-collage-zoom' ),
					'75% 25%'   => esc_html__( 'Top right', 'codex-bento-collage-zoom' ),
					'25% 75%'   => esc_html__( 'Bottom left', 'codex-bento-collage-zoom' ),
					'75% 75%'   => esc_html__( 'Bottom right', 'codex-bento-collage-zoom' ),
				),
			)
		);

		$this->add_control(
			'items',
			array(
				'label'       => esc_html__( 'Collage images', 'codex-bento-collage-zoom' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => $this->demo_defaults(),
				'title_field' => '{{{ label }}}',
				'description' => esc_html__( 'The collage uses eight slots. Fewer images repeat automatically; only the first eight are used.', 'codex-bento-collage-zoom' ),
			)
		);

		$this->add_control(
			'focus_image',
			array(
				'label'       => esc_html__( 'Image to zoom into', 'codex-bento-collage-zoom' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => '3',
				'options'     => array(
					'1' => esc_html__( 'Image 1', 'codex-bento-collage-zoom' ),
					'2' => esc_html__( 'Image 2', 'codex-bento-collage-zoom' ),
					'3' => esc_html__( 'Image 3', 'codex-bento-collage-zoom' ),
					'4' => esc_html__( 'Image 4', 'codex-bento-collage-zoom' ),
					'5' => esc_html__( 'Image 5', 'codex-bento-collage-zoom' ),
					'6' => esc_html__( 'Image 6', 'codex-bento-collage-zoom' ),
					'7' => esc_html__( 'Image 7', 'codex-bento-collage-zoom' ),
					'8' => esc_html__( 'Image 8', 'codex-bento-collage-zoom' ),
				),
				'description' => esc_html__( 'This source image is moved into the middle bento slot and becomes the full-screen ending.', 'codex-bento-collage-zoom' ),
			)
		);

		$this->add_control(
			'headline',
			array(
				'label'       => esc_html__( 'Headline', 'codex-bento-collage-zoom' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Perfect Imperfections', 'codex-bento-collage-zoom' ),
				'label_block' => true,
				'dynamic'     => array( 'active' => true ),
			)
		);

		$this->add_control(
			'aria_label',
			array(
				'label'       => esc_html__( 'Section accessibility label', 'codex-bento-collage-zoom' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'A portrait collage zooms into its central image', 'codex-bento-collage-zoom' ),
				'label_block' => true,
			)
		);

		$this->end_controls_section();
	}

	private function register_layout_controls() {
		$this->start_controls_section(
			'layout_section',
			array(
				'label' => esc_html__( 'Collage Layout', 'codex-bento-collage-zoom' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_responsive_control(
			'gap',
			array(
				'label'      => esc_html__( 'Gap', 'codex-bento-collage-zoom' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 40, 'step' => 1 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 8 ),
				'selectors'  => array( '{{WRAPPER}} .cbcz-widget' => '--cbcz-gap: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_control(
			'radius',
			array(
				'label'      => esc_html__( 'Tile corner radius', 'codex-bento-collage-zoom' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 48, 'step' => 1 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 3 ),
				'selectors'  => array( '{{WRAPPER}} .cbcz-widget' => '--cbcz-radius: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_control(
			'final_height',
			array(
				'label'       => esc_html__( 'Final image height', 'codex-bento-collage-zoom' ),
				'type'        => Controls_Manager::NUMBER,
				'min'         => 100,
				'max'         => 140,
				'step'        => 1,
				'default'     => 114,
				'description' => esc_html__( 'A little vertical overscan keeps the focused image edge-to-edge on wide screens.', 'codex-bento-collage-zoom' ),
			)
		);

		$this->add_control(
			'full_bleed',
			array(
				'label'        => esc_html__( 'Full browser width', 'codex-bento-collage-zoom' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'codex-bento-collage-zoom' ),
				'label_off'    => esc_html__( 'No', 'codex-bento-collage-zoom' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->end_controls_section();
	}

	private function register_motion_controls() {
		$this->start_controls_section(
			'motion_section',
			array(
				'label' => esc_html__( 'Motion', 'codex-bento-collage-zoom' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'scroll_distance',
			array(
				'label'      => esc_html__( 'Scroll distance', 'codex-bento-collage-zoom' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( '%' ),
				'range'      => array( '%' => array( 'min' => 200, 'max' => 600, 'step' => 25 ) ),
				'default'    => array( 'unit' => '%', 'size' => 300 ),
			)
		);

		$this->add_control(
			'headline_start',
			array(
				'label'       => esc_html__( 'Headline entrance point', 'codex-bento-collage-zoom' ),
				'type'        => Controls_Manager::NUMBER,
				'min'         => 0.4,
				'max'         => 0.9,
				'step'        => 0.05,
				'default'     => 0.67,
				'description' => esc_html__( 'The reference-style caption begins as the focused image is nearly settled.', 'codex-bento-collage-zoom' ),
			)
		);

		$this->add_control(
			'scrub_smoothing',
			array(
				'label'       => esc_html__( 'Scrub smoothing', 'codex-bento-collage-zoom' ),
				'type'        => Controls_Manager::NUMBER,
				'min'         => 0,
				'max'         => 2,
				'step'        => 0.1,
				'default'     => 0.4,
				'description' => esc_html__( 'A short catch-up softens wheel and touchpad steps. Zero uses the balanced 0.4-second default.', 'codex-bento-collage-zoom' ),
			)
		);

		$this->add_control(
			'mobile_behavior',
			array(
				'label'   => esc_html__( 'Phones', 'codex-bento-collage-zoom' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'static',
				'options' => array(
					'static'  => esc_html__( 'Static focused image', 'codex-bento-collage-zoom' ),
					'animate' => esc_html__( 'Run full animation', 'codex-bento-collage-zoom' ),
				),
			)
		);

		$this->add_control(
			'overlay_start',
			array(
				'label'      => esc_html__( 'Opening overlay opacity', 'codex-bento-collage-zoom' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( '%' ),
				'range'      => array( '%' => array( 'min' => 0, 'max' => 70, 'step' => 1 ) ),
				'default'    => array( 'unit' => '%', 'size' => 0 ),
			)
		);

		$this->add_control(
			'overlay_end',
			array(
				'label'      => esc_html__( 'Final overlay opacity', 'codex-bento-collage-zoom' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( '%' ),
				'range'      => array( '%' => array( 'min' => 0, 'max' => 70, 'step' => 1 ) ),
				'default'    => array( 'unit' => '%', 'size' => 18 ),
			)
		);

		$this->end_controls_section();
	}

	private function register_style_controls() {
		$this->start_controls_section(
			'style_section',
			array(
				'label' => esc_html__( 'Appearance', 'codex-bento-collage-zoom' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'background_color',
			array(
				'label'     => esc_html__( 'Background', 'codex-bento-collage-zoom' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#151619',
				'selectors' => array( '{{WRAPPER}} .cbcz-widget' => '--cbcz-background: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'overlay_color',
			array(
				'label'     => esc_html__( 'Overlay color', 'codex-bento-collage-zoom' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#000000',
				'selectors' => array( '{{WRAPPER}} .cbcz-widget' => '--cbcz-overlay-color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'headline_color',
			array(
				'label'     => esc_html__( 'Headline color', 'codex-bento-collage-zoom' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => array( '{{WRAPPER}} .cbcz-headline' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'headline_typography',
				'selector' => '{{WRAPPER}} .cbcz-headline',
			)
		);

		$this->add_responsive_control(
			'headline_max_width',
			array(
				'label'      => esc_html__( 'Headline max width', 'codex-bento-collage-zoom' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'vw' ),
				'range'      => array(
					'px' => array( 'min' => 260, 'max' => 1500, 'step' => 10 ),
					'vw' => array( 'min' => 30, 'max' => 95, 'step' => 1 ),
				),
				'default'    => array( 'unit' => 'vw', 'size' => 86 ),
				'selectors'  => array( '{{WRAPPER}} .cbcz-headline' => 'max-inline-size: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_responsive_control(
			'headline_alignment',
			array(
				'label'   => esc_html__( 'Headline alignment', 'codex-bento-collage-zoom' ),
				'type'    => Controls_Manager::CHOOSE,
				'options' => array(
					'left'   => array( 'title' => esc_html__( 'Left', 'codex-bento-collage-zoom' ), 'icon' => 'eicon-text-align-left' ),
					'center' => array( 'title' => esc_html__( 'Center', 'codex-bento-collage-zoom' ), 'icon' => 'eicon-text-align-center' ),
					'right'  => array( 'title' => esc_html__( 'Right', 'codex-bento-collage-zoom' ), 'icon' => 'eicon-text-align-right' ),
				),
				'default'   => 'center',
				'toggle'    => false,
				'selectors' => array( '{{WRAPPER}} .cbcz-headline' => 'text-align: {{VALUE}};' ),
			)
		);

		$this->end_controls_section();
	}

	private function demo_defaults() {
		$defaults = array();

		for ( $index = 1; $index <= 8; $index++ ) {
			$number     = str_pad( (string) $index, 2, '0', STR_PAD_LEFT );
			$defaults[] = array(
				'label'    => sprintf( esc_html__( 'Portrait %s', 'codex-bento-collage-zoom' ), $number ),
				'image'    => array( 'url' => CBCZ_URL . 'assets/demo/' . $number . '.svg' ),
				'alt'      => '',
				'position' => '50% 50%',
			);
		}

		return $defaults;
	}

	private function setting_number( $settings, $key, $fallback ) {
		if ( isset( $settings[ $key ]['size'] ) && is_numeric( $settings[ $key ]['size'] ) ) {
			return (float) $settings[ $key ]['size'];
		}

		if ( isset( $settings[ $key ] ) && is_numeric( $settings[ $key ] ) ) {
			return (float) $settings[ $key ];
		}

		return (float) $fallback;
	}

	private function collage_slots( $items, $focus_source ) {
		$selected = array_slice( $items, 0, 8 );
		$seed     = $selected;

		while ( count( $selected ) < 8 ) {
			$selected[] = $seed[ count( $selected ) % count( $seed ) ];
		}

		$focus_index = max( 0, min( 7, $focus_source - 1 ) );
		$focus_item  = $selected[ $focus_index ];
		array_splice( $selected, $focus_index, 1 );

		$slots = array();
		for ( $slot = 0; $slot < 8; $slot++ ) {
			$slots[] = ( 2 === $slot ) ? $focus_item : array_shift( $selected );
		}

		return $slots;
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$items    = array();

		foreach ( (array) ( $settings['items'] ?? array() ) as $item ) {
			$url = isset( $item['image']['url'] ) ? esc_url_raw( $item['image']['url'] ) : '';
			if ( '' === $url ) {
				continue;
			}

			$items[] = array(
				'url'      => $url,
				'alt'      => isset( $item['alt'] ) ? sanitize_text_field( $item['alt'] ) : '',
				'position' => isset( $item['position'] ) ? sanitize_text_field( $item['position'] ) : '50% 50%',
			);
		}

		if ( empty( $items ) ) {
			$items[] = array(
				'url'      => CBCZ_URL . 'assets/demo/01.svg',
				'alt'      => '',
				'position' => '50% 50%',
			);
		}

		$focus_source = max( 1, min( 8, isset( $settings['focus_image'] ) ? (int) $settings['focus_image'] : 3 ) );
		$slots        = $this->collage_slots( $items, $focus_source );
		$distance     = max( 200, min( 600, $this->setting_number( $settings, 'scroll_distance', 300 ) ) );
		$headline     = isset( $settings['headline'] ) ? $settings['headline'] : '';
		$aria         = isset( $settings['aria_label'] ) ? $settings['aria_label'] : '';
		$smoothing    = isset( $settings['scrub_smoothing'] ) ? (float) $settings['scrub_smoothing'] : 0.4;

		if ( $smoothing <= 0 ) {
			$smoothing = 0.4;
		}

		$motion_settings = array(
			'scrollDistance' => $distance,
			'headlineStart'  => max( 0.4, min( 0.9, isset( $settings['headline_start'] ) ? (float) $settings['headline_start'] : 0.67 ) ),
			'scrub'          => max( 0.1, min( 2, $smoothing ) ),
			'finalHeight'    => max( 100, min( 140, isset( $settings['final_height'] ) ? (float) $settings['final_height'] : 114 ) ),
			'overlayStart'   => max( 0, min( 70, $this->setting_number( $settings, 'overlay_start', 0 ) ) ),
			'overlayEnd'     => max( 0, min( 70, $this->setting_number( $settings, 'overlay_end', 18 ) ) ),
			'mobileBehavior' => ( isset( $settings['mobile_behavior'] ) && 'animate' === $settings['mobile_behavior'] ) ? 'animate' : 'static',
		);

		$classes = array( 'cbcz-widget' );
		if ( ! isset( $settings['full_bleed'] ) || 'yes' === $settings['full_bleed'] ) {
			$classes[] = 'cbcz-widget--fullbleed';
		}
		if ( 'animate' === $motion_settings['mobileBehavior'] ) {
			$classes[] = 'cbcz-widget--mobile-animate';
		}
		?>
		<div class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>" style="--cbcz-section-vh:<?php echo esc_attr( (string) ( 100 + $distance ) ); ?>;" data-cbcz-settings="<?php echo esc_attr( wp_json_encode( $motion_settings ) ); ?>">
			<section class="cbcz-stage" role="region" aria-label="<?php echo esc_attr( $aria ); ?>">
				<div class="cbcz-collage" aria-hidden="true">
					<?php foreach ( $slots as $index => $item ) : ?>
						<figure class="cbcz-item cbcz-item--<?php echo esc_attr( (string) $index ); ?><?php echo 2 === $index ? ' cbcz-item--focus' : ''; ?>">
							<img class="cbcz-image" src="<?php echo esc_url( $item['url'] ); ?>" alt="<?php echo esc_attr( $item['alt'] ); ?>" style="object-position:<?php echo esc_attr( $item['position'] ); ?>" loading="eager" decoding="async">
						</figure>
					<?php endforeach; ?>
				</div>
				<div class="cbcz-overlay" aria-hidden="true"></div>
				<?php if ( '' !== trim( $headline ) ) : ?>
					<h2 class="cbcz-headline"><?php echo esc_html( $headline ); ?></h2>
				<?php endif; ?>
			</section>
		</div>
		<?php
	}
}
