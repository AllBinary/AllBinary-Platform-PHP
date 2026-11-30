<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\configuration;

class GameDifficultyOptions extends \org\allbinary\graphics\displayable\screen\CommandForm {
    public $meUtil = null;
    public $list = null;
    public static $jci_GameDifficultyOptions = false;

    public static function jclinit() {
        if (self::$jci_GameDifficultyOptions) {
            return;
        }
        self::$jci_GameDifficultyOptions = true;
    }

    public function initFields_GameDifficultyOptions() {
        $this->meUtil = \org\allbinary\MIDPUtil::getInstance_0();
        return $this;
    }
    public function jinit_GameDifficultyOptions_5($commandListener, $title, $list, $backgrounBasicColor, $foregroundBasicColor) {
        $this->jinit_CommandForm_4($commandListener, $title, $backgrounBasicColor, $foregroundBasicColor);
        $this->initFields_GameDifficultyOptions();
        $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->CONSTRUCTOR);
        $this->list = $list;
        $this->update_0();
        $this->initCommands_1($commandListener);
        $gameDifficultyFactory = \org\allbinary\game\configuration\persistance\GameDifficultyFactory::getInstance_0();
        $this->setSelectedId_1($gameDifficultyFactory->getLevel_0());
        return $this;
    }
    public function open_0() {
        parent::open_0();
    }
    public function close_0() {
        parent::close_0();
        $this->save_0();
    }
    public function save_0() {
        $gameDifficultyFactory = \org\allbinary\game\configuration\persistance\GameDifficultyFactory::getInstance_0();
        $gameDifficultyFactory->setLevel_1($this->getSelectedId_0());
    }
    public function initCommands_1($cmdListener) {
        $gameCommandsFactory = \org\allbinary\game\commands\GameCommandsFactory::getInstance_0();
        $this->removeAllCommands_0();
        $this->addCommand_1($gameCommandsFactory->CLOSE_AND_SHOW_GAME_CANVAS);
        $this->setCommandListener_1($cmdListener);
    }
    public function update_0() {
        $this->deleteAll_0();
        $this->add_3($this->list, 'Difficulty', \javax\microedition\lcdui\Choice_jstatics::$EXCLUSIVE);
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
        $METHOD_NAME = 'addChoiceGroup';
        $NAME = 'Adding Choice: ';
        $choiceGroup = (new \javax\microedition\lcdui\ChoiceGroup())->jinit_ChoiceGroup_4($name, $option, \org\allbinary\logic\string\StringUtil::getInstance_0()->getArrayInstance_0(), \javax\microedition\lcdui\NullImage::$NULL_IMAGE_ARRAY);
        $size = $list->size_0();
        $anyType = null;
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $anyType = $list->objectArray[$index];
            $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($NAME)->append_1(\JV::toString_0($anyType))->toString_0(), $this, $METHOD_NAME);
            $choiceGroup->append_2(\JV::toString_0($anyType), \javax\microedition\lcdui\NullImage::$NULL_IMAGE);
        }
        return $choiceGroup;
    }
    public function setSelectedId_1($id) {
        $choiceGroup = $this->get_1(0);
        $choiceGroup->setSelectedIndex_2($id, true);
    }
    public function getSelectedId_0() {
        $choiceGroup = $this->get_1(0);
        return $choiceGroup->getSelectedIndex_0();
    }
    public function getSelectedText_0() {
        $choiceGroup = $this->get_1(0);
        $value = \JV::intValue_0(\java\lang\Integer::valueOf_1($choiceGroup->getString_1($choiceGroup->getSelectedIndex_0())));
        return $value;
    }
}

\org\allbinary\game\configuration\GameDifficultyOptions::jclinit();

