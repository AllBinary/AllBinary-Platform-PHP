<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\dhtml\html\head\meta;

class HtmlMetasData extends \java\lang\Object_ {
    public $NAME = null;
    public static $jci_HtmlMetasData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_HtmlMetasData) {
            return;
        }
        self::$jci_HtmlMetasData = true;
        self::$instance = (new \org\allbinary\logic\visual\dhtml\html\head\meta\HtmlMetasData())->jinit_HtmlMetasData_0();
    }

    public function initFields_HtmlMetasData() {
        $this->NAME = 'HTMLMETAS_NAME';
        return $this;
    }
    public function jinit_HtmlMetasData_0() {
        $this->jinit_Object_0();
        $this->initFields_HtmlMetasData();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\logic\visual\dhtml\html\head\meta\HtmlMetasData::jclinit();

