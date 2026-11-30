<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\button;

class TouchScreenTypeFactory extends \java\lang\Object_ {
    public static $jci_TouchScreenTypeFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_TouchScreenTypeFactory) {
            return;
        }
        self::$jci_TouchScreenTypeFactory = true;
        self::$instance = (new \org\allbinary\input\motion\button\TouchScreenTypeFactory())->jinit_TouchScreenTypeFactory_0();
    }

    public function initFields_TouchScreenTypeFactory() {
        return $this;
    }

    public function jinit_TouchScreenTypeFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_TouchScreenTypeFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function update_1($activity) {
        $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $touchScreenFactory = \org\allbinary\input\motion\button\TouchScreenFactory::getInstance_0();
        $touchScreenTypesFactory = \org\allbinary\input\motion\button\TouchScreenTypesFactory::getInstance_0();
        $configuration = $activity->getResources_0()->getConfiguration_0();
        $touchScreen = $configuration->touchscreen;
        if (($touchScreen == \android\content\res\Configuration::$TOUCHSCREEN_FINGER)) {
            $touchScreenFactory->setTouchScreenType_1($touchScreenTypesFactory->FINGER);
            if ((!$touchScreenFactory->isTouch_0())) {
                \org\allbinary\logic\communication\log\PreLogUtil::put_3('Not Really Exception: This indicates that a touch screen does exist but is not API8 so we will try it', $this, $commonStrings->PROCESS);
                $touchScreenFactory->setTouch_1(true);
            }
        } else if (($touchScreen == \android\content\res\Configuration::$TOUCHSCREEN_STYLUS)) {
            $touchScreenFactory->setTouchScreenType_1($touchScreenTypesFactory->STYLUS);
            if ((!$touchScreenFactory->isTouch_0())) {
                \org\allbinary\logic\communication\log\PreLogUtil::put_3('Not Really Exception: This indicates that a touch screen does exist but is not API8 so we will try it', $this, $commonStrings->PROCESS);
                $touchScreenFactory->setTouch_1(true);
            }
        } else if (($touchScreen == \android\content\res\Configuration::$TOUCHSCREEN_NOTOUCH)) {
            $touchScreenFactory->setTouchScreenType_1($touchScreenTypesFactory->NOTOUCH);
        } else if (($touchScreen == \android\content\res\Configuration::$TOUCHSCREEN_UNDEFINED)) {
            $touchScreenFactory->setTouchScreenType_1($touchScreenTypesFactory->UNDEFINED);
        }
    }
}

\org\allbinary\input\motion\button\TouchScreenTypeFactory::jclinit();

