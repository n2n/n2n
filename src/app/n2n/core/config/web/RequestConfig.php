<?php

namespace n2n\core\config\web;

use n2n\util\type\ArgUtils;

/**
 * Request settings of the <code>[web]</code> group (keys starting with <code>request.</code>).
 */
class RequestConfig {
	const CSRF_TOKEN_ENABLED_DEFAULT = true;
	const CSRF_TOKEN_HEADER_NAME_DEFAULT = 'X-CSRF-TOKEN';
	const ALLOWED_HOST_NAMES_DEFAULT = null;

	/**
	 * @param bool $csrfTokenEnabled
	 * @param string $csrfTokenHeaderName
	 * @param string[]|null $allowedHostNames host names (without port, case-insensitive) which requests may
	 * 		address. Null means no restriction.
	 */
	public function __construct(private bool $csrfTokenEnabled = self::CSRF_TOKEN_ENABLED_DEFAULT,
			private string $csrfTokenHeaderName = self::CSRF_TOKEN_HEADER_NAME_DEFAULT,
			private ?array $allowedHostNames = self::ALLOWED_HOST_NAMES_DEFAULT) {
		ArgUtils::valArray($this->allowedHostNames, 'string', true);
	}

	public function isCsrfTokenEnabled(): bool {
		return $this->csrfTokenEnabled;
	}

	public function getCsrfTokenHeaderName(): string {
		return $this->csrfTokenHeaderName;
	}

	/**
	 * @return string[]|null host names (without port, case-insensitive) which requests may address. Null means no
	 * 		restriction.
	 */
	public function getAllowedHostNames(): ?array {
		return $this->allowedHostNames;
	}

	/**
	 * @param string $hostName without port
	 * @return bool true if requests may address the passed host name (case-insensitive) or if there is no
	 * 		restriction ({@see self::getAllowedHostNames()}).
	 */
	public function isHostNameAllowed(string $hostName): bool {
		if ($this->allowedHostNames === null) {
			return true;
		}

		$hostName = mb_strtolower($hostName);
		foreach ($this->allowedHostNames as $allowedHostName) {
			if (mb_strtolower($allowedHostName) === $hostName) {
				return true;
			}
		}
		return false;
	}
}
