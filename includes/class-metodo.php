<?php
/**
 * "Lalamove" shipping method in a WooCommerce zone: quotes the same-day delivery from the store's pickup address to the
 * customer's address with the store's own Lalamove keys, in the country and currency of the store. Out of the service
 * area, unknown address or API down = no rate, the checkout carries on with the other methods. Same method ID, settings
 * and encryption key as the paid Brasa Lalamove, so switching to it keeps every zone as configured.
 *
 * @package Brasa\LalamoveRates
 */

namespace Brasa\LalamoveRates;

defined( 'ABSPATH' ) || exit;

final class Metodo extends \WC_Shipping_Method {

	const ID = 'brasa_lalamove';

	/** The UTM tells which free screen sent the visit to the paid plugin. */
	const UTM = '?utm_source=wordpress.org&utm_medium=referral&utm_campaign=gratis-para-pro&utm_content=ajustes';

	public function __construct( $instance_id = 0 ) {
		$this->id                 = self::ID;
		$this->instance_id        = absint( $instance_id );
		$this->method_title       = 'Lalamove';
		$this->method_description = __( 'Same-day delivery with your own Lalamove account: the price is the Lalamove quote for the customer\'s address, and you call the driver in the Lalamove app.', 'brasa-cotacao-de-frete-para-lalamove' );
		$nome                     = __( 'Same-day delivery (Lalamove)', 'brasa-cotacao-de-frete-para-lalamove' );
		$brasil                   = 'BR' === Lalamove::pais();
		// Brazil has its own price page, in reais, and support in Portuguese.
		[ $pagina, $ajuda, $onde ] = $brasil
			? [ 'https://www.designmaster.com.br/plugins/lalamove-woocommerce/', 'https://wa.me/5527999662607', 'WhatsApp (27) 99966-2607' ]
			: [ 'https://www.designmastersolutions.com/woocommerce-lalamove/', 'https://wordpress.org/support/plugin/brasa-cotacao-de-frete-para-lalamove/', __( 'support forum', 'brasa-cotacao-de-frete-para-lalamove' ) ];
		$this->supports             = [ 'shipping-zones', 'instance-settings', 'instance-settings-modal' ];
		$this->instance_form_fields = [
			/* translators: 1: address of the page of the paid plugin, 2: address of the support, 3: name of the support */
			'brasa_ajuda' => [ 'title' => __( 'Help', 'brasa-cotacao-de-frete-para-lalamove' ), 'type' => 'title', 'description' => sprintf( __( 'This plugin shows the price at checkout. To call the driver from the order and see the delivery status in WooCommerce, there is <a href="%1$s" target="_blank" rel="noopener">Brasa Lalamove</a> (paid, separate plugin). Questions: <a href="%2$s" target="_blank" rel="noopener">%3$s</a>.', 'brasa-cotacao-de-frete-para-lalamove' ), esc_url( $pagina . self::UTM ), esc_url( $ajuda ), esc_html( $onde ) ) ],
			'enabled'     => [ 'title' => __( 'Enable', 'brasa-cotacao-de-frete-para-lalamove' ), 'type' => 'checkbox', 'label' => __( 'Offer Lalamove in this zone', 'brasa-cotacao-de-frete-para-lalamove' ), 'default' => 'yes' ],
			'title'       => [ 'title' => __( 'Name at checkout', 'brasa-cotacao-de-frete-para-lalamove' ), 'type' => 'text', 'default' => $nome ],
			'chave'       => [ 'title' => 'API key', 'type' => 'text', 'default' => '', 'description' => __( 'In the Lalamove Partner Portal, Developers tab. pk_test_ tests in the sandbox, pk_prod_ is the real one (it needs credit in the wallet).', 'brasa-cotacao-de-frete-para-lalamove' ), 'desc_tip' => true ],
			'segredo'     => [ 'title' => 'API secret', 'type' => 'brasa_segredo', 'description' => __( 'sk_test_ or sk_prod_, from the same environment as the API key.', 'brasa-cotacao-de-frete-para-lalamove' ) ],
			// The cheapest one, for each side: LALAGO exists only in Brazil and MOTORCYCLE in the other nine markets.
			'veiculo'     => [ 'title' => __( 'Vehicle', 'brasa-cotacao-de-frete-para-lalamove' ), 'type' => 'text', 'default' => $brasil ? 'LALAGO' : 'MOTORCYCLE', 'description' => __( 'Lalamove service code in your city. For another one, type it and save: if it does not exist, the message lists the ones you can use.', 'brasa-cotacao-de-frete-para-lalamove' ), 'desc_tip' => true ],
			'endereco'    => [ 'title' => __( 'Pickup address', 'brasa-cotacao-de-frete-para-lalamove' ), 'type' => 'text', 'default' => '', 'description' => __( 'Street, number and district where the driver picks up the order, in the country set in WooCommerce > Settings > General.', 'brasa-cotacao-de-frete-para-lalamove' ), 'desc_tip' => true ],
			'cidade'      => [ 'title' => __( 'Pickup city', 'brasa-cotacao-de-frete-para-lalamove' ), 'type' => 'text', 'default' => '' ],
			'cep'         => [ 'title' => __( 'Pickup postcode', 'brasa-cotacao-de-frete-para-lalamove' ), 'type' => 'text', 'default' => '' ],
		];
		$this->init_instance_settings();
		$this->title   = (string) $this->get_option( 'title', $nome );
		$this->enabled = (string) $this->get_option( 'enabled', 'yes' );
		add_action(
			'woocommerce_update_options_shipping_' . $this->id . '_' . $this->instance_id,
			function (): void {
				$this->process_admin_options();
			}
		);
	}

