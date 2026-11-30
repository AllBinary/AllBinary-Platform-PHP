<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\dhtml\style;

class StylesData extends \java\lang\Object_ {
    public $NAME = null;
    public static $jci_StylesData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_StylesData) {
            return;
        }
        self::$jci_StylesData = true;
        self::$instance = (new \org\allbinary\logic\visual\dhtml\style\StylesData())->jinit_StylesData_0();
    }

    public function initFields_StylesData() {
        $this->NAME = 'STYLES_NAME';
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_StylesData_0() {
        $this->jinit_Object_0();
        $this->initFields_StylesData();
        return $this;
    }
}

\org\allbinary\logic\visual\dhtml\style\StylesData::jclinit();

