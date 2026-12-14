<?php

namespace n2n\core\config\web;

use n2n\util\net\Cidr;
use n2n\util\type\ArgUtils;

/**
 * Reverse proxy settings of the <code>[web]</code> group (keys starting with <code>proxy.</code>).
 */
class ProxyConfig {
	const ENABLED_DEFAULT = false;
	const HOST_HEADER_NAME_DEFAULT = 'X-FORWARDED-HOST';
	const PROTOCOL_HEADER_NAME_DEFAULT = 'X-FORWARDED-PROTO';
	const TRUSTED_ADDRS_DEFAULT = null;

	/**
	 * @param bool $enabled if true, host and protocol of the request are taken from the proxy headers
	 * 		({@see self::$hostHeaderName}, {@see self::$protocolHeaderName}) if the request comes from a trusted
	 * 		address.
	 * @param string $hostHeaderName name of the http header (e.g. X-FORWARDED-HOST, case-insensitive) which
	 * 		contains the host.
	 * @param string $protocolHeaderName name of the http header (e.g. X-FORWARDED-PROTO, case-insensitive) which
	 * 		contains the protocol.
	 * @param Cidr[]|null $trustedAddrs addresses of the proxies whose headers are trusted. Null means no
	 * 		restriction: if the proxy is enabled, the headers of every request are trusted.
	 */
	public function __construct(private bool $enabled = self::ENABLED_DEFAULT,
			private string $hostHeaderName = self::HOST_HEADER_NAME_DEFAULT,
			private string $protocolHeaderName = self::PROTOCOL_HEADER_NAME_DEFAULT,
			private ?array $trustedAddrs = self::TRUSTED_ADDRS_DEFAULT) {
		ArgUtils::valArray($this->trustedAddrs, Cidr::class, true);
	}

	public function isEnabled(): bool {
		return $this->enabled;
	}

	public function getHostHeaderName(): string {
		return $this->hostHeaderName;
	}

	public function getProtocolHeaderName(): string {
		return $this->protocolHeaderName;
	}

	/**
	 * @return Cidr[]|null null means no restriction
	 */
	public function getTrustedAddrs(): ?array {
		return $this->trustedAddrs;
	}
}