	/** @param array<string, mixed> $metodos */
	public static function registrar( array $metodos ): array {
		$metodos[ self::ID ] = self::class;
		return $metodos;
	}

	public function api(): Lalamove {
		return new Lalamove( (string) $this->get_option( 'chave' ), self::decifrar( (string) $this->get_option( 'segredo' ) ) );
	}

	/** Pickup address in one line; '' while the street is missing. */
	private function coleta(): string {
		$rua = trim( (string) $this->get_option( 'endereco' ) );
		return '' === $rua ? '' : Lalamove::endereco( $rua, (string) $this->get_option( 'cidade' ), '', (string) $this->get_option( 'cep' ) );
	}

	private function veiculo(): string {
		return strtoupper( trim( (string) $this->get_option( 'veiculo' ) ) );
	}

	/**
	 * Quote for one destination, kept 4 minutes so cart refreshes do not ask again. Even past its expiresAt (30 s in Mexico,
	 * 10 min in Brazil, sandbox of 26/12/2026): here it is only a price, no driver is called with it.
	 *
	 * @return array{id: string, expira: int, valor: float, paradas: array<int, string>}|\WP_Error
	 */
	private function cotacao( string $endereco ) {
		$coleta = $this->coleta();
		if ( '' === $coleta ) {
			return new \WP_Error( 'brasa_lalamove_coleta', __( 'Fill in the pickup address.', 'brasa-cotacao-de-frete-para-lalamove' ) );
		}
		$rota  = md5( $this->instance_id . Lalamove::pais() . $this->veiculo() . '|' . $coleta . '|' . $endereco );
		$cache = 'brasa_lalamove_cot_' . $rota;
		$salva = get_transient( $cache );
		if ( is_array( $salva ) && isset( $salva['id'], $salva['expira'], $salva['valor'], $salva['paradas'] ) ) {
			return [ 'id' => (string) $salva['id'], 'expira' => (int) $salva['expira'], 'valor' => (float) $salva['valor'], 'paradas' => array_map( 'strval', array_values( (array) $salva['paradas'] ) ) ];
		}
		$fora = 'brasa_lalamove_fora_' . $rota;
		if ( get_transient( $fora ) ) {
			return new \WP_Error( 'brasa_lalamove_fora', __( 'Lalamove does not deliver to this address, or did not find it (answer kept for 1 day).', 'brasa-cotacao-de-frete-para-lalamove' ) );
		}
		$r = $this->api()->cotar( $this->veiculo(), $coleta, $endereco );
		if ( ! is_wp_error( $r ) ) {
			set_transient( $cache, $r, 4 * MINUTE_IN_SECONDS );
		} elseif ( 1 === preg_match( '/ERR_OUT_OF_SERVICE_AREA|ERR_REVERSE_GEOCODE_FAILURE/', (string) ( $r->get_error_data()['erro'] ?? '' ) ) ) {
			// 422 took 1,7 s in the real sandbox (WO152) and every checkout refresh outside the area paid it again.
			set_transient( $fora, 1, DAY_IN_SECONDS );
		}
		return $r;
	}

