<?php
/**
 * Lalamove API v3 client for quotes only, with the store's own key and secret. Contract read on 09/11/2026 at
 * developers.lalamove.com:
 * - Every call: `Authorization: hmac KEY:TIMESTAMP_MS:SIGNATURE`, SIGNATURE = lowercase hex HMAC-SHA256 of
 *   "TIMESTAMP\r\nMETHOD\r\nPATH\r\n\r\nBODY", plus `Market` (country of the store) and a `Request-ID` nonce.
 * - POST /v3/quotations {data: {serviceType, language, stops[2]}} → 201 with quotationId, expiresAt,
 *   stops[] {stopId, coordinates} and priceBreakdown {total, currency}. A quote creates nothing and costs nothing.
 * - Errors: {"errors": [{id, message, detail}]} or {"message": "ERR_..."}.
 * Real sandbox answers of 26/12/2026, 48 addresses in the ten markets: a stop with the address alone is located by the
 * Lalamove itself (same price as with the coordinate, 42 of them within 1 km), so no map service is asked.
 *
 * @package Brasa\LalamoveRates
 */

namespace Brasa\LalamoveRates;

defined( 'ABSPATH' ) || exit;

final class Lalamove {

	const PRODUCAO    = 'https://rest.lalamove.com';
	const HOMOLOGACAO = 'https://rest.sandbox.lalamove.com';

	/** The real sandbox secret is 64 chars of base64 with '+': \w alone refused every real secret. */
	const FORMATO_CHAVE   = '/^pk_(test|prod)_[A-Za-z0-9]{4,200}$/';
	const FORMATO_SEGREDO = '#^sk_(test|prod)_[A-Za-z0-9+/=_-]{4,200}$#';

	/** Countries of the API v3: language of the quote and the currency it charges in. */
	const MERCADOS = [
		'BR' => [ 'pt_BR', 'BRL' ],
		'HK' => [ 'en_HK', 'HKD' ],
		'ID' => [ 'en_ID', 'IDR' ],
		'MX' => [ 'es_MX', 'MXN' ],
		'MY' => [ 'en_MY', 'MYR' ],
		'PH' => [ 'en_PH', 'PHP' ],
		'SG' => [ 'en_SG', 'SGD' ],
		'TH' => [ 'en_TH', 'THB' ],
		'TW' => [ 'zh_TW', 'TWD' ],
		'VN' => [ 'en_VN', 'VND' ],
	];

	/** Where the Lalamove puts an address it does not know in these two, with a price; in the other eight it is a 422. */
	const MEIO_DO_PAIS = [ 'SG' => [ 1.3520830, 103.8198360 ], 'HK' => [ 22.3193039, 114.1693611 ] ];

	/** @var string */
	private $chave;

	/** @var string */
	private $segredo;

	public function __construct( string $chave, string $segredo ) {
		$this->chave   = trim( $chave );
		$this->segredo = trim( $segredo );
	}

	public function configurada(): bool {
		return 1 === preg_match( self::FORMATO_CHAVE, $this->chave ) && 1 === preg_match( self::FORMATO_SEGREDO, $this->segredo );
	}

	/** The key prefix decides the host: a test key on the production host is a 401 nobody understands. */
	private function host(): string {
		return str_starts_with( $this->chave, 'pk_test_' ) ? self::HOMOLOGACAO : self::PRODUCAO;
	}

	public static function assinatura( string $segredo, string $tempo, string $caminho, string $corpo ): string {
		return hash_hmac( 'sha256', $tempo . "\r\nPOST\r\n" . $caminho . "\r\n\r\n" . $corpo, $segredo );
	}

	/** @return array{id: string, expira: int, valor: float, paradas: array<int, string>}|\WP_Error */
	public function cotar( string $veiculo, string $coleta, string $entrega ) {
		$r = $this->chamar( '/v3/quotations', [ 'data' => [ 'serviceType' => $veiculo, 'language' => self::MERCADOS[ self::pais() ][0] ?? '', 'stops' => [ [ 'address' => $coleta ], [ 'address' => $entrega ] ] ] ] );
		if ( is_wp_error( $r ) ) {
			return $r;
		}
		$d       = (array) ( $r['data'] ?? [] );
		$paradas = [];
		foreach ( (array) ( $d['stops'] ?? [] ) as $s ) {
			$s         = (array) $s;
			$paradas[] = (string) ( $s['stopId'] ?? '' );
			if ( self::no_meio_do_pais( (array) ( $s['coordinates'] ?? [] ) ) ) {
				return new \WP_Error( 'brasa_lalamove_endereco', __( 'Lalamove did not find one of the two addresses.', 'brasa-cotacao-de-frete-para-lalamove' ), [ 'erro' => 'ERR_REVERSE_GEOCODE_FAILURE' ] );
			}
		}
		$valor = $d['priceBreakdown']['total'] ?? null;
		if ( '' === (string) ( $d['quotationId'] ?? '' ) || 2 !== count( array_filter( $paradas ) ) || ! is_numeric( $valor ) || self::moeda() !== ( $d['priceBreakdown']['currency'] ?? '' ) ) {
			return new \WP_Error( 'brasa_lalamove_cotar', __( 'Lalamove sent back an incomplete quote or one in another currency.', 'brasa-cotacao-de-frete-para-lalamove' ) );
		}
		$expira = strtotime( (string) ( $d['expiresAt'] ?? '' ) );
		return [ 'id' => (string) $d['quotationId'], 'expira' => false === $expira ? time() + 300 : $expira, 'valor' => (float) $valor, 'paradas' => $paradas ];
	}

	/** @param array<mixed> $ponto */
	private static function no_meio_do_pais( array $ponto ): bool {
		$meio = self::MEIO_DO_PAIS[ self::pais() ] ?? null;
		return null !== $meio && abs( (float) ( $ponto['lat'] ?? 0 ) - $meio[0] ) < 0.00001 && abs( (float) ( $ponto['lng'] ?? 0 ) - $meio[1] ) < 0.00001;
	}

	/**
	 * The one call of this plugin: a delivery quote.
	 *
	 * @param array<string, mixed> $corpo
	 * @return array<string, mixed>|\WP_Error
	 */
	private function chamar( string $caminho, array $corpo ) {
		if ( ! $this->configurada() ) {
			return new \WP_Error( 'brasa_lalamove_config', __( 'Paste the API key (pk_...) and the API secret (sk_...) from the Lalamove Partner Portal.', 'brasa-cotacao-de-frete-para-lalamove' ) );
		}
		$json  = (string) wp_json_encode( $corpo );
		$tempo = (string) (int) round( microtime( true ) * 1000 );
		$r     = wp_remote_post(
			$this->host() . $caminho,
			[
				'headers' => [
					'Authorization' => 'hmac ' . $this->chave . ':' . $tempo . ':' . self::assinatura( $this->segredo, $tempo, $caminho, $json ),
					'Market'        => self::pais(),
					'Request-ID'    => wp_generate_uuid4(),
					'Content-Type'  => 'application/json',
					'Accept'        => 'application/json',
				],
				'body'    => $json,
				'timeout' => 20,
			]
		);
		if ( is_wp_error( $r ) ) {
			return $r;
		}
		$codigo = (int) wp_remote_retrieve_response_code( $r );
		$dados  = json_decode( (string) wp_remote_retrieve_body( $r ), true );
		$dados  = is_array( $dados ) ? $dados : [];
		if ( $codigo >= 200 && $codigo < 300 ) {
			return $dados;
		}
		$msg = is_string( $dados['message'] ?? null ) ? $dados['message'] : '';
		foreach ( (array) ( $dados['errors'] ?? [] ) as $e ) {
			$msg .= is_array( $e ) ? ' ' . implode( ' ', array_filter( [ $e['id'] ?? '', $e['detail'] ?? '', $e['message'] ?? '' ], 'is_string' ) ) : '';
		}
		$msg = trim( $msg );
		/* translators: 1: HTTP status, 2: what the Lalamove said */
		return new \WP_Error( 'brasa_lalamove_http', sprintf( __( 'Lalamove answered %1$d%2$s', 'brasa-cotacao-de-frete-para-lalamove' ), $codigo, '' !== $msg ? ': ' . $msg : '' ), [ 'status' => $codigo, 'erro' => $msg ] );
	}

	/** Country of the pickup: the store's own. A driver never crosses a border, so it is the delivery country too. */
	public static function pais(): string {
		return WC()->countries->get_base_country();
	}

	/** Currency the Lalamove charges in in the store's country; '' where it does not run. */
	public static function moeda(): string {
		return self::MERCADOS[ self::pais() ][1] ?? '';
	}

	/** One line, as people write it in the store's country, for the Lalamove to locate and the driver to read. */
	public static function endereco( string $rua, string $cidade, string $uf, string $cep ): string {
		$cidade = trim( $cidade );
		if ( 'BR' === self::pais() ) {
			$cep   = (string) preg_replace( '/^(\d{5})(\d{3})$/', '$1-$2', (string) preg_replace( '/\D/', '', $cep ) );
			$resto = [ implode( ' - ', array_filter( [ $cidade, trim( $uf ) ] ) ), $cep ];
		} else {
			// WooCommerce codes such as KUL and TH-10 mean nothing outside it: the name goes instead.
			$estado = html_entity_decode( (string) ( ( (array) WC()->countries->get_states( self::pais() ) )[ $uf ] ?? $uf ), ENT_QUOTES, 'UTF-8' );
			$resto  = [ $cidade, trim( $estado . ' ' . trim( $cep ) ) ];
		}
		return implode( ', ', array_filter( [ trim( $rua ), ...$resto ] ) );
	}
}
