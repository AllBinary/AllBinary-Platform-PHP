<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\map;

class GeographicMapCellTypeFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public $geographicMapCellTypeArray = null;
    public static $jci_GeographicMapCellTypeFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_GeographicMapCellTypeFactory) {
            return;
        }
        self::$jci_GeographicMapCellTypeFactory = true;
        self::$instance = (new \org\allbinary\media\graphics\geography\map\GeographicMapCellTypeFactory())->jinit_GeographicMapCellTypeFactory_0();
    }

    public function initFields_GeographicMapCellTypeFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->geographicMapCellTypeArray = \JR::newArray(512, null);
        return $this;
    }

    public function jinit_GeographicMapCellTypeFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_GeographicMapCellTypeFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function get_1($type) {
        return $this->geographicMapCellTypeArray[$type];
    }
    public function getGeographicMapCellTypeArray_0() {
        return $this->geographicMapCellTypeArray;
    }
    public function getStartType_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getEndType_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getEmptyType_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function isPath_1($cellType) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
}

\org\allbinary\media\graphics\geography\map\GeographicMapCellTypeFactory::jclinit();

