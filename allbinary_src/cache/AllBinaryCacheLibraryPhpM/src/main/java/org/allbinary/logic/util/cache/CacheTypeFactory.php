<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\util\cache;

class CacheTypeFactory extends \java\lang\Object_ {
    public $NO_CACHE = null;
    public $CACHE = null;
    public $SET = null;
    public $CACHE_VECTOR = null;
    public static $jci_CacheTypeFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_CacheTypeFactory) {
            return;
        }
        self::$jci_CacheTypeFactory = true;
        self::$instance = (new \org\allbinary\logic\util\cache\CacheTypeFactory())->jinit_CacheTypeFactory_0();
    }

    public function initFields_CacheTypeFactory() {
        $this->NO_CACHE = (new \org\allbinary\logic\util\cache\CacheType())->jinit_CacheType_2(\org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
        $this->CACHE = (new \org\allbinary\logic\util\cache\CacheType())->jinit_CacheType_2(\org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
        $this->SET = (new \org\allbinary\logic\util\cache\CacheType())->jinit_CacheType_2(\org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, 'Set');
        $this->CACHE_VECTOR = (new \org\allbinary\logic\util\cache\CacheType())->jinit_CacheType_2(\org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
        return $this;
    }

    public function jinit_CacheTypeFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_CacheTypeFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\logic\util\cache\CacheTypeFactory::jclinit();