	/** @param array<string, mixed> $package */
	public function calculate_shipping( $package = [] ): void {
		$d    = (array) ( $package['destination'] ?? [] );
		$pais = Lalamove::pais();
		$cep  = (string) ( $d['postcode'] ?? '' );
		$rua  = trim( (string) ( $d['address'] ?? '' ) );
		// In Brazil the CEP is a street; anywhere else the cart page has no street yet, and a city centre is no address.
		$tem = 'BR' === $pais ? 8 === strlen( (string) preg_replace( '/\D/', '', $cep ) ) : '' !== $rua;
		// The fare comes in the market's currency: a cart in another one would show it as that currency (WO483).
		if ( 'yes' !== $this->enabled || $pais !== ( $d['country'] ?? $pais ) || ! $tem || Lalamove::moeda() !== get_woocommerce_currency() || ! $this->api()->configurada() ) {
			return;
		}
		$r = $this->cotacao( Lalamove::endereco( $rua, (string) ( $d['city'] ?? '' ), (string) ( $d['state'] ?? '' ), $cep ) );
		if ( is_wp_error( $r ) ) {
			wc_get_logger()->warning( $r->get_error_message(), [ 'source' => 'brasa-cotacao-de-frete-para-lalamove' ] );
			return;
		}
		$this->add_rate(
			[
				'id'        => $this->get_rate_id(),
				'label'     => $this->title,
				'cost'      => $r['valor'],
				'package'   => $package,
				// Hidden (underscore) on the order, as in the paid plugin: switching to it lets the driver call reuse the quote.
				'meta_data' => [ '_lalamove_cotacao' => $r['id'], '_lalamove_expira' => $r['expira'], '_lalamove_paradas' => implode( ',', $r['paradas'] ) ],
			]
		);
	}

	/** The settings window shows only the errors left here, so what is wrong with the account shows now and not at checkout. */
	public function process_admin_options(): bool {
		$salvou = (bool) parent::process_admin_options();
		if ( [] === $this->get_errors() && 'yes' === $this->get_option( 'enabled' ) && '' !== $this->get_option( 'chave' ) . $this->get_option( 'segredo' ) ) {
			$erro = $this->conferir();
			if ( '' !== $erro ) {
				/* translators: %s: what is wrong */
				$this->add_error( esc_html( sprintf( __( 'Lalamove: settings saved, but the option does not show at checkout yet. %s', 'brasa-cotacao-de-frete-para-lalamove' ), $erro ) ) );
			}
		}
		return $salvou;
	}

	/** Asks the Lalamove for one quote from the pickup address to itself; '' when it answers with a price. */
	private function conferir(): string {
		if ( '' === Lalamove::moeda() ) {
			return __( 'Lalamove does not run in the country of your store (WooCommerce > Settings > General).', 'brasa-cotacao-de-frete-para-lalamove' );
		}
		if ( Lalamove::moeda() !== get_woocommerce_currency() ) {
			/* translators: 1: currency of the store, 2: currency the Lalamove charges in */
			return sprintf( __( 'The store sells in %1$s, and in its country Lalamove charges in %2$s. Change one of them in WooCommerce > Settings > General.', 'brasa-cotacao-de-frete-para-lalamove' ), get_woocommerce_currency(), Lalamove::moeda() );
		}
		$coleta = $this->coleta();
		if ( '' === $coleta ) {
			return __( 'Fill in the pickup address.', 'brasa-cotacao-de-frete-para-lalamove' );
		}
		$r = $this->api()->cotar( $this->veiculo(), $coleta, $coleta ); // Never a kept answer: the keys may have just changed.
		if ( ! is_wp_error( $r ) ) {
			return '';
		}
		$erro = (string) ( $r->get_error_data()['erro'] ?? '' );
		if ( str_contains( $erro, '/data/serviceType' ) ) { // The Lalamove lists the codes of the market in its answer.
			preg_match_all( '/"([A-Z0-9_]+)"/', $erro, $codigos );
			/* translators: %s: list of vehicle codes */
			return sprintf( __( 'This vehicle does not exist in your market. Use one of these: %s.', 'brasa-cotacao-de-frete-para-lalamove' ), implode( ', ', $codigos[1] ) );
		}
		if ( str_contains( $erro, 'ERR_REVERSE_GEOCODE_FAILURE' ) ) {
			return __( 'Lalamove did not find the pickup address. Check the street, the number, the city and the postcode.', 'brasa-cotacao-de-frete-para-lalamove' );
		}
		if ( str_contains( $erro, 'ERR_OUT_OF_SERVICE_AREA' ) ) {
			return __( 'Lalamove does not serve the pickup address. Check it, or see in the Lalamove app whether your city is covered.', 'brasa-cotacao-de-frete-para-lalamove' );
		}
		return 401 === ( $r->get_error_data()['status'] ?? 0 ) ? __( 'Lalamove refused the keys. Copy the API key and the API secret again, both from the same environment.', 'brasa-cotacao-de-frete-para-lalamove' ) : $r->get_error_message();
	}

