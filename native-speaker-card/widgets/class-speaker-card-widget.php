<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;
use Elementor\Repeater;
use Elementor\Widget_Base;

class NSC_Speaker_Card_Widget extends Widget_Base {
    public function get_name() { return 'nsc-speaker-card'; }
    public function get_title() { return esc_html__( 'Speaker Card', 'native-speaker-card' ); }
    public function get_icon() { return 'eicon-person'; }
    public function get_categories() { return [ 'kenes-elements' ]; }
    public function get_keywords() { return [ 'speaker', 'profile', 'faculty', 'person', 'card' ]; }
    public function get_style_depends() { return [ 'nsc-speaker-card' ]; }
    public function get_script_depends() { return [ 'nsc-speaker-card' ]; }

    protected function register_controls() {
        $this->start_controls_section( 'section_content', [ 'label' => esc_html__( 'Speaker', 'native-speaker-card' ) ] );
        $this->add_control( 'photo', [
            'label' => esc_html__( 'Photo', 'native-speaker-card' ),
            'type' => Controls_Manager::MEDIA,
            'default' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ],
        ] );
        $this->add_control( 'name', [ 'label' => esc_html__( 'Name', 'native-speaker-card' ), 'type' => Controls_Manager::TEXT, 'default' => 'Fernando de Pablo', 'label_block' => true ] );
        $this->add_control( 'position', [ 'label' => esc_html__( 'Position', 'native-speaker-card' ), 'type' => Controls_Manager::TEXTAREA, 'default' => "Digital Office Director,\nCity of Madrid, Spain", 'rows' => 3 ] );
        $this->add_control( 'photo_alt', [ 'label' => esc_html__( 'Photo alt text', 'native-speaker-card' ), 'type' => Controls_Manager::TEXT, 'default' => 'Speaker portrait', 'label_block' => true ] );
        $this->end_controls_section();

        $this->start_controls_section( 'section_social', [ 'label' => esc_html__( 'Social Icons', 'native-speaker-card' ) ] );
        $repeater = new Repeater();
        $repeater->add_control( 'icon', [ 'label' => esc_html__( 'Icon', 'native-speaker-card' ), 'type' => Controls_Manager::ICONS, 'default' => [ 'value' => 'fab fa-linkedin', 'library' => 'fa-brands' ] ] );
        $repeater->add_control( 'url', [ 'label' => esc_html__( 'Link', 'native-speaker-card' ), 'type' => Controls_Manager::URL, 'placeholder' => 'https://linkedin.com/in/...' ] );
        $repeater->add_control( 'label', [ 'label' => esc_html__( 'Accessible label', 'native-speaker-card' ), 'type' => Controls_Manager::TEXT, 'default' => 'LinkedIn' ] );
        $this->add_control( 'social_items', [
            'label' => esc_html__( 'Social links', 'native-speaker-card' ),
            'type' => Controls_Manager::REPEATER,
            'fields' => $repeater->get_controls(),
            'default' => [ [ 'label' => 'LinkedIn', 'icon' => [ 'value' => 'fab fa-linkedin', 'library' => 'fa-brands' ] ] ],
            'title_field' => '{{{ label }}}',
        ] );
        $this->end_controls_section();

        $this->start_controls_section( 'section_popup', [ 'label' => esc_html__( 'Info Popup', 'native-speaker-card' ) ] );
        $this->add_control( 'show_info', [ 'label' => esc_html__( 'Show info button', 'native-speaker-card' ), 'type' => Controls_Manager::SWITCHER, 'label_on' => 'Yes', 'label_off' => 'No', 'return_value' => 'yes', 'default' => 'yes' ] );
        $this->add_control( 'info_icon', [ 'label' => esc_html__( 'Info icon', 'native-speaker-card' ), 'type' => Controls_Manager::ICONS, 'default' => [ 'value' => 'fas fa-info-circle', 'library' => 'fa-solid' ], 'condition' => [ 'show_info' => 'yes' ] ] );
        $this->add_control( 'popup_title', [ 'label' => esc_html__( 'Popup title', 'native-speaker-card' ), 'type' => Controls_Manager::TEXT, 'default' => 'About the speaker', 'condition' => [ 'show_info' => 'yes' ] ] );
        $this->add_control( 'popup_content', [ 'label' => esc_html__( 'Popup content', 'native-speaker-card' ), 'type' => Controls_Manager::WYSIWYG, 'default' => '<p>Add the speaker biography here.</p>', 'condition' => [ 'show_info' => 'yes' ] ] );
        $this->end_controls_section();

