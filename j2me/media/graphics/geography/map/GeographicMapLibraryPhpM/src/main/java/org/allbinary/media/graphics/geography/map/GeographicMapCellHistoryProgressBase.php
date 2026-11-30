<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\map;

class GeographicMapCellHistoryProgressBase extends \java\lang\Object_ {
    public static $jci_GeographicMapCellHistoryProgressBase = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_GeographicMapCellHistoryProgressBase) {
            return;
        }
        self::$jci_GeographicMapCellHistoryProgressBase = true;
        self::$instance = (new \org\allbinary\media\graphics\geography\map\GeographicMapCellHistoryProgressBase())->jinit_GeographicMapCellHistoryProgressBase_0();
    }

    public function initFields_GeographicMapCellHistoryProgressBase() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_GeographicMapCellHistoryProgressBase_0() {
        $this->jinit_Object_0();
        $this->initFields_GeographicMapCellHistoryProgressBase();
        return $this;
    }
    public function init_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function isAnyProgress_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
}

\org\allbinary\media\graphics\geography\map\GeographicMapCellHistoryProgressBase::jclinit();

