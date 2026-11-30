<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\dhtml\html;

class HtmlForm extends \java\lang\Object_ {
    public $FORMBEGIN = null;
    public $END = null;
    public $FORMEND = null;
    public $ACTION = null;
    public $GET = null;
    public $POST = null;
    public $METHODS = null;
    public $METHOD = null;
    public $method = null;
    public $action = null;
    public $inputs = null;
    public static $jci_HtmlForm = false;

    public static function jclinit() {
        if (self::$jci_HtmlForm) {
            return;
        }
        self::$jci_HtmlForm = true;
    }

    public function initFields_HtmlForm() {
        $this->FORMBEGIN = '<form ';
        $this->END = '>';
        $this->FORMEND = '</form>';
        $this->ACTION = "ACTION=\"";
        $this->GET = "GET\"";
        $this->POST = "POST\"";
        $this->METHODS = \JR::arr([$this->GET, $this->POST]);
        $this->METHOD = "METHOD=\"";
        return $this;
    }
    public function jinit_HtmlForm_1($action) {
        $this->jinit_Object_0();
        $this->initFields_HtmlForm();
        $this->action = $action;
        $this->inputs = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public function setPost_0() {
        $this->method = $this->POST;
    }
    public function setGet_0() {
        $this->method = $this->GET;
    }
    public function addInput_1($htmlInput) {
        $this->inputs->add_1($htmlInput);
    }
    public function addTable_1($htmlTable) {
        $this->inputs->add_1($htmlTable);
    }
    public function toString_0() {
        $stringUtil = \org\allbinary\logic\string\StringUtil::getInstance_0();
        $result = $stringUtil->EMPTY_STRING;
        $inputArray = $this->inputs->toArray_0();
        $inputSize = \count($inputArray);
        $result = $this->FORMBEGIN;
        $result = (\JR::str($result) . \JR::s($this->METHOD));
        $result = (\JR::str($result) . \JR::s($this->method));
        $result = (\JR::str($result) . "\" ");
        $result = (\JR::str($result) . \JR::s($this->ACTION));
        $result = (\JR::str($result) . \JR::s($this->action));
        $result = (\JR::str($result) . "\" ");
        $result = (\JR::str($result) . \JR::s($this->END));
        $i = 0;
        for (; ($i < $inputSize); $i = \JR::i32($i + 1)) {
            $result = (\JR::str($result) . \JR::s(\JV::toString_0($inputArray[$i])));
            $result = (\JR::str($result) . ' ');
        }
        $result = (\JR::str($result) . \JR::s($this->FORMEND));
        return $result;
    }
}

\org\allbinary\logic\visual\dhtml\html\HtmlForm::jclinit();

