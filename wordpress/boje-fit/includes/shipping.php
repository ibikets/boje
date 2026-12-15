<?php
/**
 * "Carriers by weight" shipping method: one rate per carrier, priced as first kg plus each extra kg.
 */

defined( 'ABSPATH' ) || exit;

class Boje_Carrier_Shipping extends WC_Shipping_Method {

	public function __construct( $instance_id = 0 ) {
		$this->id                 = 'boje_carriers';
		$this->instance_id        = absint( $instance_id );
		$this->method_title       = 'Carriers by weight (Boje)';
		$this->method_description = 'Offers one rate per carrier, worked out from the parcel weight: the first kg price plus the price for each extra kg (rounded up), plus packaging weight.';
		$this->supports           = array( 'shipping-zones', 'instance-settings', 'instance-settings-modal' );
		$this->instance_form_fields = array(
			'title' => array(
				'title'   => 'Title',
				'type'    => 'text',
				'default' => 'Delivery',
			),
			'rates' => array(
				'title'       => 'Carrier rates',
				'type'        => 'textarea',
				'css'         => 'min-height:120px;font-family:monospace',
				'description' => 'One carrier per line: name | first kg price | each extra kg price | delivery working days. Example: DHL | 22000 | 6500 | 3 to 5',
				'default'     => "DHL | 22000 | 6500 | 3 to 5\nFedEx | 24000 | 7000 | 3 to 5\nUPS | 23500 | 6800 | 3 to 6",
			),
		);
		$this->init_settings();
		$this->title = $this->get_option( 'title', 'Delivery' );
	}

	public static function parse_rates( $text ) {
		$out = array();
		foreach ( preg_split( '/\r\n|\r|\n/', (string) $text ) as $line ) {
			$p = array_map( 'trim', explode( '|', $line ) );
			if ( count( $p ) < 3 || '' === $p[0] ) {
				continue;
			}
			$out[] = array(
				'name'  => sanitize_text_field( $p[0] ),
				'first' => (float) preg_replace( '/[^0-9.]/', '', $p[1] ),
				'extra' => (float) preg_replace( '/[^0-9.]/', '', $p[2] ),
				'days'  => isset( $p[3] ) ? sanitize_text_field( $p[3] ) : '',
			);
		}
		return $out;
	}

	public static function package_weight( $package ) {
		$w = 0;
		foreach ( $package['contents'] as $item ) {
			if ( isset( $item['boje']['weight'] ) ) {
				$w += (float) $item['boje']['weight'] * $item['quantity'];
			} elseif ( $item['data']->has_weight() ) {
				$w += (float) wc_get_weight( $item['data']->get_weight(), 'kg' ) * $item['quantity'];
			}
		}
		if ( $w > 0 ) {
			$w += (float) boje_fit_opt( 'packaging_kg' );
		}
		return $w;
	}

	public function calculate_shipping( $package = array() ) {
		$w = self::package_weight( $package );
		foreach ( self::parse_rates( $this->get_option( 'rates' ) ) as $i => $r ) {
			$cost = $r['first'] + max( 0, ceil( $w ) - 1 ) * $r['extra'];
			$this->add_rate(
				array(
					'id'        => $this->get_rate_id( sanitize_title( $r['name'] ) ),
					'label'     => $r['name'] . ( $r['days'] ? ' (' . $r['days'] . ' working days)' : '' ),
					'cost'      => $cost,
					'package'   => $package,
					'meta_data' => array( 'Carrier' => $r['name'], 'Parcel weight' => wc_format_weight( round( $w, 2 ) ) ),
				)
			);
		}
	}
}

/**
 * "Rate tables" shipping method: one delivery price from the shipping agent's tables
 * (Nigeria by state, abroad by country and weight). Tables live in WooCommerce > Shipping rates.
 */
class Boje_Rate_Table_Shipping extends WC_Shipping_Method {

	public function __construct( $instance_id = 0 ) {
		$this->id                 = 'boje_rates';
		$this->instance_id        = absint( $instance_id );
		$this->method_title       = 'Rate tables (Boje)';
		$this->method_description = 'One delivery price from the tables in WooCommerce > Shipping rates: by state in Nigeria, by country and parcel weight abroad.';
		$this->supports           = array( 'shipping-zones', 'instance-settings', 'instance-settings-modal' );
		$this->instance_form_fields = array(
			'title' => array( 'title' => 'Title', 'type' => 'text', 'default' => 'Delivery' ),
		);
		$this->init_settings();
		$this->title = $this->get_option( 'title', 'Delivery' );
	}

	public function calculate_shipping( $package = array() ) {
		$dest = $package['destination'] ?? array();
		$w    = Boje_Carrier_Shipping::package_weight( $package );
		$country = $dest['country'] ?? '';
		if ( 'NG' !== $country ) {
			foreach ( boje_rates_quotes( $country, $w ) as $q ) {
				$meta = array( 'Parcel weight' => wc_format_weight( round( $w, 2 ) ), 'Rate' => $q['note'] );
				if ( $q['fee'] > 0 ) {
					$meta['Customs fee included'] = html_entity_decode( wp_strip_all_tags( wc_price( $q['fee'] ) ) );
				}
				$this->add_rate(
					array(
						'id'        => $this->get_rate_id( sanitize_title( $q['carrier'] ) ),
						'label'     => $q['label'] . ( $q['days'] ? ' (' . $q['days'] . ' working days)' : '' ),
						'cost'      => $q['cost'],
						'package'   => $package,
						'meta_data' => $meta,
					)
				);
			}
			return;
		}
		$q = boje_rates_quote( $country, $dest['state'] ?? '', $w );
		if ( ! $q ) {
			return;
		}
		$this->add_rate(
			array(
				'id'        => $this->get_rate_id(),
				'label'     => $q['label'] . ( $q['days'] ? ' (' . $q['days'] . ' working days)' : '' ),
				'cost'      => $q['cost'],
				'package'   => $package,
				'meta_data' => array( 'Parcel weight' => wc_format_weight( round( $w, 2 ) ), 'Rate' => $q['note'] ),
			)
		);
	}
}
