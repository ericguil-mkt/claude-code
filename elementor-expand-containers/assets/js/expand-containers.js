/**
 * Elementor Expand Containers — JavaScript
 *
 * Maneja el comportamiento del accordion:
 * - Clic en la cabecera expande / contrae el contenido.
 * - Modo exclusivo (por defecto): solo un item abierto a la vez.
 * - Modo múltiple: varios items pueden estar abiertos simultáneamente.
 * - Soporte de teclado: Enter / Espacio activan el header.
 * - Compatible con Elementor frontend y el editor (preview).
 */

( function( $ ) {
    'use strict';

    // ──────────────────────────────────────────────
    // Handler del widget
    // ──────────────────────────────────────────────
    var EecAccordionHandler = elementorModules.frontend.handlers.Base.extend( {

        getDefaultSettings: function() {
            return {
                selectors: {
                    accordion : '.eec-accordion',
                    item      : '.eec-item',
                    header    : '.eec-header',
                    body      : '.eec-body',
                },
            };
        },

        getDefaultElements: function() {
            var selectors = this.getSettings( 'selectors' );
            return {
                $accordion: this.$element.find( selectors.accordion ),
            };
        },

        bindEvents: function() {
            var self      = this;
            var selectors = this.getSettings( 'selectors' );

            // Clic en la cabecera
            this.elements.$accordion.on(
                'click',
                selectors.header,
                function() {
                    self._toggleItem( $( this ).closest( selectors.item ) );
                }
            );

            // Soporte teclado: Enter y Espacio
            this.elements.$accordion.on(
                'keydown',
                selectors.header,
                function( e ) {
                    if ( e.key === 'Enter' || e.key === ' ' ) {
                        e.preventDefault();
                        self._toggleItem( $( this ).closest( selectors.item ) );
                    }
                }
            );
        },

        /**
         * Expande o contrae un item dado.
         *
         * @param {jQuery} $item - El elemento .eec-item que se quiere togglear.
         */
        _toggleItem: function( $item ) {
            var self          = this;
            var selectors     = this.getSettings( 'selectors' );
            var $accordion    = this.elements.$accordion;
            var allowMultiple = $accordion.data( 'allow-multiple' ) === 'true' || $accordion.data( 'allow-multiple' ) === true;
            var speed         = parseInt( $accordion.data( 'speed' ), 10 ) || 350;
            var isActive      = $item.hasClass( 'eec-active' );

            // En modo exclusivo, cerrar todos los demás antes de abrir el nuevo
            if ( ! allowMultiple && ! isActive ) {
                $accordion.find( selectors.item + '.eec-active' ).each( function() {
                    if ( ! $( this ).is( $item ) ) {
                        self._closeItem( $( this ), speed );
                    }
                } );
            }

            if ( isActive ) {
                self._closeItem( $item, speed );
            } else {
                self._openItem( $item, speed );
            }
        },

        /**
         * Abre un item con animación slideDown.
         */
        _openItem: function( $item, speed ) {
            var $header = $item.find( '.eec-header' );
            var $body   = $item.find( '.eec-body' );

            $item.addClass( 'eec-active' );
            $header.attr( 'aria-expanded', 'true' );

            $body.addClass( 'eec-animating' );
            $body.slideDown( speed, function() {
                $( this ).removeClass( 'eec-animating' );
            } );
        },

        /**
         * Cierra un item con animación slideUp.
         */
        _closeItem: function( $item, speed ) {
            var $header = $item.find( '.eec-header' );
            var $body   = $item.find( '.eec-body' );

            $item.removeClass( 'eec-active' );
            $header.attr( 'aria-expanded', 'false' );

            $body.addClass( 'eec-animating' );
            $body.slideUp( speed, function() {
                $( this ).removeClass( 'eec-animating' );
            } );
        },

    } );

    // ──────────────────────────────────────────────
    // Registro del handler en Elementor frontend
    // ──────────────────────────────────────────────
    $( window ).on( 'elementor/frontend/init', function() {
        elementorFrontend.hooks.addAction(
            'frontend/element_ready/eec_expand_containers.default',
            function( $scope ) {
                elementorFrontend.elementsHandler.addHandler( EecAccordionHandler, { $element: $scope } );
            }
        );
    } );

} )( jQuery );
