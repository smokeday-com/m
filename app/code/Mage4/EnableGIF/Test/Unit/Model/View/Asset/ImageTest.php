<?php
# 2026-12-31 Dmitrii Fediuk https://github.com/dmitrii-fediuk
namespace Mage4\EnableGIF\Test\Unit\Model\View\Asset;
use Mage4\EnableGIF\Model\View\Asset\Image as S;
use Magento\Catalog\Helper\Image as IH;
use Magento\Catalog\Model\Config\CatalogMediaConfig as CMC;
use Magento\Catalog\Model\Product\Image\ConvertImageMiscParamsToReadableFormat as Conv;
use Magento\Catalog\Model\Product\Media\ConfigInterface as MC;
use Magento\Framework\Encryption\EncryptorInterface as Enc;
use Magento\Framework\View\Asset\ContextInterface as Ctx;
use Magento\Store\Model\StoreManagerInterface as SM;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Stub;
use PHPUnit\Framework\TestCase as _P;
/**
 * 2026-12-31
 * "Use forward slash in Mage4 EnableGIF image URL builder": https://github.com/smokeday-com/m/issues/93
 */
final class ImageTest extends _P {
	/**
	 * 2026-12-31
	 * "Use forward slash in Mage4 EnableGIF image URL builder":
	 * https://github.com/smokeday-com/m/issues/93
	 * @test
	 */
	#[Test]
	function t01():void {
		$url = $this->_image('cache/a/b/foo.gif', 'https://example.com/media/catalog/product')->getUrl();
		self::assertSame('https://example.com/media/catalog/product/a/b/foo.gif', $url);
		self::assertStringNotContainsString('\\', $url);
	}

	/**
	 * 2026-12-31
	 * "Use forward slash in Mage4 EnableGIF image URL builder":
	 * https://github.com/smokeday-com/m/issues/93
	 * @test
	 */
	#[Test]
	function t02():void {
		$url = $this->_image('cache/a/b/foo.GIF', 'https://example.com/media/catalog/product')->getUrl();
		self::assertSame('https://example.com/media/catalog/product/a/b/foo.GIF', $url);
		self::assertStringNotContainsString('\\', $url);
	}

	/**
	 * 2026-12-31
	 * "Use forward slash in Mage4 EnableGIF image URL builder":
	 * https://github.com/smokeday-com/m/issues/93
	 * @test
	 */
	#[Test]
	function t03():void {
		$url = $this->_image('cache//a/b/foo.gif', 'https://example.com/media/catalog/product/')->getUrl();
		self::assertSame('https://example.com/media/catalog/product/a/b/foo.gif', $url);
		self::assertStringNotContainsString('\\', $url);
	}

	/**
	 * 2026-12-31
	 * "Use forward slash in Mage4 EnableGIF image URL builder":
	 * https://github.com/smokeday-com/m/issues/93
	 * @used-by self::t01()
	 * @used-by self::t02()
	 * @used-by self::t03()
	 */
	private function _image(string $filePath, string $baseUrl):S {
		$ctx = $this->createStub(Ctx::class); /** @var Ctx&Stub $ctx */
		$ctx->method('getBaseUrl')->willReturn($baseUrl);
		$cmc = $this->createStub(CMC::class); /** @var CMC&Stub $cmc */
		$cmc->method('getMediaUrlFormat')->willReturn(CMC::HASH);
		return new S(
			$this->createStub(MC::class)
			,$ctx
			,$this->createStub(Enc::class)
			,$filePath
			,[]
			,$this->createStub(IH::class)
			,$cmc
			,$this->createStub(SM::class)
			,$this->createStub(Conv::class)
		);
	}
}