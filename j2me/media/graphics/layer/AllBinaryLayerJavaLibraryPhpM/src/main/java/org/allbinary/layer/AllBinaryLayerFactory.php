<?php
// Generated Code Do Not Modify
namespace org\allbinary\layer;

class AllBinaryLayerFactory extends \java\lang\Object_ implements \org\allbinary\layer\AllBinaryLayerFactoryInterface {
    public $rectangle = null;
    public static $jci_AllBinaryLayerFactory = false;

    public static function jclinit() {
        if (self::$jci_AllBinaryLayerFactory) {
            return;
        }
        self::$jci_AllBinaryLayerFactory = true;
    }

    public function initFields_AllBinaryLayerFactory() {
        return $this;
    }
    public function jinit_AllBinaryLayerFactory_1($rectangle) {
        $this->jinit_Object_0();
        $this->initFields_AllBinaryLayerFactory();
        $this->rectangle = $rectangle;
        return $this;
    }
    public function getInstance_0() {
        return (new \org\allbinary\layer\AllBinaryLayer())->jinit_AllBinaryLayer_3(\org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, $this->rectangle, \org\allbinary\view\ViewPosition::getInstanceD_0());
    }
}

\org\allbinary\layer\AllBinaryLayerFactory::jclinit();

