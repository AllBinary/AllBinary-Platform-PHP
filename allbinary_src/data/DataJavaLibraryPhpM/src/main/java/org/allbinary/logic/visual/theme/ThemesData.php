<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\theme;

class ThemesData extends \java\lang\Object_ {
    public $NAME = null;
    public static $jci_ThemesData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ThemesData) {
            return;
        }
        self::$jci_ThemesData = true;
        self::$instance = (new \org\allbinary\logic\visual\theme\ThemesData())->jinit_ThemesData_0();
    }

    public function initFields_ThemesData() {
        $this->NAME = 'THEMES_NAME';
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_ThemesData_0() {
        $this->jinit_Object_0();
        $this->initFields_ThemesData();
        return $this;
    }
}

\org\allbinary\logic\visual\theme\ThemesData::jclinit();

