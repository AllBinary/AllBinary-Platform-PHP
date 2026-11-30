<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\form;

class FormTypeFactory extends \java\lang\Object_ {
    public $UNK = null;
    public $NULL_FORM_TYPE = null;
    public $TEMP_HORIZONTAL_FORM = null;
    public $HORIZONTAL_FORM = null;
    public $VERTICAL_CENTER_FORM = null;
    public static $jci_FormTypeFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_FormTypeFactory) {
            return;
        }
        self::$jci_FormTypeFactory = true;
        self::$instance = (new \org\allbinary\graphics\form\FormTypeFactory())->jinit_FormTypeFactory_0();
    }

    public function initFields_FormTypeFactory() {
        $this->UNK = 'Unknown FormType';
        $this->NULL_FORM_TYPE = (new \org\allbinary\graphics\form\FormType())->jinit_FormType_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->NULL_STRING);
        $this->TEMP_HORIZONTAL_FORM = (new \org\allbinary\graphics\form\FormType())->jinit_FormType_1('TempHorizontal');
        $this->HORIZONTAL_FORM = (new \org\allbinary\graphics\form\FormType())->jinit_FormType_1('Horizontal');
        $this->VERTICAL_CENTER_FORM = (new \org\allbinary\graphics\form\FormType())->jinit_FormType_1('Vertical');
        return $this;
    }

    public function jinit_FormTypeFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_FormTypeFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function getFormType_0() {
        $displayInfo = \org\allbinary\graphics\displayable\DisplayInfoSingleton::getInstance_0();
        $formType = null;
        if ($displayInfo->isPortrait_0()) {
            $formType = $this->VERTICAL_CENTER_FORM;
        } else {
            $formType = $this->HORIZONTAL_FORM;
        }
        return $formType;
    }
}

\org\allbinary\graphics\form\FormTypeFactory::jclinit();

