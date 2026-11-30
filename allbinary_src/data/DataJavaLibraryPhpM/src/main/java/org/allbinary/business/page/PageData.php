<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\page;

class PageData extends \java\lang\Object_ {
    public $NAME = null;
    public static $jci_PageData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_PageData) {
            return;
        }
        self::$jci_PageData = true;
        self::$instance = (new \org\allbinary\business\page\PageData())->jinit_PageData_0();
    }

    public function initFields_PageData() {
        $this->NAME = 'PAGE_NAME';
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_PageData_0() {
        $this->jinit_Object_0();
        $this->initFields_PageData();
        return $this;
    }
}

\org\allbinary\business\page\PageData::jclinit();

