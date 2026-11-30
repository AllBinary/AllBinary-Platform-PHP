<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\dhtml\html\head\meta;

class HtmlMetaData extends \java\lang\Object_ {
    public $NAME = null;
    public $LABEL = null;
    public $VALUE = null;
    public static $jci_HtmlMetaData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_HtmlMetaData) {
            return;
        }
        self::$jci_HtmlMetaData = true;
        self::$instance = (new \org\allbinary\logic\visual\dhtml\html\head\meta\HtmlMetaData())->jinit_HtmlMetaData_0();
    }

    public function initFields_HtmlMetaData() {
        $this->NAME = 'HTMLMETA_NAME';
        $this->LABEL = 'HTMLMETA_LABEL';
        $this->VALUE = 'meta';
        return $this;
    }
    public function jinit_HtmlMetaData_0() {
        $this->jinit_Object_0();
        $this->initFields_HtmlMetaData();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\logic\visual\dhtml\html\head\meta\HtmlMetaData::jclinit();

