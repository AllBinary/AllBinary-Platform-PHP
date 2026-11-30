<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\media\image\capture;

class CapturedBufferedImagesCacheSingleton extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_CapturedBufferedImagesCacheSingleton = false;
    public static $cacheInterface = null;

    public static function jclinit() {
        if (self::$jci_CapturedBufferedImagesCacheSingleton) {
            return;
        }
        self::$jci_CapturedBufferedImagesCacheSingleton = true;
        $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $STATIC_BLOCK = 'Static Block';
        $instance = 'CapturedBufferedImagesCacheSingleton';
        try {
            $logUtil->putF_3($commonStrings->START, $instance, $STATIC_BLOCK);
            self::$cacheInterface = \org\allbinary\logic\util\cache\CacheInterfaceFactory::getInstance_2((\org\allbinary\logic\util\cache\CacheTypeFactory::getInstance_0()->SET), (\org\allbinary\logic\util\cache\CachePolicyFactory::getInstance_0()->ONE_MINUTE_FIVE_MAX));
            $logUtil->putF_3($commonStrings->END, $instance, $STATIC_BLOCK);
        } catch (\Throwable $jxN68047) {
            $jcN68047 = \JR::caught($jxN68047);
            if (($jcN68047 instanceof \java\lang\Exception)) {
                $e = $jcN68047;
            $logUtil->put_4($commonStrings->EXCEPTION, $instance, $STATIC_BLOCK, $e);
            } else {
                throw $jxN68047;
            }
        }
    }

    public function initFields_CapturedBufferedImagesCacheSingleton() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_CapturedBufferedImagesCacheSingleton_0() {
        $this->jinit_Object_0();
        $this->initFields_CapturedBufferedImagesCacheSingleton();
        return $this;
    }
    public static function getInstance_0() {
        return self::$cacheInterface;
    }
    
}

\org\allbinary\input\media\image\capture\CapturedBufferedImagesCacheSingleton::jclinit();

