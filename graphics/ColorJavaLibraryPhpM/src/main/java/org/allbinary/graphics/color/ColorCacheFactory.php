<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\color;

class ColorCacheFactory extends \java\lang\Object_ {
    public static $jci_ColorCacheFactory = false;
    public static $cacheInterface = null;

    public static function jclinit() {
        if (self::$jci_ColorCacheFactory) {
            return;
        }
        self::$jci_ColorCacheFactory = true;
        $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $STATIC_BLOCK = 'Static Block';
        try {
            $logUtil->putF_3($commonStrings->START, \JR::classOf('\org\allbinary\graphics\color\ColorCacheFactory'), $STATIC_BLOCK);
            self::$cacheInterface = \org\allbinary\logic\util\cache\AutomaticCacheInterfaceFactory::getInstance_3((new \org\allbinary\graphics\color\ColorCacheableFactory())->jinit_ColorCacheableFactory_0(), \org\allbinary\logic\util\cache\CacheTypeFactory::getInstance_0()->CACHE, \org\allbinary\logic\util\cache\CachePolicyFactory::getInstance_0()->THIRTY_MINUTES_TEN_THOUSAND_MAX);
            $logUtil->putF_3($commonStrings->END, \JR::classOf('\org\allbinary\graphics\color\ColorCacheFactory'), $STATIC_BLOCK);
        } catch (\Throwable $jxN67866) {
            $jcN67866 = \JR::caught($jxN67866);
            if (($jcN67866 instanceof \java\lang\Exception)) {
                $e = $jcN67866;
            $logUtil->put_4($commonStrings->EXCEPTION, \JR::classOf('\org\allbinary\graphics\color\ColorCacheFactory'), $STATIC_BLOCK, $e);
            } else {
                throw $jxN67866;
            }
        }
    }

    public function initFields_ColorCacheFactory() {
        return $this;
    }
    
    public function jinit_ColorCacheFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_ColorCacheFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$cacheInterface;
    }
}

\org\allbinary\graphics\color\ColorCacheFactory::jclinit();

