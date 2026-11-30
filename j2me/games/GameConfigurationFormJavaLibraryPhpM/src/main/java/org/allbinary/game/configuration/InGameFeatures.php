<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\configuration;

class InGameFeatures extends \org\allbinary\init\Init {
    public static $jci_InGameFeatures = false;

    public static function jclinit() {
        if (self::$jci_InGameFeatures) {
            return;
        }
        self::$jci_InGameFeatures = true;
    }

    public function initFields_InGameFeatures() {
        return $this;
    }

    public function jinit_InGameFeatures_0() {
        $this->jinit_Init_0();
        $this->initFields_InGameFeatures();
        return $this;
    }
    public function init_0() {
        $LABEL = 'Screen Buttons';
        $orientationData = \org\allbinary\input\gyro\OrientationData::getInstance_0();
        $exclusiveOrientationSensorVector = \org\allbinary\game\configuration\feature\GameFeatureChoiceGroups::getExclusiveInstance_0()->get_0()->get_1($orientationData->ORIENTATION_SENSOR_INPUT);
        $inGameFeatureChoiceGroups = \org\allbinary\game\configuration\feature\InGameFeatureChoiceGroups::getExclusiveInstance_0();
        if (($exclusiveOrientationSensorVector !== null)) {
            $inGameExclusiveOrientationSensorVectorCanBeNull = $inGameFeatureChoiceGroups->get_0()->get_1($orientationData->ORIENTATION_SENSOR_INPUT);
            if (($inGameExclusiveOrientationSensorVectorCanBeNull === null)) {
                $this->addToInGameMenu_0();
            } else {
                $inGameExclusiveOrientationSensorVector = $inGameExclusiveOrientationSensorVectorCanBeNull;
                if (($inGameExclusiveOrientationSensorVector->size_0() == 0)) {
                    $this->addToInGameMenu_0();
                }
            }
        }
        $features = \org\allbinary\game\configuration\feature\Features::getInstance_0();
        if ((($features->isFeature_1(\org\allbinary\game\configuration\feature\TouchFeatureFactory::getInstance_0()->SHOW_SCREEN_BUTTONS) || $features->isFeature_1(\org\allbinary\game\configuration\feature\TouchFeatureFactory::getInstance_0()->AUTO_HIDE_SHOW_SCREEN_BUTTONS)) || $features->isFeature_1(\org\allbinary\game\configuration\feature\TouchFeatureFactory::getInstance_0()->HIDE_SCREEN_BUTTONS))) {
            $exclusiveScreenButtonsVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
            $touchFeatureFactory = \org\allbinary\game\configuration\feature\TouchFeatureFactory::getInstance_0();
            $exclusiveScreenButtonsVector->add_1($touchFeatureFactory->AUTO_HIDE_SHOW_SCREEN_BUTTONS);
            $exclusiveScreenButtonsVector->add_1($touchFeatureFactory->SHOW_SCREEN_BUTTONS);
            $exclusiveScreenButtonsVector->add_1($touchFeatureFactory->HIDE_SCREEN_BUTTONS);
            $inGameFeatureChoiceGroups->add_2($LABEL, $exclusiveScreenButtonsVector);
        }
    }
    public function addToInGameMenu_0() {
        $orientationData = \org\allbinary\input\gyro\OrientationData::getInstance_0();
        $inGameExclusiveOrientationSensorVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $inGameExclusiveOrientationSensorVector->add_1(\org\allbinary\game\configuration\feature\SensorFeatureFactory::getInstance_0()->ORIENTATION_SENSORS);
        $inGameExclusiveOrientationSensorVector->add_1(\org\allbinary\game\configuration\feature\SensorFeatureFactory::getInstance_0()->NO_ORIENTATION);
        \org\allbinary\game\configuration\feature\InGameFeatureChoiceGroups::getExclusiveInstance_0()->add_2($orientationData->ORIENTATION_SENSOR_INPUT, $inGameExclusiveOrientationSensorVector);
    }
    public function isAny_0() {
        $features = \org\allbinary\game\configuration\feature\Features::getInstance_0();
        $touchFeatureFactory = \org\allbinary\game\configuration\feature\TouchFeatureFactory::getInstance_0();
        if ((($features->isFeature_1($touchFeatureFactory->SHOW_SCREEN_BUTTONS) || $features->isFeature_1($touchFeatureFactory->AUTO_HIDE_SHOW_SCREEN_BUTTONS)) || $features->isFeature_1($touchFeatureFactory->HIDE_SCREEN_BUTTONS))) {
            return true;
        }
        $exclusiveOrientationSensorVector = \org\allbinary\game\configuration\feature\GameFeatureChoiceGroups::getExclusiveInstance_0()->get_0()->get_1(\org\allbinary\input\gyro\OrientationData::getInstance_0()->ORIENTATION_SENSOR_INPUT);
        if (($exclusiveOrientationSensorVector !== null)) {
            return true;
        }
        return false;
    }
}

\org\allbinary\game\configuration\InGameFeatures::jclinit();

