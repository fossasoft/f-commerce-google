<?php
namespace Fcommerce\Catalog\Controller\Extension\GoogleTag\Analytics;

use Fcommerce\System\Library\Storefront;

/**
 * Class GoogleTag
 *
 * The code in the head of each page. The shop keeps it back until the visitor accepts cookies.
 *
 * Since f-commerce 3.2 a visitor can say yes to statistics and no to advertising, or the other way round. Then Google Ads,
 * or Google Analytics, stays out of the page.
 */
class GoogleTag extends \Fcommerce\System\Engine\Controller {
	/**
	 * Index
	 *
	 * @return string
	 */
	public function index(): string {
		$setting = fn (string $key): string => (string)$this->config->get('analytics_google_tag_' . $key);

		$data['ids'] = array_values(array_filter([$setting('measurement'), $setting('ads')]));
		$data['gtm'] = $setting('gtm');

		if (!$data['ids'] && !$data['gtm']) {
			return '';
		}

		// null when the visitor has not answered yet: then the page says it, with fc:consent
		$statistics = Storefront::consent($this->config, $this->request, 'statistics');
		$marketing = Storefront::consent($this->config, $this->request, 'marketing');

		$data['config'] = [
			'consent'  => $statistics === null ? null : ['statistics' => $statistics, 'marketing' => $marketing],
			'ids'      => $data['ids'],
			'gtm'      => $data['gtm'],
			'purchase' => $setting('ads') && $setting('purchase_label') ? $setting('ads') . '/' . $setting('purchase_label') : '',
			'item'     => $setting('item_id') ?: 'product_id',
			'user'     => (object)($setting('enhanced') && $setting('ads') && $marketing !== false ? $this->buyer() : [])
		];

		return $this->load->view('extension/google_tag/analytics/google_tag', $data);
	}

	/**
	 * Email and telephone on the page after an order. The tag of Google hashes them in the browser.
	 *
	 * @return array<string, string>
	 */
	private function buyer(): array {
		foreach ($this->document->getEvents() as $event) {
			if ($event['event'] == 'purchase') {
				$this->load->model('checkout/order');

				$order_info = $this->model_checkout_order->getOrder((int)$event['order_id']);

				$phone = (string)preg_replace('/[^\d+]/', '', $order_info['telephone'] ?? '');

				if (preg_match('/^(69|2)\d+$/', $phone) && strlen($phone) == 10 && in_array('GR', [$order_info['payment_iso_code_2'] ?? '', $order_info['shipping_iso_code_2'] ?? ''])) {
					$phone = '+30' . $phone;
				}

				// Google wants the telephone with its country code, or not at all
				return array_filter([
					'email'        => strtolower(html_entity_decode($order_info['email'] ?? '', ENT_QUOTES, 'UTF-8')),
					'phone_number' => preg_match('/^\+\d{10,15}$/', $phone) ? $phone : ''
				]);
			}
		}

		return [];
	}
}
