<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\configuration\feature;

class MainFeatureFactory extends \java\lang\Object_ {
    public $FULL_SCREEN = null;
    public $TITLE_BAR = null;
    public $STATIC = null;
    public $LOAD_ONDEMAND = null;
    public $LOAD_ALL = null;
    public static $jci_MainFeatureFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_MainFeatureFactory) {
            return;
        }
        self::$jci_MainFeatureFactory = true;
        self::$instance = (new \org\allbinary\game\configuration\feature\MainFeatureFactory())->jinit_MainFeatureFactory_0();
    }

    public function initFields_MainFeatureFactory() {
        $this->FULL_SCREEN = (new \org\allbinary\game\configuration\feature\Feature())->jinit_Feature_1('Full Screen');
        $this->TITLE_BAR = (new \org\allbinary\game\configuration\feature\Feature())->jinit_Feature_1('Title Bar');
        $this->STATIC = (new \org\allbinary\game\configuration\feature\Feature())->jinit_Feature_1('Static Dependent Feature');
        $this->LOAD_ONDEMAND = (new \org\allbinary\game\configuration\feature\Feature())->jinit_Feature_1('Load OnDemand');
        $this->LOAD_ALL = (new \org\allbinary\game\configuration\feature\Feature())->jinit_Feature_1('Load All');
        return $this;
    }

    public function jinit_MainFeatureFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_MainFeatureFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\game\configuration\feature\MainFeatureFactory::jclinit();

