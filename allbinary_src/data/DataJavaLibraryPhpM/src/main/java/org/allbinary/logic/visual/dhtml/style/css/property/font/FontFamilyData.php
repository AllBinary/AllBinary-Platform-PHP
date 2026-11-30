<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\dhtml\style\css\property\font;

class FontFamilyData extends \java\lang\Object_ {
    public $NAME = null;
    public $VALUE = null;
    public static $jci_FontFamilyData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_FontFamilyData) {
            return;
        }
        self::$jci_FontFamilyData = true;
        self::$instance = (new \org\allbinary\logic\visual\dhtml\style\css\property\font\FontFamilyData())->jinit_FontFamilyData_0();
    }

    public function initFields_FontFamilyData() {
        $this->NAME = 'FONT_FAMILY_NAME';
        $this->VALUE = 'font-family';
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_FontFamilyData_0() {
        $this->jinit_Object_0();
        $this->initFields_FontFamilyData();
        return $this;
    }
}

\org\allbinary\logic\visual\dhtml\style\css\property\font\FontFamilyData::jclinit();

