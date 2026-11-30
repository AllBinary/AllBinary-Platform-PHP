<?php
// Generated Code Do Not Modify
namespace org\allbinary\android\input\motion\button;

class TouchButtonAndroidResources extends \org\allbinary\init\Init {
    public static $jci_TouchButtonAndroidResources = false;

    public static function jclinit() {
        if (self::$jci_TouchButtonAndroidResources) {
            return;
        }
        self::$jci_TouchButtonAndroidResources = true;
    }

    public function initFields_TouchButtonAndroidResources() {
        return $this;
    }

    public function jinit_TouchButtonAndroidResources_0() {
        $this->jinit_Init_0();
        $this->initFields_TouchButtonAndroidResources();
        return $this;
    }
    public function init_0() {
        $resourceUtil = \org\allbinary\data\resource\ResourceUtil::getInstance_0();
        $androidResources = \org\allbinary\AndroidResources::getInstance_0();
        $RESOURCE_STRING_ARRAY = \JR::arr([\org\allbinary\input\motion\button\TouchButtonBlankResource::getInstance_0(), \org\allbinary\input\motion\button\TouchButtonGenericActionResource::getInstance_0(), \org\allbinary\input\motion\button\TouchButtonStartResource::getInstance_0(), \org\allbinary\input\motion\button\TouchButtonUpResource::getInstance_0(), \org\allbinary\input\motion\button\TouchButtonDownResource::getInstance_0(), \org\allbinary\input\motion\button\TouchButtonTurnLeftResource::getInstance_0(), \org\allbinary\input\motion\button\TouchButtonTurnRightResource::getInstance_0(), \org\allbinary\input\motion\button\TouchButtonStrafeLeftResource::getInstance_0(), \org\allbinary\input\motion\button\TouchButtonStrafeRightResource::getInstance_0()]);
        $RESOURCE_ARRAY = \JR::newArray(\count($RESOURCE_STRING_ARRAY), 0);
        if ((\org\allbinary\input\motion\button\CommonButtons::getInstance_0()->STANDARD_BUTTON_SIZE == 128)) {
            $RESOURCE_ARRAY[0] = $androidResources->raw->touch_button_128_by_128;
            $RESOURCE_ARRAY[1] = $androidResources->raw->touch_button_generic_action_128_by_128;
            $RESOURCE_ARRAY[2] = $androidResources->raw->touch_button_start_128_by_128;
            $RESOURCE_ARRAY[3] = $androidResources->raw->touch_button_up_arrow_128_by_128;
            $RESOURCE_ARRAY[4] = $androidResources->raw->touch_button_down_arrow_128_by_128;
            $RESOURCE_ARRAY[5] = $androidResources->raw->touch_button_turn_left_arrow_128_by_128;
            $RESOURCE_ARRAY[6] = $androidResources->raw->touch_button_turn_right_arrow_128_by_128;
            $RESOURCE_ARRAY[7] = $androidResources->raw->touch_button_strafe_left_arrow_128_by_128;
            $RESOURCE_ARRAY[8] = $androidResources->raw->touch_button_strafe_right_arrow_128_by_128;
            if (\org\allbinary\logic\system\os\OperatingSystemFactory::getInstance_0()->getOperatingSystemInstance_0()->isOverScan_0()) {
                $resourceUtil->addResource_2($RESOURCE_STRING_ARRAY[2]->HINT, \java\lang\Integer::valueOf_1($androidResources->raw->ouya_o));
            }
        } else {
            $RESOURCE_ARRAY[0] = $androidResources->raw->touch_button_64_by_64;
            $RESOURCE_ARRAY[1] = $androidResources->raw->touch_button_generic_action_64_by_64;
            $RESOURCE_ARRAY[2] = $androidResources->raw->touch_button_start_64_by_64;
            $RESOURCE_ARRAY[3] = $androidResources->raw->touch_button_up_arrow_64_by_64;
            $RESOURCE_ARRAY[4] = $androidResources->raw->touch_button_down_arrow_64_by_64;
            $RESOURCE_ARRAY[5] = $androidResources->raw->touch_button_turn_left_arrow_64_by_64;
            $RESOURCE_ARRAY[6] = $androidResources->raw->touch_button_turn_right_arrow_64_by_64;
            $RESOURCE_ARRAY[7] = $androidResources->raw->touch_button_strafe_left_arrow_64_by_64;
            $RESOURCE_ARRAY[8] = $androidResources->raw->touch_button_strafe_right_arrow_64_by_64;
        }
        $index = 0;
        for (; ($index < \count($RESOURCE_ARRAY)); $index = \JR::i32($index + 1)) {
            $resourceUtil->addResource_2($RESOURCE_STRING_ARRAY[$index]->RESOURCE, \java\lang\Integer::valueOf_1($RESOURCE_ARRAY[$index]));
        }
    }
}

\org\allbinary\android\input\motion\button\TouchButtonAndroidResources::jclinit();

