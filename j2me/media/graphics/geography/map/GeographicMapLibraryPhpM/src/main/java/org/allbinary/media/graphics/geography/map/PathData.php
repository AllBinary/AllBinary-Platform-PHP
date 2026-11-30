<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\map;

class PathData extends \java\lang\Object_ {
    public $OFFSET = 0;
    public static $jci_PathData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_PathData) {
            return;
        }
        self::$jci_PathData = true;
        self::$instance = (new \org\allbinary\media\graphics\geography\map\PathData())->jinit_PathData_0();
    }

    public function initFields_PathData() {
        $this->OFFSET = 400;
        return $this;
    }

    public function jinit_PathData_0() {
        $this->jinit_Object_0();
        $this->initFields_PathData();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\media\graphics\geography\map\PathData::jclinit();

