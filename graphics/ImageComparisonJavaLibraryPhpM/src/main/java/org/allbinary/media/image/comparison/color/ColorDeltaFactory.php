<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image\comparison\color;

class ColorDeltaFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_ColorDeltaFactory = false;
    public static $cacheInterface = null;

    public static function jclinit() {
        if (self::$jci_ColorDeltaFactory) {
            return;
        }
        self::$jci_ColorDeltaFactory = true;
        $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $STATIC_BLOCK = 'Static Block';
        $instance = 'ColorDeltaFactory';
        try {
            $logUtil->putF_3($commonStrings->START, $instance, $STATIC_BLOCK);
            self::$cacheInterface = \org\allbinary\logic\util\cache\CacheInterfaceFactory::getInstance_2(\org\allbinary\logic\util\cache\CacheTypeFactory::getInstance_0()->CACHE, \org\allbinary\logic\util\cache\CachePolicyFactory::getInstance_0()->THIRTY_MINUTES_TEN_THOUSAND_MAX);
            $logUtil->putF_3($commonStrings->END, $instance, $STATIC_BLOCK);
        } catch (\Throwable $jxN68068) {
            $jcN68068 = \JR::caught($jxN68068);
            if (($jcN68068 instanceof \java\lang\Exception)) {
                $e = $jcN68068;
            $logUtil->put_4($commonStrings->EXCEPTION, $instance, $STATIC_BLOCK, $e);
            } else {
                throw $jxN68068;
            }
        }
    }

    public function initFields_ColorDeltaFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    
    public function jinit_ColorDeltaFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_ColorDeltaFactory();
        return $this;
    }
    public static function getInstance_2($rgb1, $rgb2) {
        $colorDelta = self::$cacheInterface->get_1(\org\allbinary\media\image\comparison\color\ColorDelta::getKey_2($rgb1, $rgb2));
        if (($colorDelta === null)) {
            $colorDelta = (new \org\allbinary\media\image\comparison\color\ColorDelta())->jinit_ColorDelta_2($rgb1, $rgb2);
        }
        return $colorDelta;
    }
}

\org\allbinary\media\image\comparison\color\ColorDeltaFactory::jclinit();