	/** Secrets: write-only, never back on the screen. */
	public function generate_brasa_segredo_html( string $key, array $data ): string {
		$guardado = '' !== (string) $this->get_option( $key );
		return sprintf(
			'<tr valign="top"><th scope="row" class="titledesc"><label for="%1$s">%2$s</label></th><td class="forminp"><fieldset><input id="%1$s" name="%1$s" class="input-text regular-input" type="password" value="" placeholder="%3$s" autocomplete="new-password"><p class="description">%4$s</p></fieldset></td></tr>',
			esc_attr( $this->get_field_key( $key ) ),
			esc_html( (string) $data['title'] ),
			esc_attr( $guardado ? __( 'Saved. Type it again only to replace it.', 'brasa-cotacao-de-frete-para-lalamove' ) : '' ),
			$guardado ? esc_html__( 'Saved encrypted on this site.', 'brasa-cotacao-de-frete-para-lalamove' ) : esc_html( (string) ( $data['description'] ?? '' ) )
		);
	}

	/**
	 * @param mixed $value
	 * @throws \Exception With a value that is no secret: WooCommerce shows the message and keeps the saved one.
	 */
	public function validate_brasa_segredo_field( string $key, $value ): string {
		$texto = trim( (string) wp_unslash( $value ) );
		if ( '' === $texto ) {
			return (string) $this->get_option( $key );
		}
		if ( 1 !== preg_match( Lalamove::FORMATO_SEGREDO, $texto ) ) {
			throw new \Exception( esc_html__( 'Lalamove: the API secret starts with sk_test_ or sk_prod_. Copy it again from the Partner Portal.', 'brasa-cotacao-de-frete-para-lalamove' ) );
		}
		return self::cifrar( $texto );
	}

	/** Same derivation as the paid plugin: its zones read the secret saved here. */
	private static function chave_cifra(): string {
		return hash( 'sha256', wp_salt( 'auth' ) . 'brasa-lalamove', true );
	}

	public static function cifrar( string $claro ): string {
		$iv  = random_bytes( 12 );
		$tag = '';
		$c   = openssl_encrypt( $claro, 'aes-256-gcm', self::chave_cifra(), OPENSSL_RAW_DATA, $iv, $tag );
		return 'v1:' . base64_encode( $iv . $tag . (string) $c ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_encode -- binary ciphertext in an option.
	}

	public static function decifrar( string $blob ): string {
		$b = str_starts_with( $blob, 'v1:' ) ? (string) base64_decode( substr( $blob, 3 ), true ) : ''; // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_decode -- see cifrar().
		if ( strlen( $b ) < 29 ) {
			return '';
		}
		$claro = openssl_decrypt( substr( $b, 28 ), 'aes-256-gcm', self::chave_cifra(), OPENSSL_RAW_DATA, substr( $b, 0, 12 ), substr( $b, 12, 16 ) );
		return false === $claro ? '' : $claro;
	}
}
