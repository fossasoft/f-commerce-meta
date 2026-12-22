<?php
namespace Fcommerce\System\Library\Extension\MetaPixel;
/**
 * Class MetaPixelClient
 *
 * Sends events to the Conversions API of Meta. It knows nothing about the shop.
 */
class MetaPixelClient {
	private const URL = 'https://graph.facebook.com/v26.0/';

	public const NAMES = [
		'page_view'        => 'PageView',
		'view_item'        => 'ViewContent',
		'search'           => 'Search',
		'add_to_cart'      => 'AddToCart',
		'add_to_wishlist'  => 'AddToWishlist',
		'begin_checkout'   => 'InitiateCheckout',
		'add_payment_info' => 'AddPaymentInfo',
		'purchase'         => 'Purchase',
		'sign_up'          => 'CompleteRegistration',
		'contact'          => 'Contact'
	];

	/**
	 * @param string $pixel
	 * @param string $token
	 * @param string $test
	 */
	public function __construct(private string $pixel, #[\SensitiveParameter] private string $token, private string $test = '') {
	}

	/**
	 * @param array<string, mixed> $event   from the Tracking library
	 * @param array<string, mixed> $user    ip, user_agent, cookies, and what is known of the customer
	 * @param string               $url     the page
	 * @param string               $item_id product_id or model
	 *
	 * @return string an error, or an empty string
	 */
	public function send(array $event, array $user, string $url, string $item_id): string {
		$body = ['data' => [$this->build($event, $user, $url, $item_id)]];

		if ($this->test !== '') {
			$body['test_event_code'] = $this->test;
		}

		// The token goes in a header, so it does not end up in logs of addresses
		[$status, $answer, $error] = self::post((defined('META_PIXEL_URL') ? (string)constant('META_PIXEL_URL') : self::URL) . rawurlencode($this->pixel) . '/events', ['Authorization: Bearer ' . $this->token], $body);

		if ($error !== '') {
			return $error;
		}

		return $status == 200 && !empty($answer['events_received']) ? '' : 'HTTP ' . $status . ' ' . ($answer['error']['error_user_msg'] ?? $answer['error']['message'] ?? '');
	}

	/**
	 * @param array<string, mixed> $event
	 * @param array<string, mixed> $user
	 * @param string               $url
	 * @param string               $item_id
	 *
	 * @return array<string, mixed>
	 */
	private function build(array $event, array $user, string $url, string $item_id): array {
		$country = strtoupper((string)($user['country'] ?? ''));

		// Small letters, without spaces and punctuation
		$plain = static fn (string $key): string => (string)preg_replace('/[^\p{L}\p{N}]+/u', '', mb_strtolower((string)($user[$key] ?? ''), 'UTF-8'));

		$data = [
			'em'                => self::hash(strtolower(trim((string)($user['email'] ?? '')))),
			'ph'                => self::hash(self::phone((string)($user['telephone'] ?? ''), $country)),
			'fn'                => self::hash($plain('firstname')),
			'ln'                => self::hash($plain('lastname')),
			'ct'                => self::hash($plain('city')),
			'st'                => self::hash($plain('zone')),
			'zp'                => self::hash($plain('postcode')),
			'country'           => self::hash(strtolower($country)),
			'external_id'       => !empty($user['customer_id']) ? self::hash((string)$user['customer_id']) : '',
			'client_ip_address' => (string)($user['ip'] ?? ''),
			'client_user_agent' => (string)($user['user_agent'] ?? ''),
			'fbp'               => (string)($user['cookies']['_fbp'] ?? ''),
			'fbc'               => (string)($user['cookies']['_fbc'] ?? '')
		];

		$custom = [];

		if (!empty($event['items'])) {
			$contents = array_map(static fn (array $item): array => ['id' => (string)($item[$item_id] ?: $item['product_id']), 'quantity' => $item['quantity'], 'item_price' => $item['price']], $event['items']);

			$custom = [
				'content_type' => 'product',
				'value'        => $event['value'],
				'currency'     => $event['currency'],
				'contents'     => $contents,
				'content_ids'  => array_column($contents, 'id'),
				'num_items'    => array_sum(array_column($contents, 'quantity'))
			];
		}

		if (!empty($event['term'])) {
			$custom['search_string'] = $event['term'];
		}

		if (!empty($event['order_id'])) {
			$custom['order_id'] = (string)$event['order_id'];
		}

		$result = [
			'event_name'       => self::NAMES[$event['event']],
			'event_time'       => time(),
			'event_id'         => $event['id'],
			'event_source_url' => $url,
			'action_source'    => 'website',
			'user_data'        => array_filter($data, static fn (string $value): bool => $value !== '')
		];

		return $custom ? $result + ['custom_data' => $custom] : $result;
	}

	/**
	 * @param string $value
	 *
	 * @return string
	 */
	private static function hash(string $value): string {
		return $value === '' ? '' : hash('sha256', $value);
	}

	/**
	 * A telephone with its country code, digits only. Greek and Cypriot ones often come without it.
	 *
	 * @param string $phone
	 * @param string $country
	 *
	 * @return string
	 */
	private static function phone(string $phone, string $country): string {
		$plus = str_starts_with(trim($phone), '+');
		$digits = (string)preg_replace('/\D/', '', $phone);

		if (str_starts_with($digits, '00')) {
			return substr($digits, 2);
		}

		if (!$plus && strlen($digits) == 10 && preg_match('/^(69|2)/', $digits) && in_array($country, ['', 'GR'])) {
			return '30' . $digits;
		}

		if (!$plus && strlen($digits) == 8 && $country == 'CY') {
			return '357' . $digits;
		}

		return $digits;
	}

	/**
	 * @param string               $url
	 * @param array<int, string>   $headers
	 * @param array<string, mixed> $body
	 *
	 * @return array{0: int, 1: array<string, mixed>, 2: string} status, answer, connection error
	 */
	private static function post(string $url, array $headers, array $body): array {
		$curl = curl_init($url);

		curl_setopt_array($curl, [
			CURLOPT_POST           => true,
			CURLOPT_POSTFIELDS     => json_encode($body, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE),
			CURLOPT_HTTPHEADER     => array_merge(['Content-Type: application/json'], $headers),
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_CONNECTTIMEOUT => 5,
			CURLOPT_TIMEOUT        => 15
		]);

		$answer = curl_exec($curl);

		return [(int)curl_getinfo($curl, CURLINFO_RESPONSE_CODE), (array)json_decode((string)$answer, true), $answer === false ? curl_error($curl) : ''];
	}
}
