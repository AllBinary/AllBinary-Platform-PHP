<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\dhtml\html\table;

class HtmlTableData extends \java\lang\Object_ {
    public $LEFT = null;
    public $RIGHT = null;
    public $NONE = null;
    public $TOP = null;
    public $BOTTOM = null;
    public $TOPBOT = null;
    public $SIDES = null;
    public $ALL = null;
    public $BORDERED = null;
    public $BASIC = null;
    public $ROWS = null;
    public $FRAMES = null;
    public static $jci_HtmlTableData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_HtmlTableData) {
            return;
        }
        self::$jci_HtmlTableData = true;
        self::$instance = (new \org\allbinary\logic\visual\dhtml\html\table\HtmlTableData())->jinit_HtmlTableData_0();
    }

    public function initFields_HtmlTableData() {
        $this->LEFT = \org\allbinary\string\CommonStrings::getInstance_0()->LEFT;
        $this->RIGHT = \org\allbinary\string\CommonStrings::getInstance_0()->RIGHT;
        $this->NONE = 'none';
        $this->TOP = 'top';
        $this->BOTTOM = 'bottom';
        $this->TOPBOT = 'topbot';
        $this->SIDES = 'sides';
        $this->ALL = 'all';
        $this->BORDERED = 'border';
        $this->BASIC = 'basic';
        $this->ROWS = 'rows';
        $this->FRAMES = \JR::arr([$this->NONE, $this->TOP, $this->BOTTOM, $this->TOPBOT, $this->SIDES, $this->ALL, $this->BORDERED]);
        return $this;
    }

    public function jinit_HtmlTableData_0() {
        $this->jinit_Object_0();
        $this->initFields_HtmlTableData();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\logic\visual\dhtml\html\table\HtmlTableData::jclinit();

