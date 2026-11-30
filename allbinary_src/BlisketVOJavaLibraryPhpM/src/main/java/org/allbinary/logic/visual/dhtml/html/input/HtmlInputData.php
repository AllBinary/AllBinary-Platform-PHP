<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\dhtml\html\input;

class HtmlInputData extends \java\lang\Object_ {
    public $TEXT = null;
    public $RADIO = null;
    public $CHECKBOX = null;
    public $HIDDEN = null;
    public $IMAGE = null;
    public $PASSWORD = null;
    public $RESET = null;
    public $SUBMIT = null;
    public $TYPES = null;
    public static $jci_HtmlInputData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_HtmlInputData) {
            return;
        }
        self::$jci_HtmlInputData = true;
        self::$instance = (new \org\allbinary\logic\visual\dhtml\html\input\HtmlInputData())->jinit_HtmlInputData_0();
    }

    public function initFields_HtmlInputData() {
        $this->TEXT = 'text';
        $this->RADIO = 'radio';
        $this->CHECKBOX = 'checkbox';
        $this->HIDDEN = 'hidden';
        $this->IMAGE = 'image';
        $this->PASSWORD = 'password';
        $this->RESET = 'reset';
        $this->SUBMIT = 'submit';
        $this->TYPES = \JR::arr([$this->TEXT, $this->RADIO, $this->CHECKBOX, $this->HIDDEN, $this->IMAGE, $this->PASSWORD, $this->RADIO, $this->RESET, $this->SUBMIT]);
        return $this;
    }

    public function jinit_HtmlInputData_0() {
        $this->jinit_Object_0();
        $this->initFields_HtmlInputData();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\logic\visual\dhtml\html\input\HtmlInputData::jclinit();

