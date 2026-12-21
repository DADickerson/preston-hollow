<?php
/**
 * Featured investment cards (each links to its investment page).
 */

defined( 'ABSPATH' ) || exit;

echo phcc_investment_cards( phcc_investments( (array) get_sub_field( 'investments' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput
