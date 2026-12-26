<?php
/**
 * Brazilian Portuguese texts, in the PHP translation format WordPress reads since 6.5 (no .mo needed). WordPress finds
 * this folder by itself since 6.8 (Domain Path); before that, the screen is in English.
 * tests/test_traducao.py fails when a text of the plugin is missing here, or the other way round.
 *
 * @package Brasa\LalamoveRates
 */

defined( 'ABSPATH' ) || exit;

return [
	'domain'       => 'brasa-cotacao-de-frete-para-lalamove',
	'plural-forms' => 'nplurals=2; plural=(n > 1);',
	'language'     => 'pt_BR',
	'messages'     => [
		'Same-day delivery at the WooCommerce checkout: the price is the quote of your own Lalamove account for the customer\'s address.' => 'Entrega no mesmo dia no checkout do WooCommerce: o preço sai da cotação da sua conta Lalamove para o endereço do cliente.',
		'Set up' => 'Configurar',
		'Same-day delivery with your own Lalamove account: the price is the Lalamove quote for the customer\'s address, and you call the driver in the Lalamove app.' => 'Entrega no mesmo dia pela sua conta Lalamove: o preço sai da cotação da Lalamove para o endereço do cliente, e você chama o motorista no app da Lalamove.',
		'Same-day delivery (Lalamove)' => 'Entrega hoje (Lalamove)',
		'support forum' => 'fórum de suporte',
		'Help' => 'Ajuda',
		'This plugin shows the price at checkout. To call the driver from the order and see the delivery status in WooCommerce, there is <a href="%1$s" target="_blank" rel="noopener">Brasa Lalamove</a> (paid, separate plugin). Questions: <a href="%2$s" target="_blank" rel="noopener">%3$s</a>.' => 'Este plugin mostra o preço no checkout. Para chamar o motorista pelo pedido e ver o status da entrega no WooCommerce, existe o <a href="%1$s" target="_blank" rel="noopener">Brasa Lalamove</a> (pago, plugin separado). Dúvidas: <a href="%2$s" target="_blank" rel="noopener">%3$s</a>.',
		'Enable' => 'Ativar',
		'Offer Lalamove in this zone' => 'Oferecer Lalamove nesta zona',
		'Name at checkout' => 'Nome no checkout',
		'In the Lalamove Partner Portal, Developers tab. pk_test_ tests in the sandbox, pk_prod_ is the real one (it needs credit in the wallet).' => 'No Partner Portal da Lalamove, aba Developers. pk_test_ testa no sandbox, pk_prod_ é a de verdade (pede saldo na carteira).',
		'sk_test_ or sk_prod_, from the same environment as the API key.' => 'sk_test_ ou sk_prod_, do mesmo ambiente da API key.',
		'Vehicle' => 'Veículo',
		'Lalamove service code in your city. For another one, type it and save: if it does not exist, the message lists the ones you can use.' => 'Código do serviço da Lalamove na sua cidade. Para usar outro, digite e salve: se ele não existir, o aviso lista os que você pode usar.',
		'Pickup address' => 'Endereço de coleta',
		'Street, number and district where the driver picks up the order, in the country set in WooCommerce > Settings > General.' => 'Rua, número e bairro de onde o motorista retira o pedido, no país de WooCommerce > Configurações > Geral.',
		'Pickup city' => 'Cidade de coleta',
		'Pickup postcode' => 'CEP de coleta',
		'Fill in the pickup address.' => 'Preencha o endereço de coleta.',
		'Lalamove does not deliver to this address, or did not find it (answer kept for 1 day).' => 'A Lalamove não atende este endereço, ou não o encontrou (resposta guardada por 1 dia).',
		'Lalamove: settings saved, but the option does not show at checkout yet. %s' => 'Lalamove: ajustes salvos, mas a opção ainda não aparece no checkout. %s',
		'Lalamove does not run in the country of your store (WooCommerce > Settings > General).' => 'A Lalamove não atende o país da sua loja (WooCommerce > Configurações > Geral).',
		'The store sells in %1$s, and in its country Lalamove charges in %2$s. Change one of them in WooCommerce > Settings > General.' => 'A loja vende em %1$s, e no país dela a Lalamove cobra em %2$s. Acerte a moeda ou o país em WooCommerce > Configurações > Geral.',
		'This vehicle does not exist in your market. Use one of these: %s.' => 'Este veículo não existe no seu país. Use um destes: %s.',
		'Lalamove did not find the pickup address. Check the street, the number, the city and the postcode.' => 'A Lalamove não encontrou o endereço de coleta. Confira a rua, o número, a cidade e o CEP.',
		'Lalamove does not serve the pickup address. Check it, or see in the Lalamove app whether your city is covered.' => 'A Lalamove não atende o endereço de coleta. Confira o endereço, ou veja no app da Lalamove se ela atende a sua cidade.',
		'Lalamove refused the keys. Copy the API key and the API secret again, both from the same environment.' => 'A Lalamove recusou as chaves. Copie de novo a API key e o API secret, os dois do mesmo ambiente.',
		'Saved. Type it again only to replace it.' => 'Guardado. Digite de novo só para trocar.',
		'Saved encrypted on this site.' => 'Guardado cifrado neste site.',
		'Lalamove: the API secret starts with sk_test_ or sk_prod_. Copy it again from the Partner Portal.' => 'Lalamove: o API secret começa com sk_test_ ou sk_prod_. Copie de novo do Partner Portal.',
		'Lalamove did not find one of the two addresses.' => 'A Lalamove não encontrou um dos dois endereços.',
		'Lalamove sent back an incomplete quote or one in another currency.' => 'A Lalamove devolveu uma cotação incompleta ou em outra moeda.',
		'Paste the API key (pk_...) and the API secret (sk_...) from the Lalamove Partner Portal.' => 'Cole a API key (pk_...) e o API secret (sk_...) do Partner Portal da Lalamove.',
		'Lalamove answered %1$d%2$s' => 'Lalamove respondeu %1$d%2$s',
	],
];
