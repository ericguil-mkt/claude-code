<?php

namespace EEC\Widget;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Repeater;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Expand_Containers extends Widget_Base {

    public function get_name() {
        return 'eec_expand_containers';
    }

    public function get_title() {
        return __( 'Expand Containers', 'elementor-expand-containers' );
    }

    public function get_icon() {
        return 'eicon-accordion';
    }

    public function get_categories() {
        return [ 'general' ];
    }

    public function get_keywords() {
        return [ 'accordion', 'expand', 'collapse', 'toggle', 'contenedor' ];
    }

    public function get_script_depends() {
        return [ 'eec-expand-containers' ];
    }

    protected function register_controls() {

        // ───────────────────────────────────────────────────────
        // SECCIÓN: Items del accordion
        // ───────────────────────────────────────────────────────
        $this->start_controls_section(
            'section_items',
            [
                'label' => __( 'Contenedores', 'elementor-expand-containers' ),
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );

        $repeater = new Repeater();

        $repeater->add_control(
            'title',
            [
                'label'       => __( 'Título', 'elementor-expand-containers' ),
                'type'        => Controls_Manager::TEXT,
                'default'     => __( 'Título del contenedor', 'elementor-expand-containers' ),
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'subtitle',
            [
                'label'       => __( 'Subtítulo (opcional)', 'elementor-expand-containers' ),
                'type'        => Controls_Manager::TEXT,
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'icon',
            [
                'label'   => __( 'Icono del header', 'elementor-expand-containers' ),
                'type'    => Controls_Manager::ICONS,
                'default' => [
                    'value'   => 'fas fa-star',
                    'library' => 'fa-solid',
                ],
            ]
        );

        $repeater->add_control(
            'content',
            [
                'label'      => __( 'Contenido', 'elementor-expand-containers' ),
                'type'       => Controls_Manager::WYSIWYG,
                'default'    => __( 'Escribe aquí el contenido que se mostrará al expandir este contenedor.', 'elementor-expand-containers' ),
                'show_label' => false,
            ]
        );

        $repeater->add_control(
            'active_by_default',
            [
                'label'        => __( 'Expandido por defecto', 'elementor-expand-containers' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => __( 'Sí', 'elementor-expand-containers' ),
                'label_off'    => __( 'No', 'elementor-expand-containers' ),
                'return_value' => 'yes',
                'default'      => 'no',
            ]
        );

        $this->add_control(
            'items',
            [
                'label'       => __( 'Contenedores', 'elementor-expand-containers' ),
                'type'        => Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => [
                    [
                        'title'   => __( 'Primer contenedor', 'elementor-expand-containers' ),
                        'content' => __( 'Contenido del primer contenedor.', 'elementor-expand-containers' ),
                        'active_by_default' => 'yes',
                    ],
                    [
                        'title'   => __( 'Segundo contenedor', 'elementor-expand-containers' ),
                        'content' => __( 'Contenido del segundo contenedor.', 'elementor-expand-containers' ),
                    ],
                    [
                        'title'   => __( 'Tercer contenedor', 'elementor-expand-containers' ),
                        'content' => __( 'Contenido del tercer contenedor.', 'elementor-expand-containers' ),
                    ],
                ],
                'title_field' => '{{{ title }}}',
            ]
        );

        $this->end_controls_section();

        // ───────────────────────────────────────────────────────
        // SECCIÓN: Configuración del comportamiento
        // ───────────────────────────────────────────────────────
        $this->start_controls_section(
            'section_settings',
            [
                'label' => __( 'Configuración', 'elementor-expand-containers' ),
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'allow_multiple_open',
            [
                'label'        => __( 'Permitir varios abiertos', 'elementor-expand-containers' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => __( 'Sí', 'elementor-expand-containers' ),
                'label_off'    => __( 'No', 'elementor-expand-containers' ),
                'return_value' => 'yes',
                'default'      => 'no',
                'description'  => __( 'Si está desactivado, solo un contenedor puede estar abierto a la vez.', 'elementor-expand-containers' ),
            ]
        );

        $this->add_control(
            'icon_indicator',
            [
                'label'   => __( 'Icono indicador', 'elementor-expand-containers' ),
                'type'    => Controls_Manager::SELECT,
                'default' => 'chevron',
                'options' => [
                    'chevron' => __( 'Chevron (↓)', 'elementor-expand-containers' ),
                    'plus'    => __( 'Plus/Minus (+ / −)', 'elementor-expand-containers' ),
                    'arrow'   => __( 'Flecha (→)', 'elementor-expand-containers' ),
                    'none'    => __( 'Ninguno', 'elementor-expand-containers' ),
                ],
            ]
        );

        $this->add_control(
            'animation_speed',
            [
                'label'   => __( 'Velocidad de animación (ms)', 'elementor-expand-containers' ),
                'type'    => Controls_Manager::NUMBER,
                'default' => 350,
                'min'     => 100,
                'max'     => 1000,
                'step'    => 50,
            ]
        );

        $this->end_controls_section();

        // ───────────────────────────────────────────────────────
        // ESTILOS: Contenedor general
        // ───────────────────────────────────────────────────────
        $this->start_controls_section(
            'style_container',
            [
                'label' => __( 'Contenedor', 'elementor-expand-containers' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'gap',
            [
                'label'     => __( 'Espacio entre items', 'elementor-expand-containers' ),
                'type'      => Controls_Manager::SLIDER,
                'range'     => [ 'px' => [ 'min' => 0, 'max' => 50 ] ],
                'default'   => [ 'size' => 8 ],
                'selectors' => [
                    '{{WRAPPER}} .eec-item + .eec-item' => 'margin-top: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // ───────────────────────────────────────────────────────
        // ESTILOS: Header (cabecera clickeable)
        // ───────────────────────────────────────────────────────
        $this->start_controls_section(
            'style_header',
            [
                'label' => __( 'Cabecera', 'elementor-expand-containers' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'header_padding',
            [
                'label'      => __( 'Padding', 'elementor-expand-containers' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'default'    => [
                    'top'    => '16',
                    'right'  => '20',
                    'bottom' => '16',
                    'left'   => '20',
                    'unit'   => 'px',
                ],
                'selectors'  => [
                    '{{WRAPPER}} .eec-header' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->start_controls_tabs( 'tabs_header_style' );

        $this->start_controls_tab(
            'tab_header_normal',
            [ 'label' => __( 'Normal', 'elementor-expand-containers' ) ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name'     => 'header_background',
                'label'    => __( 'Fondo', 'elementor-expand-containers' ),
                'types'    => [ 'classic', 'gradient' ],
                'selector' => '{{WRAPPER}} .eec-header',
                'fields_options' => [
                    'background' => [ 'default' => 'classic' ],
                    'color'      => [ 'default' => '#f0f0f0' ],
                ],
            ]
        );

        $this->add_control(
            'header_title_color',
            [
                'label'     => __( 'Color del título', 'elementor-expand-containers' ),
                'type'      => Controls_Manager::COLOR,
                'default'   => '#333333',
                'selectors' => [
                    '{{WRAPPER}} .eec-header .eec-title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'tab_header_active',
            [ 'label' => __( 'Activo', 'elementor-expand-containers' ) ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name'     => 'header_background_active',
                'label'    => __( 'Fondo activo', 'elementor-expand-containers' ),
                'types'    => [ 'classic', 'gradient' ],
                'selector' => '{{WRAPPER}} .eec-item.eec-active .eec-header',
                'fields_options' => [
                    'background' => [ 'default' => 'classic' ],
                    'color'      => [ 'default' => '#6040CC' ],
                ],
            ]
        );

        $this->add_control(
            'header_title_color_active',
            [
                'label'     => __( 'Color del título activo', 'elementor-expand-containers' ),
                'type'      => Controls_Manager::COLOR,
                'default'   => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .eec-item.eec-active .eec-header .eec-title' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .eec-item.eec-active .eec-header .eec-indicator' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'      => 'header_border',
                'selector'  => '{{WRAPPER}} .eec-header',
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'header_border_radius',
            [
                'label'      => __( 'Border Radius', 'elementor-expand-containers' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'selectors'  => [
                    '{{WRAPPER}} .eec-header' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'title_typography',
                'label'    => __( 'Tipografía del título', 'elementor-expand-containers' ),
                'selector' => '{{WRAPPER}} .eec-title',
            ]
        );

        $this->end_controls_section();

        // ───────────────────────────────────────────────────────
        // ESTILOS: Cuerpo del contenido
        // ───────────────────────────────────────────────────────
        $this->start_controls_section(
            'style_body',
            [
                'label' => __( 'Cuerpo del contenido', 'elementor-expand-containers' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'body_padding',
            [
                'label'      => __( 'Padding', 'elementor-expand-containers' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'default'    => [
                    'top'    => '20',
                    'right'  => '20',
                    'bottom' => '20',
                    'left'   => '20',
                    'unit'   => 'px',
                ],
                'selectors'  => [
                    '{{WRAPPER}} .eec-body' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name'     => 'body_background',
                'label'    => __( 'Fondo del cuerpo', 'elementor-expand-containers' ),
                'types'    => [ 'classic', 'gradient' ],
                'selector' => '{{WRAPPER}} .eec-body',
                'fields_options' => [
                    'background' => [ 'default' => 'classic' ],
                    'color'      => [ 'default' => '#ffffff' ],
                ],
            ]
        );

        $this->add_control(
            'body_text_color',
            [
                'label'     => __( 'Color del texto', 'elementor-expand-containers' ),
                'type'      => Controls_Manager::COLOR,
                'default'   => '#555555',
                'selectors' => [
                    '{{WRAPPER}} .eec-body' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'body_typography',
                'label'    => __( 'Tipografía del cuerpo', 'elementor-expand-containers' ),
                'selector' => '{{WRAPPER}} .eec-body',
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'      => 'body_border',
                'selector'  => '{{WRAPPER}} .eec-body',
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'body_border_radius',
            [
                'label'      => __( 'Border Radius', 'elementor-expand-containers' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'selectors'  => [
                    '{{WRAPPER}} .eec-body' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'body_box_shadow',
                'selector' => '{{WRAPPER}} .eec-body',
            ]
        );

        $this->end_controls_section();

        // ───────────────────────────────────────────────────────
        // ESTILOS: Icono indicador
        // ───────────────────────────────────────────────────────
        $this->start_controls_section(
            'style_indicator',
            [
                'label'     => __( 'Icono Indicador', 'elementor-expand-containers' ),
                'tab'       => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'icon_indicator!' => 'none',
                ],
            ]
        );

        $this->add_control(
            'indicator_color',
            [
                'label'     => __( 'Color', 'elementor-expand-containers' ),
                'type'      => Controls_Manager::COLOR,
                'default'   => '#333333',
                'selectors' => [
                    '{{WRAPPER}} .eec-indicator' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'indicator_size',
            [
                'label'     => __( 'Tamaño', 'elementor-expand-containers' ),
                'type'      => Controls_Manager::SLIDER,
                'range'     => [ 'px' => [ 'min' => 10, 'max' => 40 ] ],
                'default'   => [ 'size' => 16 ],
                'selectors' => [
                    '{{WRAPPER}} .eec-indicator' => 'font-size: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $items    = $settings['items'] ?? [];

        if ( empty( $items ) ) {
            return;
        }

        $allow_multiple  = ( $settings['allow_multiple_open'] === 'yes' ) ? 'true' : 'false';
        $animation_speed = intval( $settings['animation_speed'] ?? 350 );
        $icon_indicator  = $settings['icon_indicator'] ?? 'chevron';

        $this->add_render_attribute( 'wrapper', [
            'class'               => 'eec-accordion',
            'data-allow-multiple' => $allow_multiple,
            'data-speed'          => $animation_speed,
        ] );
        ?>
        <div <?php $this->print_render_attribute_string( 'wrapper' ); ?>>
            <?php foreach ( $items as $index => $item ) :
                $is_active = ( $item['active_by_default'] === 'yes' );
                $item_key  = $this->get_repeater_setting_key( 'item', 'items', $index );
                $this->add_render_attribute( $item_key, 'class', 'eec-item' . ( $is_active ? ' eec-active' : '' ) );
            ?>
                <div <?php $this->print_render_attribute_string( $item_key ); ?>>

                    <!-- CABECERA -->
                    <div class="eec-header" role="button" tabindex="0"
                         aria-expanded="<?php echo $is_active ? 'true' : 'false'; ?>">

                        <?php if ( ! empty( $item['icon']['value'] ) ) : ?>
                            <span class="eec-item-icon">
                                <?php \Elementor\Icons_Manager::render_icon( $item['icon'], [ 'aria-hidden' => 'true' ] ); ?>
                            </span>
                        <?php endif; ?>

                        <span class="eec-titles">
                            <span class="eec-title"><?php echo esc_html( $item['title'] ); ?></span>
                            <?php if ( ! empty( $item['subtitle'] ) ) : ?>
                                <span class="eec-subtitle"><?php echo esc_html( $item['subtitle'] ); ?></span>
                            <?php endif; ?>
                        </span>

                        <?php if ( $icon_indicator !== 'none' ) : ?>
                            <span class="eec-indicator eec-indicator--<?php echo esc_attr( $icon_indicator ); ?>" aria-hidden="true">
                                <?php echo $this->get_indicator_icon( $icon_indicator ); ?>
                            </span>
                        <?php endif; ?>

                    </div><!-- /.eec-header -->

                    <!-- CUERPO -->
                    <div class="eec-body" <?php echo $is_active ? '' : 'style="display:none;"'; ?>>
                        <?php echo wp_kses_post( $item['content'] ); ?>
                    </div><!-- /.eec-body -->

                </div><!-- /.eec-item -->
            <?php endforeach; ?>
        </div><!-- /.eec-accordion -->
        <?php
    }

    /**
     * Devuelve el HTML del icono indicador según el tipo elegido.
     */
    private function get_indicator_icon( string $type ): string {
        $icons = [
            'chevron' => '<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" class="eec-svg-icon"><path d="M3 6L8 11L13 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>',
            'plus'    => '<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" class="eec-svg-icon eec-icon-plus"><path d="M8 3V13M3 8H13" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>',
            'arrow'   => '<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" class="eec-svg-icon"><path d="M6 3L11 8L6 13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>',
        ];

        return $icons[ $type ] ?? '';
    }

    protected function content_template() {
        // Vista previa en el editor de Elementor (JS template)
        ?>
        <#
        var items = settings.items || [];
        var iconIndicator = settings.icon_indicator;
        var allowMultiple = settings.allow_multiple_open;
        #>
        <div class="eec-accordion" data-allow-multiple="{{ allowMultiple }}" data-speed="{{ settings.animation_speed }}">
            <# _.each( items, function( item, index ) {
                var isActive = ( item.active_by_default === 'yes' );
            #>
            <div class="eec-item {{ isActive ? 'eec-active' : '' }}">
                <div class="eec-header" role="button" tabindex="0" aria-expanded="{{ isActive ? 'true' : 'false' }}">
                    <# if ( item.icon && item.icon.value ) { #>
                        <span class="eec-item-icon">
                            <i class="{{ item.icon.value }}" aria-hidden="true"></i>
                        </span>
                    <# } #>
                    <span class="eec-titles">
                        <span class="eec-title">{{{ item.title }}}</span>
                        <# if ( item.subtitle ) { #>
                            <span class="eec-subtitle">{{{ item.subtitle }}}</span>
                        <# } #>
                    </span>
                    <# if ( iconIndicator !== 'none' ) { #>
                        <span class="eec-indicator eec-indicator--{{ iconIndicator }}" aria-hidden="true"></span>
                    <# } #>
                </div>
                <div class="eec-body" style="{{ isActive ? '' : 'display:none;' }}">
                    {{{ item.content }}}
                </div>
            </div>
            <# }); #>
        </div>
        <?php
    }
}
