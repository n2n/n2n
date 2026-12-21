<?php

namespace n2n\core\config;

use n2n\core\config\web\ProxyConfig;
use n2n\core\config\web\RequestConfig;
use n2n\core\config\web\ResponseConfig;
use PHPUnit\Framework\TestCase;

class WebConfigTest extends TestCase {

	function testDefaultSubConfigs() {
		$webConfig = new WebConfig();

		$this->assertEquals(new RequestConfig(), $webConfig->getRequestConfig());
		$this->assertEquals(new ResponseConfig(), $webConfig->getResponseConfig());
		$this->assertEquals(new ProxyConfig(), $webConfig->getProxyConfig());
		$this->assertEquals('X-FORWARDED-FOR', $webConfig->getProxyConfig()->getRemoteAddrHeaderName());

		$this->assertTrue($webConfig->isRequestCsrfTokenEnabled());
		$this->assertTrue($webConfig->isResponseCachingEnabled());
		$this->assertFalse($webConfig->isProxyEnabled());
		$this->assertNull($webConfig->getRequestAllowedHostNames());
	}

	function testPassedSubConfigs() {
		$requestConfig = new RequestConfig(false, 'X-TOKEN', ['example.com']);
		$responseConfig = new ResponseConfig(false, false, false, false, false, ['X-Foo: bar']);
		$proxyConfig = new ProxyConfig(true, 'X-HOST', 'X-PROTO');

		$webConfig = new WebConfig(requestConfig: $requestConfig, responseConfig: $responseConfig,
				proxyConfig: $proxyConfig);

		$this->assertSame($requestConfig, $webConfig->getRequestConfig());
		$this->assertSame($responseConfig, $webConfig->getResponseConfig());
		$this->assertSame($proxyConfig, $webConfig->getProxyConfig());

		$this->assertFalse($webConfig->isRequestCsrfTokenEnabled());
		$this->assertEquals('X-TOKEN', $webConfig->getRequestCsrfTokenHeaderName());
		$this->assertTrue($webConfig->isRequestHostNameAllowed('Example.com'));
		$this->assertFalse($webConfig->isRequestHostNameAllowed('evil.com'));
		$this->assertFalse($webConfig->isResponseCachingEnabled());
		$this->assertEquals(['X-Foo: bar'], $webConfig->getResponseDefaultHeaders());
		$this->assertTrue($webConfig->isProxyEnabled());
		$this->assertEquals('X-HOST', $webConfig->getProxyHostHeaderName());
		$this->assertEquals('X-PROTO', $webConfig->getProxyProtocolHeaderName());
		$this->assertNull($webConfig->getProxyTrustedAddrs());
	}
}
