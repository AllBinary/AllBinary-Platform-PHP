<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\transform\template\customizer\widgets\title;

class TitleData extends \java\lang\Object_ {
    public $NAME = null;
    public $TEXT = null;
    public $VIEWNAMEKEY = null;
    public $MAXLEN = 0;
    public static $jci_TitleData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_TitleData) {
            return;
        }
        self::$jci_TitleData = true;
        self::$instance = (new \org\allbinary\logic\visual\transform\template\customizer\widgets\title\TitleData())->jinit_TitleData_0();
    }

    public function initFields_TitleData() {
        $this->NAME = 'TITLE_NAME';
        $this->TEXT = 'TITLE_TEXT';
        $this->VIEWNAMEKEY = 'Title';
        $this->MAXLEN = 255;
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_TitleData_0() {
        $this->jinit_Object_0();
        $this->initFields_TitleData();
        return $this;
    }
}

\org\allbinary\logic\visual\transform\template\customizer\widgets\title\TitleData::jclinit();

