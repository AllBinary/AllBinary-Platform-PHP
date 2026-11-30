<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image\comparison\motion;

class ConsolidatedMotionRectanglesResultsCacheSingleton extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_ConsolidatedMotionRectanglesResultsCacheSingleton = false;
    public static $cacheInterface = null;

    public static function jclinit() {
        if (self::$jci_ConsolidatedMotionRectanglesResultsCacheSingleton) {
            return;
        }
        self::$jci_ConsolidatedMotionRectanglesResultsCacheSingleton = true;
        $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $STATIC_BLOCK = 'Static Block';
        $instance = 'MotionRectanglesResultsCacheSingleton';
        try {
            $logUtil->putF_3($commonStrings->START, $instance, $STATIC_BLOCK);
            self::$cacheInterface = \org\allbinary\logic\util\cache\CacheInterfaceFactory::getInstance_2(\org\allbinary\logic\util\cache\CacheTypeFactory::getInstance_0()->CACHE, \org\allbinary\logic\util\cache\CachePolicyFactory::getInstance_0()->ONE_MINUTE_FIVE_MAX);
            $logUtil->putF_3($commonStrings->END, $instance, $STATIC_BLOCK);
        } catch (\Throwable $jxN67910) {
            $jcN67910 = \JR::caught($jxN67910);
            if (($jcN67910 instanceof \java\lang\Exception)) {
                $e = $jcN67910;
            $logUtil->put_4($commonStrings->EXCEPTION, $instance, $STATIC_BLOCK, $e);
            } else {
                throw $jxN67910;
            }
        }
    }

    public function initFields_ConsolidatedMotionRectanglesResultsCacheSingleton() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    
    public function jinit_ConsolidatedMotionRectanglesResultsCacheSingleton_0() {
        $this->jinit_Object_0();
        $this->initFields_ConsolidatedMotionRectanglesResultsCacheSingleton();
        return $this;
    }
    public static function getInstance_0() {
        return self::$cacheInterface;
    }
}

\org\allbinary\media\image\comparison\motion\ConsolidatedMotionRectanglesResultsCacheSingleton::jclinit();

