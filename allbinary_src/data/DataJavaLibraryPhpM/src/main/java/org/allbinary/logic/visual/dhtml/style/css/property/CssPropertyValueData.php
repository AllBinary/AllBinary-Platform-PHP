<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\dhtml\style\css\property;

class CssPropertyValueData extends \java\lang\Object_ {
    public $NAME = null;
    public static $jci_CssPropertyValueData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_CssPropertyValueData) {
            return;
        }
        self::$jci_CssPropertyValueData = true;
        self::$instance = (new \org\allbinary\logic\visual\dhtml\style\css\property\CssPropertyValueData())->jinit_CssPropertyValueData_0();
    }

    public function initFields_CssPropertyValueData() {
        $this->NAME = 'CSS_PROPERTY_VALUE';
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_CssPropertyValueData_0() {
        $this->jinit_Object_0();
        $this->initFields_CssPropertyValueData();
        return $this;
    }
}

\org\allbinary\logic\visual\dhtml\style\css\property\CssPropertyValueData::jclinit();

