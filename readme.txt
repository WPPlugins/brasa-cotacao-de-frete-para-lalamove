=== Brasa Delivery Rates for Lalamove ===
Contributors: designmaster
Tags: lalamove, same day delivery, local delivery, shipping rates, courier
Requires at least: 6.8
Tested up to: 7.2
Requires PHP: 8.1
Stable tag: 0.2.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Same-day delivery at the WooCommerce checkout: the price comes from your own Lalamove account, quoted for the customer's address.

== Description ==

You deliver with Lalamove and want the customer to see the real price at checkout, instead of a flat rate that loses money on far addresses and scares off near ones. This plugin adds a **Lalamove** shipping method to your WooCommerce shipping zones.

* **Real quote for each address:** the price is the Lalamove quote (API v3) from your pickup address to the customer's address, with the vehicle you choose.
* **Your own account:** it uses the API key and the API secret of your Lalamove Partner Portal. Test keys (pk_test_) quote in the Lalamove sandbox, production keys (pk_prod_) in the real service. The secret is stored encrypted and never shown again on the screen.
* **Ten markets:** Hong Kong, Singapore, Malaysia, Philippines, Thailand, Vietnam, Taiwan, Indonesia, Mexico and Brazil. The country and the currency are the ones in WooCommerce > Settings > General, and the currency has to be the local one.
* **Says what is wrong:** when you save the settings, the plugin asks Lalamove for a test quote and tells you if the problem is the keys, the vehicle, the pickup address or the currency.
* **Never blocks the sale:** where Lalamove does not deliver, or when it does not answer, the option does not appear and the checkout carries on with your other methods.
* **Fast checkout:** a quote is reused for 4 minutes, so cart refreshes do not ask Lalamove again.
* **More than one store:** each shipping zone has its own pickup address and vehicle.
* Works with the checkout block, with the classic checkout and with High-Performance Order Storage (HPOS).

This plugin only quotes. After the sale, you call the driver in the Lalamove app, as usual.

= Calling the driver from the order =

[Brasa Lalamove](https://www.designmastersolutions.com/woocommerce-lalamove/?utm_source=wordpress.org&utm_medium=referral&utm_campaign=gratis-para-pro&utm_content=lalamove-readme-en) is our paid plugin, sold separately. It calls the driver from the WooCommerce order, sends the customer the tracking link and brings the delivery status back. It reads the same settings, so your zones stay as they are.

= Em português =

A entrega rápida pela Lalamove, de motoboy ou carro, no checkout do WooCommerce, com o frete calculado para o endereço do cliente. No WordPress em português, a tela de ajustes também fica em português.

1. No Partner Portal da Lalamove, abra **Developers** e copie a API key (`pk_test_`) e o API secret (`sk_test_`) de teste. A cotação não chama motorista.
2. Ative o plugin e clique em **Configurar** na lista de plugins. Abra a zona de entrega local e adicione **Lalamove**.
3. Cole as duas chaves e preencha o veículo (LALAGO é a moto), a rua com número e bairro, a cidade e o CEP de coleta. Ao salvar, o plugin pede uma cotação à Lalamove e avisa o que estiver errado.
4. Ponha um produto físico no carrinho, com um endereço perto da loja, e procure **Entrega hoje (Lalamove)**. Antes de vender, troque as chaves de teste pelas de produção.

**A opção de entrega no mesmo dia não apareceu?** Confira se o endereço pertence à zona, se o CEP tem 8 dígitos e se a loja vende em reais. O motivo fica em **WooCommerce > Status > Logs**, em brasa-cotacao-de-frete-para-lalamove.

Para chamar o motorista pelo pedido e acompanhar a entrega no WooCommerce, veja o [Brasa Lalamove pago](https://www.designmaster.com.br/plugins/lalamove-woocommerce/?utm_source=brasa-plugin&utm_medium=referral&utm_campaign=gratis-para-pro&utm_content=lalamove-readme-pt).

== Installation ==

1. Install and activate WooCommerce, then this plugin.
2. In the Lalamove Partner Portal, open Developers and copy the API key and the API secret. Start with the test ones: quotes work and no real driver is called.
3. Go to **WooCommerce > Settings > Shipping** (the **Set up** link next to the plugin opens it), open a shipping zone and add the **Lalamove** method.
4. Paste the two keys, fill in the vehicle, the pickup address, the city and the postcode, and save. If something is wrong, the window says what.
5. Add a product to the cart with an address in your city and check the "Same-day delivery (Lalamove)" price. Then switch to the production keys.

== Frequently Asked Questions ==

= Does it call the driver? =

No. It only asks Lalamove for quotes, which are free and create nothing. You call the driver in the Lalamove app, or use the paid Brasa Lalamove to do it from the order.

= Do I need a Lalamove account? =

Yes, your own, with access to the API in the Partner Portal. Lalamove decides which areas it serves, and charges each delivery to that account.

= Which vehicle code should I use? =

MOTORCYCLE exists in every market except Brazil, where the motorcycle is LALAGO. For a car or a van, type the code and save: if it does not exist in your market, the message lists the ones that do.

= Why does the option not appear at checkout? =

It is hidden when Lalamove does not serve the address or does not find it, when the keys are missing or refused, when the currency of the store is not the one of its country, when the customer has not typed the street yet (in Brazil, the postcode), or when Lalamove does not answer. An address refused by Lalamove is asked again after one day. The reason is in WooCommerce > Status > Logs, under brasa-cotacao-de-frete-para-lalamove.

= How does Lalamove find the address? =

It reads the address as the customer typed it. When it knows the city and not the street, it measures the price from the middle of the city, so check the address before you call the driver.

= Can I add a margin or offer free delivery? =

Not in this plugin: the customer sees the Lalamove price as it is.

= Is this an official Lalamove plugin? =

No. It is made by Design Master and uses the public Lalamove API with your account.

== External services ==

This plugin relies on one external service, the Lalamove API v3, run by Lalamove. Your server calls it when you save the settings of the method and when WooCommerce calculates shipping for a cart or checkout in the zone. Without it the method shows no rate.

* https://rest.lalamove.com (or https://rest.sandbox.lalamove.com with test keys) gives the quote. The request is signed with your API key and API secret and carries the country of the store, the vehicle, your pickup address and the customer's delivery address (street, city, state and postcode). No name, e-mail, phone, order number or cart content is sent.

Lalamove terms and conditions: https://www.lalamove.com/en-hk/terms-and-conditions. Privacy policy: https://www.lalamove.com/en-hk/privacy-policy. In Brazil: https://www.lalamove.com/pt-br/termos-e-condicoes and https://www.lalamove.com/pt-br/politica-de-privacidade

The plugin does not track users and sends nothing to Design Master or any other service.

== Privacy ==

The plugin stores the quote for up to 4 minutes and the refused addresses for one day, both as temporary WordPress transients under a hash. The settings live in each shipping zone. Uninstalling removes the temporary data; the zone settings go away with the shipping method.

== Screenshots ==

1. The customer sees the Lalamove price for the address at checkout, here in a Singapore store.
2. The settings live in the shipping zone: your two keys, the vehicle and the pickup address.
3. When something is wrong, the zone says what it is, here with the vehicles you can use.

== Changelog ==

= 0.2.0 =
* First version for WordPress.org: Lalamove quote as a WooCommerce shipping method, with your own keys, in the ten Lalamove markets.
