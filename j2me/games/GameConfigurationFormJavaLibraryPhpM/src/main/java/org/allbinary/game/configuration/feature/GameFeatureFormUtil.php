<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\configuration\feature;

class GameFeatureFormUtil extends \java\lang\Object_ {
    public $logUtil = null;
    public $meUtil = null;
    public static $jci_GameFeatureFormUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_GameFeatureFormUtil) {
            return;
        }
        self::$jci_GameFeatureFormUtil = true;
        self::$instance = (new \org\allbinary\game\configuration\feature\GameFeatureFormUtil())->jinit_GameFeatureFormUtil_0();
    }

    public function initFields_GameFeatureFormUtil() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->meUtil = \org\allbinary\MIDPUtil::getInstance_0();
        return $this;
    }

    public function jinit_GameFeatureFormUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_GameFeatureFormUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function getChoiceGroup_3($hashtable, $name, $option) {
        $stringMaker = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $choiceGroup = (new \javax\microedition\lcdui\ChoiceGroup())->jinit_ChoiceGroup_4($name, $option, \org\allbinary\logic\string\StringUtil::getInstance_0()->getArrayInstance_0(), \javax\microedition\lcdui\NullImage::$NULL_IMAGE_ARRAY);
        $list = $hashtable->get_1($name);
        $features = \org\allbinary\game\configuration\feature\Features::getInstance_0();
        $ADD_CHOICE = ': Adding Choice: ';
        $GET_CHOICE_GROUP = 'getChoiceGroup';
        $size = $list->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $gameFeature = $list->objectArray[$index];
            $stringMaker->delete_2(0, $stringMaker->length_0());
            $this->logUtil->putF_3($stringMaker->append_1($name)->append_1($ADD_CHOICE)->append_1($gameFeature->toString_0())->toString_0(), $this, $GET_CHOICE_GROUP);
            $choiceGroup->append_2($gameFeature->toString_0(), \javax\microedition\lcdui\NullImage::$NULL_IMAGE);
            if ($features->isFeature_1($gameFeature)) {
                $choiceGroup->setSelectedIndex_2($index, true);
            }
        }
        return $choiceGroup;
    }
    public function addChoiceGroup_3($form, $hashtable, $option) {
        $stringMaker = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $ADDING_CHOICE_GROUP = 'Adding Choice Group: ';
        $ADD_CHOICE_GROUP = 'addChoiceGroup';
        $size = $hashtable->size_0();
        $objectArray = \org\allbinary\util\HashtableUtil::getInstance_0()->getKeysAsArray_1($hashtable);
        $name = null;
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $name = $objectArray[$index];
            $stringMaker->delete_2(0, $stringMaker->length_0());
            $this->logUtil->putF_3($stringMaker->append_1($ADDING_CHOICE_GROUP)->append_1($name)->toString_0(), $this, $ADD_CHOICE_GROUP);
            $this->meUtil->appendItem_2($form, $this->getChoiceGroup_3($hashtable, $name, $option));
        }
    }
    public function setDefault_1($form) {
        $size = $form->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $item = $form->get_1($index);
            if (($item instanceof \org\allbinary\game\configuration\GameConfigurationGauge)) {
                \org\allbinary\game\configuration\GameConfigurationUtil::getInstance_0()->setDefault_1($item);
            } else if (($item instanceof \javax\microedition\lcdui\ChoiceGroup)) {
                \org\allbinary\game\configuration\feature\GameFeatureUtil::getInstance_0()->setDefault_1($item);
            }
        }
    }
}

\org\allbinary\game\configuration\feature\GameFeatureFormUtil::jclinit();

