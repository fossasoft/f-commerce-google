<?php
namespace Fcommerce\Admin\Controller\Extension\GoogleTag\Analytics;

use Fcommerce\System\Library\SettingForm;

/**
 * Class GoogleTag
 *
 * Settings, for each store
 */
class GoogleTag extends \Fcommerce\System\Engine\Controller {
	private const ROUTE = 'extension/google_tag/analytics/google_tag';
	private const CODE = 'analytics_google_tag';

	/**
	 * @return array<string, array<string, array<string, mixed>>>
	 */
	private function tabs(): array {
		return [
			'general' => [
				'analytics_google_tag_status'         => ['type' => 'switch'],
				'analytics_google_tag_measurement'    => ['type' => 'text'],
				'analytics_google_tag_ads'            => ['type' => 'text'],
				'analytics_google_tag_purchase_label' => ['type' => 'text'],
				'analytics_google_tag_enhanced'       => ['type' => 'switch'],
				'analytics_google_tag_gtm'            => ['type' => 'text'],
				'analytics_google_tag_item_id'        => ['type' => 'select', 'options' => ['product_id' => $this->language->get('text_product_id'), 'model' => $this->language->get('text_model')]]
			]
		];
	}

	/**
	 * Index
	 *
	 * @return void
	 */
	public function index(): void {
		$this->load->language(self::ROUTE);

		$this->document->setTitle($this->language->get('heading_title'));

		$store_id = (int)($this->request->get['store_id'] ?? 0);
		$token = 'user_token=' . $this->session->data['user_token'];

		$data['breadcrumbs'] = [
			['text' => $this->language->get('text_home'), 'href' => $this->url->link('common/dashboard', $token)],
			['text' => $this->language->get('text_extension'), 'href' => $this->url->link('plugin/extension', $token . '&type=analytics')],
			['text' => $this->language->get('heading_title'), 'href' => $this->url->link(self::ROUTE, $token . '&store_id=' . $store_id)]
		];

		$this->load->model('setting/store');
		$this->load->model('setting/setting');

		$data['stores'] = array_merge([['store_id' => 0, 'name' => $this->config->get('config_name')]], $this->model_setting_store->getStores());
		$data['store_id'] = $store_id;
		$data['store_url'] = $this->url->link(self::ROUTE, $token . '&store_id=', true);

		$data['setting_tabs'] = SettingForm::build($this->language, $this->tabs(), $this->model_setting_setting->getSetting(self::CODE, $store_id), self::CODE . '_');

		$data['save'] = $this->url->link(self::ROUTE . '.save', $token . '&store_id=' . $store_id);
		$data['back'] = $this->url->link('plugin/extension', $token . '&type=analytics');

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view(self::ROUTE, $data));
	}

	/**
	 * Save
	 *
	 * @return void
	 */
	public function save(): void {
		$this->load->language(self::ROUTE);
		$this->load->model('setting/setting');

		$store_id = (int)($this->request->get['store_id'] ?? 0);

		$json = [];

		if (!$this->user->hasPermission('modify', self::ROUTE)) {
			$json['error']['warning'] = $this->language->get('error_permission');
		}

		$values = SettingForm::values($this->tabs(), $this->request->post, $this->model_setting_setting->getSetting(self::CODE, $store_id));

		foreach (['measurement' => '/^G-[A-Z0-9]{4,20}$/', 'ads' => '/^AW-\d{6,15}$/', 'purchase_label' => '/^[\w-]{5,60}$/', 'gtm' => '/^GTM-[A-Z0-9]{4,12}$/'] as $key => $pattern) {
			if (!isset($json['error']['warning']) && $values['analytics_google_tag_' . $key] !== '' && !preg_match($pattern, $values['analytics_google_tag_' . $key])) {
				$json['error']['analytics_google_tag_' . $key] = $this->language->get('error_' . $key);
			}
		}

		if (!$json && $values['analytics_google_tag_status'] && $values['analytics_google_tag_measurement'] === '' && $values['analytics_google_tag_ads'] === '' && $values['analytics_google_tag_gtm'] === '') {
			$json['error']['analytics_google_tag_measurement'] = $this->language->get('error_empty');
		}

		if (!$json) {
			$this->model_setting_setting->editSetting(self::CODE, $values, $store_id);

			$json['success'] = $this->language->get('text_success');
		} elseif (!isset($json['error']['warning'])) {
			$json['error']['warning'] = $this->language->get('error_warning');
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}
}
