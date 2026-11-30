<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\dhtml\html\name;

class HtmlNameMathData extends \java\lang\Object_ {
    public $EQUALS = null;
    public $PLUS = null;
    public $MINUS = null;
    public $DIVIDE = null;
    public $MULTIPLY = null;
    public static $jci_HtmlNameMathData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_HtmlNameMathData) {
            return;
        }
        self::$jci_HtmlNameMathData = true;
        self::$instance = (new \org\allbinary\logic\visual\dhtml\html\name\HtmlNameMathData())->jinit_HtmlNameMathData_0();
    }

    public function initFields_HtmlNameMathData() {
        $this->EQUALS = '_EQUALS_';
        $this->PLUS = '_PLUS_';
        $this->MINUS = '_MINUS_';
        $this->DIVIDE = '_DIVIDE_';
        $this->MULTIPLY = '_MULTIPLY_';
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_HtmlNameMathData_0() {
        $this->jinit_Object_0();
        $this->initFields_HtmlNameMathData();
        return $this;
    }
}

\org\allbinary\logic\visual\dhtml\html\name\HtmlNameMathData::jclinit();

