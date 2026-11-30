<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image\comparison\pixel;

class PixelDeltaFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_PixelDeltaFactory = false;
    public static $cacheInterface = null;

    public static function jclinit() {
        if (self::$jci_PixelDeltaFactory) {
            return;
        }
        self::$jci_PixelDeltaFactory = true;
        $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $STATIC_BLOCK = 'Static Block';
        $instance = 'PixelDeltaFactory';
        try {
            $logUtil->putF_3($commonStrings->START, $instance, $STATIC_BLOCK);
            self::$cacheInterface = \org\allbinary\logic\util\cache\CacheInterfaceFactory::getInstance_2(\org\allbinary\logic\util\cache\CacheTypeFactory::getInstance_0()->CACHE, \org\allbinary\logic\util\cache\CachePolicyFactory::getInstance_0()->THIRTY_MINUTES_TEN_THOUSAND_MAX);
            $logUtil->putF_3($commonStrings->END, $instance, $STATIC_BLOCK);
        } catch (\Throwable $jxN68483) {
            $jcN68483 = \JR::caught($jxN68483);
            if (($jcN68483 instanceof \java\lang\Exception)) {
                $e = $jcN68483;
            $logUtil->put_4($commonStrings->EXCEPTION, $instance, $STATIC_BLOCK, $e);
            } else {
                throw $jxN68483;
            }
        }
    }

    public function initFields_PixelDeltaFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    
    public function jinit_PixelDeltaFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_PixelDeltaFactory();
        return $this;
    }
    public static function getInstance_4($x, $y, $rgb1, $rgb2) {
        $point = \org\allbinary\graphics\PointFactory::getInstance_0()->createXY_2($x, $y);
        $colorDelta = \org\allbinary\media\image\comparison\color\ColorDeltaFactory::getInstance_2($rgb1, $rgb2);
        $pixelDelta = self::$cacheInterface->get_1(\org\allbinary\media\image\comparison\pixel\PixelDelta::getKey_2($point, $colorDelta));
        if (($pixelDelta === null)) {
            $pixelDelta = (new \org\allbinary\media\image\comparison\pixel\PixelDelta())->jinit_PixelDelta_2($point, $colorDelta);
        }
        return $pixelDelta;
    }
}

\org\allbinary\media\image\comparison\pixel\PixelDeltaFactory::jclinit();

