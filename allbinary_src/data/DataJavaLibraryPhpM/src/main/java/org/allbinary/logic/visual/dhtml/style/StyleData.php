<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\dhtml\style;

class StyleData extends \java\lang\Object_ {
    public $NAME = null;
    public $NAMEMAXLEN = 0;
    public static $jci_StyleData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_StyleData) {
            return;
        }
        self::$jci_StyleData = true;
        self::$instance = (new \org\allbinary\logic\visual\dhtml\style\StyleData())->jinit_StyleData_0();
    }

    public function initFields_StyleData() {
        $this->NAME = 'STYLE_NAME';
        $this->NAMEMAXLEN = 255;
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_StyleData_0() {
        $this->jinit_Object_0();
        $this->initFields_StyleData();
        return $this;
    }
}

\org\allbinary\logic\visual\dhtml\style\StyleData::jclinit();

