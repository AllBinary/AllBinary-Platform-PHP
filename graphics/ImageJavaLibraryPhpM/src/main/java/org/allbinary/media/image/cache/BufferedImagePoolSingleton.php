<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image\cache;

class BufferedImagePoolSingleton extends \java\lang\Object_ {
    public static $jci_BufferedImagePoolSingleton = false;
    public static $poolInterface = null;

    public static function jclinit() {
        if (self::$jci_BufferedImagePoolSingleton) {
            return;
        }
        self::$jci_BufferedImagePoolSingleton = true;
        $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $STATIC_BLOCK = 'Static Block';
        $instance = 'BufferedImagePoolSingleton';
        try {
            $logUtil->putF_3($commonStrings->START, $instance, $STATIC_BLOCK);
            self::$poolInterface = \org\allbinary\logic\util\cache\PoolInterfaceFactory::getInstance_3((new \org\allbinary\media\image\cache\BufferedImageCacheableFactory())->jinit_BufferedImageCacheableFactory_0(), \org\allbinary\logic\util\cache\PoolTypeFactory::getInstance_0()->VECTOR_POOL, \org\allbinary\logic\util\cache\CachePolicyFactory::getInstance_0()->MAX_TIME_THOUSAND_MAX);
            $logUtil->putF_3($commonStrings->END, $instance, $STATIC_BLOCK);
        } catch (\Throwable $jxN67867) {
            $jcN67867 = \JR::caught($jxN67867);
            if (($jcN67867 instanceof \java\lang\Exception)) {
                $e = $jcN67867;
            $logUtil->put_4($commonStrings->EXCEPTION, $instance, $STATIC_BLOCK, $e);
            } else {
                throw $jxN67867;
            }
        }
    }

    public function initFields_BufferedImagePoolSingleton() {
        return $this;
    }
    
    public function jinit_BufferedImagePoolSingleton_0() {
        $this->jinit_Object_0();
        $this->initFields_BufferedImagePoolSingleton();
        return $this;
    }
    public static function getInstance_0() {
        return self::$poolInterface;
    }
}

\org\allbinary\media\image\cache\BufferedImagePoolSingleton::jclinit();

