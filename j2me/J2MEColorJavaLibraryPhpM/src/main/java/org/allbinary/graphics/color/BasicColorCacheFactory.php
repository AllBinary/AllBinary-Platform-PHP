<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\color;

class BasicColorCacheFactory extends \java\lang\Object_ {
    public $hashtable = null;
    public static $jci_BasicColorCacheFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_BasicColorCacheFactory) {
            return;
        }
        self::$jci_BasicColorCacheFactory = true;
        self::$instance = (new \org\allbinary\graphics\color\BasicColorCacheFactory())->jinit_BasicColorCacheFactory_0();
    }

    public function initFields_BasicColorCacheFactory() {
        $this->hashtable = \org\allbinary\logic\StdUtil::getInstance_0()->createHashtable_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_BasicColorCacheFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_BasicColorCacheFactory();
        return $this;
    }
    public function add_1($basicDefaultColor) {
        $this->hashtable->put_2(\JR::box('Integer', $basicDefaultColor->intValue_0()), $basicDefaultColor);
    }
    public function getAndOrCreate_1($integer) {
        $basicColor = $this->hashtable->get_1($integer);
        if (($basicColor === null)) {
            $basicColor = \org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->createInstance_1(\JN::intValue_0($integer));
            $this->hashtable->put_2($integer, $basicColor);
        }
        return $basicColor;
    }
}

\org\allbinary\graphics\color\BasicColorCacheFactory::jclinit();