        $this->start_controls_section( 'section_country', [ 'label' => esc_html__( 'Country', 'native-speaker-card' ) ] );
        $this->add_control( 'country_display', [
            'label' => esc_html__( 'Display', 'native-speaker-card' ), 'type' => Controls_Manager::SELECT,
            'default' => 'flag', 'options' => [ 'none' => 'Hidden', 'name' => 'Country name', 'flag' => 'Flag', 'both' => 'Flag and name' ],
        ] );
        $this->add_control( 'country_name', [ 'label' => esc_html__( 'Country name', 'native-speaker-card' ), 'type' => Controls_Manager::TEXT, 'default' => 'Spain', 'condition' => [ 'country_display!' => 'none' ] ] );
        $this->add_control( 'country_flag', [ 'label' => esc_html__( 'Flag image', 'native-speaker-card' ), 'type' => Controls_Manager::MEDIA, 'condition' => [ 'country_display' => [ 'flag', 'both' ] ] ] );
        $this->end_controls_section();

        $this->start_controls_section( 'section_company', [ 'label' => esc_html__( 'Company', 'native-speaker-card' ) ] );
        $this->add_control( 'company_logo', [ 'label' => esc_html__( 'Company logo', 'native-speaker-card' ), 'type' => Controls_Manager::MEDIA ] );
        $this->add_control( 'company_name', [ 'label' => esc_html__( 'Company name / logo alt', 'native-speaker-card' ), 'type' => Controls_Manager::TEXT, 'default' => 'Company' ] );
        $this->add_control( 'company_url', [ 'label' => esc_html__( 'Company link', 'native-speaker-card' ), 'type' => Controls_Manager::URL, 'placeholder' => 'https://company.com', 'show_external' => true ] );
        $this->end_controls_section();

