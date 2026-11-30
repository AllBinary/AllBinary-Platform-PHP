<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\configuration;

class LoadGameForm extends \org\allbinary\graphics\displayable\screen\CommandForm {
    public $meUtil = null;
    public $areChoices = false;
    public static $jci_LoadGameForm = false;

    public static function jclinit() {
        if (self::$jci_LoadGameForm) {
            return;
        }
        self::$jci_LoadGameForm = true;
    }

    public function initFields_LoadGameForm() {
        $this->meUtil = \org\allbinary\MIDPUtil::getInstance_0();
        return $this;
    }
    public function jinit_LoadGameForm_4($commandListener, $title, $backgrounBasicColor, $foregroundBasicColor) {
        $this->jinit_CommandForm_4($commandListener, $title, $backgrounBasicColor, $foregroundBasicColor);
        $this->initFields_LoadGameForm();
        $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->CONSTRUCTOR);
        $this->update_0();
        $this->initCommands_1($commandListener);
        return $this;
    }
    public function initCommands_1($cmdListener) {
        $gameCommandsFactory = \org\allbinary\game\commands\GameCommandsFactory::getInstance_0();
        $this->removeAllCommands_0();
        $this->addCommand_1($gameCommandsFactory->LOAD_FILE);
        $this->addCommand_1($gameCommandsFactory->DELETE_FILE);
        $this->addCommand_1($gameCommandsFactory->CLOSE_AND_SHOW_GAME_CANVAS);
        $this->setCommandListener_1($cmdListener);
    }
    public function update_0() {
        $list = \org\allbinary\game\configuration\persistance\GamePersistanceSingleton::getInstance_0()->getIds_0();
        $this->deleteAll_0();
        if (($list->size_0() > 0)) {
            $this->add_3($list, 'Select A Saved Game', \javax\microedition\lcdui\Choice_jstatics::$EXCLUSIVE);
            $this->areChoices = true;
        } else {
            $this->meUtil->appendItem_2($this, (new \javax\microedition\lcdui\StringItem())->jinit_StringItem_3('No Saved Games', \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \javax\microedition\lcdui\Item::$PLAIN));
            $this->areChoices = false;
        }
        parent::update_0();
    }
    public function add_3($list, $name, $option) {
        $choiceGroup = $this->getChoiceGroup_3($list, $name, $option);
        if (($list->size_0() > 0)) {
            $choiceGroup->setSelectedIndex_2(0, true);
        }
        $this->meUtil->appendItem_2($this, $choiceGroup);
    }
    public function getChoiceGroup_3($list, $name, $option) {
        $METHOD_NAME = 'getChoiceGroup';
        $ADDING_CHOICE = 'Adding Choice: ';
        $choiceGroup = (new \javax\microedition\lcdui\ChoiceGroup())->jinit_ChoiceGroup_4($name, $option, \org\allbinary\logic\string\StringUtil::getInstance_0()->getArrayInstance_0(), \javax\microedition\lcdui\NullImage::$NULL_IMAGE_ARRAY);
        $size = $list->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $anyType = $list->objectArray[$index];
            $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($ADDING_CHOICE)->append_1(\JV::toString_0($anyType))->toString_0(), $this, $METHOD_NAME);
            $choiceGroup->append_2(\JV::toString_0($anyType), \javax\microedition\lcdui\NullImage::$NULL_IMAGE);
        }
        return $choiceGroup;
    }
    public function getSelectedId_0() {
        if ($this->areChoices) {
            $choiceGroup = $this->get_1(0);
            return $choiceGroup->getSelectedIndex_0();
        } else {
            return -1;
        }
    }
    public function getSelectedText_0() {
        if ($this->areChoices) {
            $choiceGroup = $this->get_1(0);
            $value = \JV::intValue_0(\java\lang\Integer::valueOf_1($choiceGroup->getString_1($choiceGroup->getSelectedIndex_0())));
            return $value;
        } else {
            return -1;
        }
    }
}

\org\allbinary\game\configuration\LoadGameForm::jclinit();

