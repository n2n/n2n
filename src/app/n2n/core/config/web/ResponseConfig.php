<?php

namespace n2n\core\config\web;

/**
 * Response settings of the <code>[web]</code> group (keys starting with <code>response.</code>).
 */
class ResponseConfig {
	const CACHING_ENABLED_DEFAULT = true;
	const BROWSER_CACHING_ENABLED_DEFAULT = true;
	const SEND_ETAG_ALLOWED_DEFAULT = true;
	const SEND_LAST_MODIFIED_ALLOWED_DEFAULT = true;
	const SERVER_PUSH_ALLOWED_DEFAULT = true;

	/**
	 * @param bool $cachingEnabled
	 * @param bool $browserCachingEnabled
	 * @param bool $sendEtagAllowed
	 * @param bool $sendLastModifiedAllowed
	 * @param bool $serverPushAllowed
	 * @param string[] $defaultHeaders
	 */
	public function __construct(private bool $cachingEnabled = self::CACHING_ENABLED_DEFAULT,
			private bool $browserCachingEnabled = self::BROWSER_CACHING_ENABLED_DEFAULT,
			private bool $sendEtagAllowed = self::SEND_ETAG_ALLOWED_DEFAULT,
			private bool $sendLastModifiedAllowed = self::SEND_LAST_MODIFIED_ALLOWED_DEFAULT,
			private bool $serverPushAllowed = self::SERVER_PUSH_ALLOWED_DEFAULT,
			private array $defaultHeaders = []) {
	}

	public function isCachingEnabled(): bool {
		return $this->cachingEnabled;
	}

	public function isBrowserCachingEnabled(): bool {
		return $this->browserCachingEnabled;
	}

	public function isSendEtagAllowed(): bool {
		return $this->sendEtagAllowed;
	}

	public function isSendLastModifiedAllowed(): bool {
		return $this->sendLastModifiedAllowed;
	}

	public function isServerPushAllowed(): bool {
		return $this->serverPushAllowed;
	}

	/**
	 * @return string[]
	 */
	public function getDefaultHeaders(): array {
		return $this->defaultHeaders;
	}
}
