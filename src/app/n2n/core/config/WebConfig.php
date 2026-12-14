<?php
/*
 * Copyright (c) 2012-2016, Hofmänner New Media.
 * DO NOT ALTER OR REMOVE COPYRIGHT NOTICES OR THIS FILE HEADER.
 *
 * This file is part of the N2N FRAMEWORK.
 *
 * The N2N FRAMEWORK is free software: you can redistribute it and/or modify it under the terms of
 * the GNU Lesser General Public License as published by the Free Software Foundation, either
 * version 2.1 of the License, or (at your option) any later version.
 *
 * N2N is distributed in the hope that it will be useful, but WITHOUT ANY WARRANTY; without even
 * the implied warranty of MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
 * GNU Lesser General Public License for more details: http://www.gnu.org/licenses/
 *
 * The following people participated in this project:
 *
 * Andreas von Burg.....: Architect, Lead Developer
 * Bert Hofmänner.......: Idea, Frontend UI, Community Leader, Marketing
 * Thomas Günther.......: Developer, Hangar
 */
namespace n2n\core\config;

use n2n\util\type\ArgUtils;
use n2n\l10n\N2nLocale;
use n2n\core\config\web\SessionSaveMode;
use n2n\core\config\web\RequestConfig;
use n2n\core\config\web\ResponseConfig;
use n2n\core\config\web\ProxyConfig;
use n2n\util\net\Cidr;

class WebConfig {
	const PAYLOAD_CACHING_ENABLED_DEFAULT = true;
	/** @deprecated use {@see ResponseConfig::CACHING_ENABLED_DEFAULT} */
	const RESPONSE_CACHING_ENABLED_DEFAULT = ResponseConfig::CACHING_ENABLED_DEFAULT;
	/** @deprecated use {@see ResponseConfig::BROWSER_CACHING_ENABLED_DEFAULT} */
	const RESPONSE_BROWSER_CACHING_ENABLED_DEFAULT = ResponseConfig::BROWSER_CACHING_ENABLED_DEFAULT;
	/** @deprecated use {@see ResponseConfig::SEND_ETAG_ALLOWED_DEFAULT} */
	const RESPONSE_SEND_ETAG_ALLOWED_DEFAULT = ResponseConfig::SEND_ETAG_ALLOWED_DEFAULT;
	/** @deprecated use {@see ResponseConfig::SEND_LAST_MODIFIED_ALLOWED_DEFAULT} */
	const RESPONSE_SEND_LAST_MODIFIED_ALLOWED_DEFAULT = ResponseConfig::SEND_LAST_MODIFIED_ALLOWED_DEFAULT;
	/** @deprecated use {@see ResponseConfig::SERVER_PUSH_ALLOWED_DEFAULT} */
	const RESPONSE_SERVER_PUSH_ALLOWED_DEFAULT = ResponseConfig::SERVER_PUSH_ALLOWED_DEFAULT;
	const VIEW_CONTENT_SECURITY_POLICY_ENABLED_DEFAULT = false;
	const VIEW_CACHING_ENABLED_DEFAULT = true;
	const DISPATCH_TARGET_CRYPT_ALGORITHM_DEFAULT = 'aes-256-gcm';
	const SESSION_SAVE_MODE_DEFAULT = SessionSaveMode::FILESYSTEM;
	/** @deprecated use {@see RequestConfig::CSRF_TOKEN_ENABLED_DEFAULT} */
	const REQUEST_CSRF_TOKEN_ENABLED_DEFAULT = RequestConfig::CSRF_TOKEN_ENABLED_DEFAULT;
	/** @deprecated use {@see RequestConfig::CSRF_TOKEN_HEADER_NAME_DEFAULT} */
	const REQUEST_CSRF_TOKEN_HEADER_NAME_DEFAULT = RequestConfig::CSRF_TOKEN_HEADER_NAME_DEFAULT;
	const SESSION_CSRF_TOKEN_COOKIE_NAME_DEFAULT = null;
	/** @deprecated use {@see ProxyConfig::ENABLED_DEFAULT} */
	const PROXY_ENABLED_DEFAULT = ProxyConfig::ENABLED_DEFAULT;
	/** @deprecated use {@see ProxyConfig::HOST_HEADER_NAME_DEFAULT} */
	const PROXY_HOST_HEADER_NAME_DEFAULT = ProxyConfig::HOST_HEADER_NAME_DEFAULT;
	/** @deprecated use {@see ProxyConfig::PROTOCOL_HEADER_NAME_DEFAULT} */
	const PROXY_PROTOCOL_HEADER_NAME_DEFAULT = ProxyConfig::PROTOCOL_HEADER_NAME_DEFAULT;
	/** @deprecated use {@see ProxyConfig::TRUSTED_ADDRS_DEFAULT} */
	const PROXY_TRUSTED_ADDRS_DEFAULT = ProxyConfig::TRUSTED_ADDRS_DEFAULT;
	/** @deprecated use {@see RequestConfig::ALLOWED_HOST_NAMES_DEFAULT} */
	const REQUEST_ALLOWED_HOST_NAMES_DEFAULT = RequestConfig::ALLOWED_HOST_NAMES_DEFAULT;

