<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\configuration\feature;

class TouchFeatureFactory extends \java\lang\Object_ {
    public $TOUCH_ENABLED = null;
    public $SHOW_SCREEN_BUTTONS = null;
    public $AUTO_HIDE_SHOW_SCREEN_BUTTONS = null;
    public $HIDE_SCREEN_BUTTONS = null;
    public static $jci_TouchFeatureFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_TouchFeatureFactory) {
            return;
        }
        self::$jci_TouchFeatureFactory = true;
        self::$instance = (new \org\allbinary\game\configuration\feature\TouchFeatureFactory())->jinit_TouchFeatureFactory_0();
    }

    public function initFields_TouchFeatureFactory() {
        $this->TOUCH_ENABLED = (new \org\allbinary\game\configuration\feature\TouchFeature())->jinit_TouchFeature_1('Touch Enabled');
        $this->SHOW_SCREEN_BUTTONS = (new \org\allbinary\game\configuration\feature\TouchFeature())->jinit_TouchFeature_1('Show');
        $this->AUTO_HIDE_SHOW_SCREEN_BUTTONS = (new \org\allbinary\game\configuration\feature\TouchFeature())->jinit_TouchFeature_1('Auto Hide (One Level)');
        $this->HIDE_SCREEN_BUTTONS = (new \org\allbinary\game\configuration\feature\TouchFeature())->jinit_TouchFeature_1('Hide');
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_TouchFeatureFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_TouchFeatureFactory();
        return $this;
    }
}

\org\allbinary\game\configuration\feature\TouchFeatureFactory::jclinit();

