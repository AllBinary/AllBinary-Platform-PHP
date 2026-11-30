<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\dhtml\style\color;

class ColorsData extends \java\lang\Object_ {
    public $NAME = null;
    public static $jci_ColorsData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ColorsData) {
            return;
        }
        self::$jci_ColorsData = true;
        self::$instance = (new \org\allbinary\logic\visual\dhtml\style\color\ColorsData())->jinit_ColorsData_0();
    }

    public function initFields_ColorsData() {
        $this->NAME = 'COLORS_NAME';
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_ColorsData_0() {
        $this->jinit_Object_0();
        $this->initFields_ColorsData();
        return $this;
    }
}

\org\allbinary\logic\visual\dhtml\style\color\ColorsData::jclinit();