	private RequestConfig $requestConfig;
	private ResponseConfig $responseConfig;
	private ProxyConfig $proxyConfig;

	/**
	 * @param bool $payloadCachingEnabled
	 * @param bool $viewCachingEnabled
	 * @param string[] $viewClassNames
	 * @param string[] $dispatchPropertyProviderClassNames
	 * @param string|null $dispatchTargetCryptAlgorithm
	 * @param N2nLocale[] $aliasN2nLocales
	 * @param bool $viewContentSecurityPolicyEnabled
	 * @param SessionSaveMode $sessionSaveMode
	 * @param string|null $sessionCsrfTokenCookieName if set, the csrf token of the session is also sent as a
	 * 		cookie readable by JavaScript (e.g. for Angular). Null disables the cookie.
	 * @param RequestConfig|null $requestConfig null for a {@see RequestConfig} with default settings.
	 * @param ResponseConfig|null $responseConfig null for a {@see ResponseConfig} with default settings.
	 * @param ProxyConfig|null $proxyConfig null for a {@see ProxyConfig} with default settings.
	 */
	public function __construct(private bool $payloadCachingEnabled = self::PAYLOAD_CACHING_ENABLED_DEFAULT,
			private bool $viewCachingEnabled = self::VIEW_CACHING_ENABLED_DEFAULT,
			private array $viewClassNames = [],
			private array $dispatchPropertyProviderClassNames = [],
			private ?string $dispatchTargetCryptAlgorithm = self::DISPATCH_TARGET_CRYPT_ALGORITHM_DEFAULT,
			private array $aliasN2nLocales = [],
			private bool $viewContentSecurityPolicyEnabled = self::VIEW_CONTENT_SECURITY_POLICY_ENABLED_DEFAULT,
			private SessionSaveMode $sessionSaveMode = self::SESSION_SAVE_MODE_DEFAULT,
			private ?string $sessionCsrfTokenCookieName = self::SESSION_CSRF_TOKEN_COOKIE_NAME_DEFAULT,
			?RequestConfig $requestConfig = null,
			?ResponseConfig $responseConfig = null,
			?ProxyConfig $proxyConfig = null) {

		ArgUtils::valArray($this->aliasN2nLocales, N2nLocale::class);

		$this->requestConfig = $requestConfig ?? new RequestConfig();
		$this->responseConfig = $responseConfig ?? new ResponseConfig();
		$this->proxyConfig = $proxyConfig ?? new ProxyConfig();
	}

	public function getRequestConfig(): RequestConfig {
		return $this->requestConfig;
	}

	public function getResponseConfig(): ResponseConfig {
		return $this->responseConfig;
	}

	public function getProxyConfig(): ProxyConfig {
		return $this->proxyConfig;
	}

	/**
	 * @return boolean
	 */
	public function isPayloadCachingEnabled() {
		return $this->payloadCachingEnabled;
	}

	/**
	 * @return boolean
	 * @deprecated use {@see ResponseConfig::isCachingEnabled()}
	 */
	public function isResponseCachingEnabled() {
		return $this->responseConfig->isCachingEnabled();
	}

	/**
	 * @return boolean
	 * @deprecated use {@see ResponseConfig::isBrowserCachingEnabled()}
	 */
	public function isResponseBrowserCachingEnabled() {
		return $this->responseConfig->isBrowserCachingEnabled();
	}

	/**
	 * @return boolean
	 * @deprecated use {@see ResponseConfig::isSendEtagAllowed()}
	 */
	public function isResponseSendEtagAllowed() {
		return $this->responseConfig->isSendEtagAllowed();
	}

