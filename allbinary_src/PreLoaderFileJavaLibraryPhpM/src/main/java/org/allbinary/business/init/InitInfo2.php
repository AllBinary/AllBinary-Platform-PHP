<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\init;

class InitInfo2 extends \java\lang\Object_ {
    public $directory = null;
    public static $jci_InitInfo2 = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_InitInfo2) {
            return;
        }
        self::$jci_InitInfo2 = true;
        self::$instance = (new \org\allbinary\business\init\InitInfo2())->jinit_InitInfo2_0();
    }

    public function initFields_InitInfo2() {
        $this->directory = \org\allbinary\logic\io\file\directory\Directory::getInstance_0();
        return $this;
    }

    public function jinit_InitInfo2_0() {
        $this->jinit_Object_0();
        $this->initFields_InitInfo2();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function isTestHtmlPathValid_1($value) {
        return $this->directory->create_1($value);
    }
    public function isMainPathValid_1($value) {
        return $this->directory->create_1($value);
    }
}

\org\allbinary\business\init\InitInfo2::jclinit();