        $this->register_style_controls();
    }

    private function register_style_controls() {
        $this->start_controls_section( 'style_card', [ 'label' => esc_html__( 'Card', 'native-speaker-card' ), 'tab' => Controls_Manager::TAB_STYLE ] );
        $this->add_group_control( Group_Control_Background::get_type(), [ 'name' => 'card_bg', 'selector' => '{{WRAPPER}} .nsc-card' ] );
        $this->add_group_control( Group_Control_Border::get_type(), [ 'name' => 'card_border', 'selector' => '{{WRAPPER}} .nsc-card' ] );
        $this->add_group_control( Group_Control_Box_Shadow::get_type(), [ 'name' => 'card_shadow', 'selector' => '{{WRAPPER}} .nsc-card' ] );
        $this->add_responsive_control( 'card_radius', [ 'label' => 'Border radius', 'type' => Controls_Manager::DIMENSIONS, 'size_units' => [ 'px', '%' ], 'default' => [ 'top' => 22, 'right' => 22, 'bottom' => 22, 'left' => 22, 'unit' => 'px', 'isLinked' => true ], 'selectors' => [ '{{WRAPPER}} .nsc-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ] ] );
        $this->add_responsive_control( 'card_min_height', [ 'label' => 'Minimum height', 'type' => Controls_Manager::SLIDER, 'size_units' => [ 'px' ], 'range' => [ 'px' => [ 'min' => 300, 'max' => 900 ] ], 'selectors' => [ '{{WRAPPER}} .nsc-card' => 'min-height: {{SIZE}}{{UNIT}};' ] ] );
        $this->end_controls_section();

        $this->start_controls_section( 'style_photo', [ 'label' => esc_html__( 'Photo', 'native-speaker-card' ), 'tab' => Controls_Manager::TAB_STYLE ] );
        $this->add_responsive_control( 'photo_height', [ 'label' => 'Height', 'type' => Controls_Manager::SLIDER, 'size_units' => [ 'px', 'vw' ], 'range' => [ 'px' => [ 'min' => 180, 'max' => 600 ] ], 'default' => [ 'size' => 260, 'unit' => 'px' ], 'selectors' => [ '{{WRAPPER}} .nsc-photo-wrap' => 'height: {{SIZE}}{{UNIT}};' ] ] );
        $this->add_control( 'photo_object_fit', [
            'label' => esc_html__( 'Object Fit', 'native-speaker-card' ),
            'type' => Controls_Manager::SELECT,
            'default' => 'cover',
            'options' => [
                'cover' => 'Cover',
                'contain' => 'Contain',
                'fill' => 'Fill',
                'none' => 'None',
                'scale-down' => 'Scale Down',
            ],
            'selectors' => [
                '{{WRAPPER}} .nsc-photo-wrap' => '--nsc-photo-object-fit: {{VALUE}};',
            ],
        ] );
        $this->add_control( 'photo_separator_heading', [ 'label' => esc_html__( 'Bottom Separator', 'native-speaker-card' ), 'type' => Controls_Manager::HEADING, 'separator' => 'before' ] );
        $this->add_control( 'photo_separator_style', [
            'label' => esc_html__( 'Style', 'native-speaker-card' ),
            'type' => Controls_Manager::SELECT,
            'default' => 'curve',
            'options' => [
                'none' => 'None', 'mountains' => 'Mountains', 'drops' => 'Drops', 'clouds' => 'Clouds',
                'zigzag' => 'Zigzag', 'pyramids' => 'Pyramids', 'triangle' => 'Triangle',
                'triangle-asymmetrical' => 'Triangle Asymmetrical', 'tilt' => 'Tilt',
                'tilt-opacity' => 'Tilt Opacity', 'fan-opacity' => 'Fan Opacity', 'curve' => 'Curve',
                'curve-asymmetrical' => 'Curve Asymmetrical', 'waves' => 'Waves',
                'wave-asymmetrical' => esc_html__( 'Asymmetrical Wave', 'native-speaker-card' ),
                'waves-brush' => 'Waves Brush', 'waves-pattern' => 'Waves Pattern', 'arrow' => 'Arrow',
                'split' => 'Split', 'book' => 'Book', 'line' => 'Straight line',
            ],
            'prefix_class' => 'nsc-separator-',
        ] );
        $this->add_control( 'photo_separator_color', [ 'label' => esc_html__( 'Color', 'native-speaker-card' ), 'type' => Controls_Manager::COLOR, 'default' => '#ffffff', 'selectors' => [ '{{WRAPPER}} .nsc-card' => '--nsc-separator-color: {{VALUE}};' ], 'condition' => [ 'photo_separator_style!' => 'none' ] ] );
        $this->add_responsive_control( 'photo_separator_height', [ 'label' => esc_html__( 'Height', 'native-speaker-card' ), 'type' => Controls_Manager::SLIDER, 'size_units' => [ 'px' ], 'range' => [ 'px' => [ 'min' => 4, 'max' => 120 ] ], 'default' => [ 'size' => 30, 'unit' => 'px' ], 'selectors' => [ '{{WRAPPER}} .nsc-card' => '--nsc-separator-height: {{SIZE}}{{UNIT}};' ], 'condition' => [ 'photo_separator_style!' => [ 'none', 'line' ] ] ] );
        $this->add_responsive_control( 'photo_separator_width', [ 'label' => esc_html__( 'Shape Width', 'native-speaker-card' ), 'type' => Controls_Manager::SLIDER, 'size_units' => [ '%' ], 'range' => [ '%' => [ 'min' => 100, 'max' => 200 ] ], 'default' => [ 'size' => 110, 'unit' => '%' ], 'selectors' => [ '{{WRAPPER}} .nsc-card' => '--nsc-separator-width: {{SIZE}}{{UNIT}};' ], 'condition' => [ 'photo_separator_style' => [ 'curve', 'curve-asymmetrical', 'waves', 'waves-brush' ] ] ] );
        $this->add_responsive_control( 'photo_separator_line_width', [ 'label' => esc_html__( 'Line Thickness', 'native-speaker-card' ), 'type' => Controls_Manager::SLIDER, 'size_units' => [ 'px' ], 'range' => [ 'px' => [ 'min' => 1, 'max' => 20 ] ], 'default' => [ 'size' => 3, 'unit' => 'px' ], 'selectors' => [ '{{WRAPPER}} .nsc-card' => '--nsc-separator-line: {{SIZE}}{{UNIT}};' ], 'condition' => [ 'photo_separator_style' => 'line' ] ] );
        $this->end_controls_section();

        $this->start_controls_section( 'style_content', [ 'label' => esc_html__( 'Content', 'native-speaker-card' ), 'tab' => Controls_Manager::TAB_STYLE ] );
        $this->add_responsive_control( 'content_padding', [ 'label' => 'Padding', 'type' => Controls_Manager::DIMENSIONS, 'size_units' => [ 'px', '%' ], 'default' => [ 'top' => 28, 'right' => 24, 'bottom' => 28, 'left' => 24, 'unit' => 'px', 'isLinked' => false ], 'selectors' => [ '{{WRAPPER}} .nsc-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ] ] );
        $this->add_control( 'name_color', [ 'label' => 'Name color', 'type' => Controls_Manager::COLOR, 'default' => '#160075', 'selectors' => [ '{{WRAPPER}} .nsc-name' => 'color: {{VALUE}};' ] ] );
        $this->add_group_control( Group_Control_Typography::get_type(), [ 'name' => 'name_typography', 'selector' => '{{WRAPPER}} .nsc-name' ] );
        $this->add_control( 'position_color', [ 'label' => 'Position color', 'type' => Controls_Manager::COLOR, 'default' => '#24136f', 'selectors' => [ '{{WRAPPER}} .nsc-position' => 'color: {{VALUE}};' ] ] );
        $this->add_group_control( Group_Control_Typography::get_type(), [ 'name' => 'position_typography', 'selector' => '{{WRAPPER}} .nsc-position' ] );
        $this->add_control( 'country_color', [ 'label' => 'Country color', 'type' => Controls_Manager::COLOR, 'default' => '#160075', 'selectors' => [ '{{WRAPPER}} .nsc-country' => 'color: {{VALUE}};' ] ] );
        $this->end_controls_section();

        $this->start_controls_section( 'style_icons', [ 'label' => esc_html__( 'Icons & Flag', 'native-speaker-card' ), 'tab' => Controls_Manager::TAB_STYLE ] );
        $this->add_control( 'icon_color', [ 'label' => 'Icon color', 'type' => Controls_Manager::COLOR, 'default' => '#351080', 'selectors' => [ '{{WRAPPER}} .nsc-action' => 'color: {{VALUE}};' ] ] );
        $this->add_control( 'icon_bg', [ 'label' => 'Icon background', 'type' => Controls_Manager::COLOR, 'default' => '#ffffff', 'selectors' => [ '{{WRAPPER}} .nsc-action' => 'background-color: {{VALUE}};' ] ] );
        $this->add_responsive_control( 'icon_size', [ 'label' => 'Icon size', 'type' => Controls_Manager::SLIDER, 'range' => [ 'px' => [ 'min' => 12, 'max' => 50 ] ], 'default' => [ 'size' => 18 ], 'selectors' => [ '{{WRAPPER}} .nsc-action' => 'font-size: {{SIZE}}px;', '{{WRAPPER}} .nsc-action svg' => 'width: {{SIZE}}px; height: {{SIZE}}px;' ] ] );
        $this->add_responsive_control( 'flag_width', [ 'label' => 'Flag width', 'type' => Controls_Manager::SLIDER, 'range' => [ 'px' => [ 'min' => 20, 'max' => 120 ] ], 'default' => [ 'size' => 34 ], 'selectors' => [ '{{WRAPPER}} .nsc-flag' => 'width: {{SIZE}}px;' ] ] );
        $this->add_group_control( Group_Control_Border::get_type(), [ 'name' => 'flag_border', 'selector' => '{{WRAPPER}} .nsc-flag' ] );
        $this->add_responsive_control( 'flag_border_radius', [
            'label' => esc_html__( 'Flag Border Radius', 'native-speaker-card' ),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px', '%' ],
            'selectors' => [
                '{{WRAPPER}} .nsc-flag' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ] );
        $this->end_controls_section();

        $this->start_controls_section( 'style_logo', [ 'label' => esc_html__( 'Company Logo', 'native-speaker-card' ), 'tab' => Controls_Manager::TAB_STYLE ] );
        $this->add_responsive_control( 'logo_width', [ 'label' => 'Maximum width', 'type' => Controls_Manager::SLIDER, 'size_units' => [ 'px', '%' ], 'range' => [ 'px' => [ 'min' => 40, 'max' => 400 ], '%' => [ 'min' => 10, 'max' => 100 ] ], 'default' => [ 'size' => 75, 'unit' => '%' ], 'selectors' => [ '{{WRAPPER}} .nsc-company-logo' => 'max-width: {{SIZE}}{{UNIT}};' ] ] );
        $this->add_responsive_control( 'logo_spacing', [ 'label' => 'Top spacing', 'type' => Controls_Manager::SLIDER, 'range' => [ 'px' => [ 'min' => 0, 'max' => 150 ] ], 'default' => [ 'size' => 60 ], 'selectors' => [ '{{WRAPPER}} .nsc-company' => 'padding-top: {{SIZE}}px;' ] ] );
        $this->end_controls_section();

        $this->start_controls_section( 'style_popup', [ 'label' => esc_html__( 'Popup', 'native-speaker-card' ), 'tab' => Controls_Manager::TAB_STYLE ] );
        $this->add_control( 'popup_accent', [ 'label' => 'Accent color', 'type' => Controls_Manager::COLOR, 'default' => '#240075', 'selectors' => [ '{{WRAPPER}} .nsc-modal-close' => 'color: {{VALUE}};', '{{WRAPPER}} .nsc-modal-title' => 'color: {{VALUE}};' ] ] );
        $this->add_responsive_control( 'popup_width', [ 'label' => esc_html__( 'Popup Width', 'native-speaker-card' ), 'type' => Controls_Manager::SLIDER, 'size_units' => [ 'px', '%', 'vw' ], 'range' => [ 'px' => [ 'min' => 280, 'max' => 1400 ], '%' => [ 'min' => 30, 'max' => 100 ], 'vw' => [ 'min' => 30, 'max' => 100 ] ], 'default' => [ 'size' => 560, 'unit' => 'px' ], 'tablet_default' => [ 'size' => 80, 'unit' => '%' ], 'mobile_default' => [ 'size' => 95, 'unit' => '%' ], 'selectors' => [ 'body > .nsc-modal#nsc-modal-{{ID}} .nsc-modal-dialog' => 'width: {{SIZE}}{{UNIT}}; max-width: {{SIZE}}{{UNIT}};' ] ] );
        $this->end_controls_section();
    }

    private function link_attributes( $url ) {
        $attrs = '';
        if ( empty( $url['url'] ) ) { return $attrs; }
        $attrs .= ' href="' . esc_url( $url['url'] ) . '"';
        if ( ! empty( $url['is_external'] ) ) { $attrs .= ' target="_blank"'; }
        if ( ! empty( $url['nofollow'] ) ) { $attrs .= ' rel="nofollow"'; }
        return $attrs;
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        $uid = 'nsc-modal-' . $this->get_id();
        ?>
        <article class="nsc-card">
            <div class="nsc-photo-wrap">
                <?php if ( ! empty( $s['photo']['url'] ) ) : ?>
                    <img class="nsc-photo" src="<?php echo esc_url( $s['photo']['url'] ); ?>" alt="<?php echo esc_attr( $s['photo_alt'] ); ?>">
                <?php endif; ?>
                <div class="nsc-actions">
                    <?php foreach ( $s['social_items'] as $item ) :
                        if ( empty( $item['url']['url'] ) ) { continue; } ?>
                        <a class="nsc-action"<?php echo $this->link_attributes( $item['url'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> aria-label="<?php echo esc_attr( $item['label'] ); ?>">
                            <?php Icons_Manager::render_icon( $item['icon'], [ 'aria-hidden' => 'true' ] ); ?>
                        </a>
                    <?php endforeach; ?>
                    <?php if ( 'yes' === $s['show_info'] ) : ?>
                        <button class="nsc-action nsc-info-trigger" type="button" aria-label="<?php esc_attr_e( 'Open speaker information', 'native-speaker-card' ); ?>" aria-controls="<?php echo esc_attr( $uid ); ?>" aria-expanded="false">
                            <?php Icons_Manager::render_icon( $s['info_icon'], [ 'aria-hidden' => 'true' ] ); ?>
                        </button>
                    <?php endif; ?>
                </div>
                <div class="nsc-photo-divider" aria-hidden="true"></div>
                <svg class="nsc-photo-divider nsc-photo-divider-wave" aria-hidden="true" focusable="false" viewBox="0 0 260 48" preserveAspectRatio="none">
                    <path opacity=".32" d="M0 29 C79 51 168 -8 260 5 V48 H0 Z"/>
                    <path d="M0 38 C79 62 168 0 260 18 V48 H0 Z"/>
                </svg>
            </div>

            <div class="nsc-content">
                <?php if ( in_array( $s['country_display'], [ 'flag', 'both' ], true ) && ! empty( $s['country_flag']['url'] ) ) : ?>
                    <div class="nsc-country nsc-country-overlap">
                        <img class="nsc-flag" src="<?php echo esc_url( $s['country_flag']['url'] ); ?>" alt="<?php echo esc_attr( $s['country_name'] ); ?>">
                        <?php if ( 'both' === $s['country_display'] ) : ?><span><?php echo esc_html( $s['country_name'] ); ?></span><?php endif; ?>
                    </div>
                <?php elseif ( 'name' === $s['country_display'] && $s['country_name'] ) : ?>
                    <div class="nsc-country nsc-country-overlap"><?php echo esc_html( $s['country_name'] ); ?></div>
                <?php endif; ?>

                <?php if ( $s['name'] ) : ?><h3 class="nsc-name"><?php echo esc_html( $s['name'] ); ?></h3><?php endif; ?>
                <?php if ( $s['position'] ) : ?><div class="nsc-position"><?php echo nl2br( esc_html( $s['position'] ) ); ?></div><?php endif; ?>

                <?php if ( ! empty( $s['company_logo']['url'] ) ) : ?>
                    <div class="nsc-company">
                        <?php if ( ! empty( $s['company_url']['url'] ) ) : ?><a<?php echo $this->link_attributes( $s['company_url'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php endif; ?>
                            <img class="nsc-company-logo" src="<?php echo esc_url( $s['company_logo']['url'] ); ?>" alt="<?php echo esc_attr( $s['company_name'] ); ?>">
                        <?php if ( ! empty( $s['company_url']['url'] ) ) : ?></a><?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>

            <?php if ( 'yes' === $s['show_info'] ) : ?>
                <div class="nsc-modal" id="<?php echo esc_attr( $uid ); ?>" aria-hidden="true">
                    <div class="nsc-modal-backdrop" data-nsc-close></div>
                    <div class="nsc-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="<?php echo esc_attr( $uid ); ?>-title" tabindex="-1">
                        <button class="nsc-modal-close" type="button" data-nsc-close aria-label="<?php esc_attr_e( 'Close popup', 'native-speaker-card' ); ?>">&times;</button>
                        <?php if ( $s['popup_title'] ) : ?><h3 class="nsc-modal-title" id="<?php echo esc_attr( $uid ); ?>-title"><?php echo esc_html( $s['popup_title'] ); ?></h3><?php endif; ?>
                        <div class="nsc-modal-content"><?php echo wp_kses_post( $s['popup_content'] ); ?></div>
                    </div>
                </div>
            <?php endif; ?>
        </article>
        <?php
    }
}
