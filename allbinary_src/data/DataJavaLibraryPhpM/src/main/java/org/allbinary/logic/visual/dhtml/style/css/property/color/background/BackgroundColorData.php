<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\dhtml\style\css\property\color\background;

class BackgroundColorData extends \java\lang\Object_ {
    public $VALUE = null;
    public static $jci_BackgroundColorData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_BackgroundColorData) {
            return;
        }
        self::$jci_BackgroundColorData = true;
        self::$instance = (new \org\allbinary\logic\visual\dhtml\style\css\property\color\background\BackgroundColorData())->jinit_BackgroundColorData_0();
    }

    public function initFields_BackgroundColorData() {
        $this->VALUE = 'background-color';
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_BackgroundColorData_0() {
        $this->jinit_Object_0();
        $this->initFields_BackgroundColorData();
        return $this;
    }
}

\org\allbinary\logic\visual\dhtml\style\css\property\color\background\BackgroundColorData::jclinit();

