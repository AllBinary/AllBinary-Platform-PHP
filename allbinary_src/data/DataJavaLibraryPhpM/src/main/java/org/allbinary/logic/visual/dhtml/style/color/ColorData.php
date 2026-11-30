<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\dhtml\style\color;

class ColorData extends \java\lang\Object_ {
    public $NAME = null;
    public static $jci_ColorData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ColorData) {
            return;
        }
        self::$jci_ColorData = true;
        self::$instance = (new \org\allbinary\logic\visual\dhtml\style\color\ColorData())->jinit_ColorData_0();
    }

    public function initFields_ColorData() {
        $this->NAME = 'COLOR_NAME';
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_ColorData_0() {
        $this->jinit_Object_0();
        $this->initFields_ColorData();
        return $this;
    }
}

\org\allbinary\logic\visual\dhtml\style\color\ColorData::jclinit();

