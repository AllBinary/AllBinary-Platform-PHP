<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\configuration\feature;

class InputFeatureFactory extends \java\lang\Object_ {
    public $REMOVE_DUPLICATE_KEY_PRESSES = null;
    public $INPUT_MAPPING = null;
    public $MULTI_KEY_PRESS = null;
    public $SINGLE_KEY_REPEAT_PRESS = null;
    public $SINGLE_KEY_PRESS = null;
    public static $jci_InputFeatureFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_InputFeatureFactory) {
            return;
        }
        self::$jci_InputFeatureFactory = true;
        self::$instance = (new \org\allbinary\game\configuration\feature\InputFeatureFactory())->jinit_InputFeatureFactory_0();
    }

    public function initFields_InputFeatureFactory() {
        $this->REMOVE_DUPLICATE_KEY_PRESSES = (new \org\allbinary\game\configuration\feature\InputFeature())->jinit_InputFeature_1('Remove Duplicate Key Presses');
        $this->INPUT_MAPPING = (new \org\allbinary\game\configuration\feature\InputFeature())->jinit_InputFeature_1('Input Mapping');
        $this->MULTI_KEY_PRESS = (new \org\allbinary\game\configuration\feature\InputFeature())->jinit_InputFeature_1('Multi Key Press');
        $this->SINGLE_KEY_REPEAT_PRESS = (new \org\allbinary\game\configuration\feature\InputFeature())->jinit_InputFeature_1('Single Key Repeat Press');
        $this->SINGLE_KEY_PRESS = (new \org\allbinary\game\configuration\feature\InputFeature())->jinit_InputFeature_1('Single Key Press');
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_InputFeatureFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_InputFeatureFactory();
        return $this;
    }
    public function isSingleKeyProcessing_0() {
        $features = \org\allbinary\game\configuration\feature\Features::getInstance_0();
        if (($features->isFeature_1($this->SINGLE_KEY_REPEAT_PRESS) || $features->isFeature_1($this->SINGLE_KEY_PRESS))) {
            return true;
        } else {
            return false;
        }
    }
}

\org\allbinary\game\configuration\feature\InputFeatureFactory::jclinit();