	/**
	 * @return boolean
	 * @deprecated use {@see ResponseConfig::isSendLastModifiedAllowed()}
	 */
	public function isResponseSendLastModifiedAllowed() {
		return $this->responseConfig->isSendLastModifiedAllowed();
	}

	/**
	 * @return boolean
	 * @deprecated use {@see ResponseConfig::isServerPushAllowed()}
	 */
	public function isResponseServerPushAllowed() {
		return $this->responseConfig->isServerPushAllowed();
	}

	/**
	 * @return string[]
	 * @deprecated use {@see ResponseConfig::getDefaultHeaders()}
	 */
	function getResponseDefaultHeaders() {
		return $this->responseConfig->getDefaultHeaders();
	}
	
	/**
	 * @return boolean
	 */
	public function isViewCachingEnabled() {
		return $this->viewCachingEnabled;
	}
	
	/**
	 * @return string[]
	 */
	public function getViewClassNames() {
		return $this->viewClassNames;
	}
	

	
	/**
	 * @return string[] 
	 */
	public function getDispatchPropertyProviderClassNames() {
		return $this->dispatchPropertyProviderClassNames;
	}
	
	/**
	 * @return string
	 */
	public function getDispatchTargetCryptAlgorithm() {
		return $this->dispatchTargetCryptAlgorithm;
	}
	
	/**
	 * @return N2nLocale[] 
	 */
	public function getAliasN2nLocales() {
		return $this->aliasN2nLocales;
	}

	/**
	 * @return bool
	 */
	public function isViewContentSecurityPolicyEnabled(): bool {
		return $this->viewContentSecurityPolicyEnabled;
	}

	/**
	 * @param bool $viewContentSecurityPolicyEnabled
	 * @return WebConfig
	 */
	public function setViewContentSecurityPolicyEnabled(bool $viewContentSecurityPolicyEnabled): WebConfig {
		$this->viewContentSecurityPolicyEnabled = $viewContentSecurityPolicyEnabled;
		return $this;
	}

	public RoutingConfig $legacyRoutingConfig;

	/**
	 * @return N2nLocale[]
	 * @deprecated
	 */
	public function getAllN2nLocales() {
		return $this->legacyRoutingConfig->getAllN2nLocales();
	}

	public function getSessionSaveMode(): SessionSaveMode {
		return $this->sessionSaveMode;
	}

	/**
	 * @deprecated use {@see RequestConfig::isCsrfTokenEnabled()}
	 */
	public function isRequestCsrfTokenEnabled(): bool {
		return $this->requestConfig->isCsrfTokenEnabled();
	}

	/**
	 * @deprecated use {@see RequestConfig::getCsrfTokenHeaderName()}
	 */
	public function getRequestCsrfTokenHeaderName(): string {
		return $this->requestConfig->getCsrfTokenHeaderName();
	}

	public function getSessionCsrfTokenCookieName(): ?string {
		return $this->sessionCsrfTokenCookieName;
	}

	/**
	 * @deprecated use {@see ProxyConfig::isEnabled()}
	 */
	public function isProxyEnabled(): bool {
		return $this->proxyConfig->isEnabled();
	}

	/**
	 * @deprecated use {@see ProxyConfig::getHostHeaderName()}
	 */
	public function getProxyHostHeaderName(): string {
		return $this->proxyConfig->getHostHeaderName();
	}

	/**
	 * @deprecated use {@see ProxyConfig::getProtocolHeaderName()}
	 */
	public function getProxyProtocolHeaderName(): string {
		return $this->proxyConfig->getProtocolHeaderName();
	}

	/**
	 * @return Cidr[]|null null means no restriction
	 * @deprecated use {@see ProxyConfig::getTrustedAddrs()}
	 */
	public function getProxyTrustedAddrs(): ?array {
		return $this->proxyConfig->getTrustedAddrs();
	}

	/**
	 * @return string[]|null null means no restriction
	 * @deprecated use {@see RequestConfig::getAllowedHostNames()}
	 */
	public function getRequestAllowedHostNames(): ?array {
		return $this->requestConfig->getAllowedHostNames();
	}

	/**
	 * @deprecated use {@see RequestConfig::isHostNameAllowed()}
	 */
	public function isRequestHostNameAllowed(string $hostName): bool {
		return $this->requestConfig->isHostNameAllowed($hostName);
	}
}
