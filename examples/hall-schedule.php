<?php
/**
 * Plugin Name: Hall Schedule Example
 * Description: Display one weekly event with the [tt_hall] shortcode.
 * Version: 1.0.0
 */
defined( 'ABSPATH' ) || exit;

function tt_hall_schedule( $attributes ) {
    $event = shortcode_atts(
        array(
            'title' => 'Community bingo',
            'day'   => 'Thursday',
            'doors' => '17:30',
            'sales' => '18:00',
            'start' => '19:30',
        ),
        $attributes,
        'tt_hall'
    );

    $labels = array( 'doors' => 'Doors open', 'sales' => 'Sales begin', 'start' => 'First game' );
    $items = '';
    $previous = '';
    foreach ( $labels as $key => $label ) {
        $time = $event[ $key ];
        if ( ! preg_match( '/^(?:[01][0-9]|2[0-3]):[0-5][0-9]$/D', $time ) || $time < $previous ) {
            return '<p>Schedule unavailable. Please confirm times with the venue.</p>';
        }
        $previous = $time;
        $display = DateTimeImmutable::createFromFormat( '!H:i', $time )->format( 'g:i A' );
        $items .= sprintf(
            '<dt>%s</dt><dd><time datetime="%s">%s</time></dd>',
            esc_html( $label ), esc_attr( $time ), esc_html( $display )
        );
    }
    return sprintf(
        '<section><h2>%s</h2><p>Every %s</p><dl>%s</dl></section>',
        esc_html( $event['title'] ), esc_html( $event['day'] ), $items
    );
}
add_shortcode( 'tt_hall', 'tt_hall_schedule' );
