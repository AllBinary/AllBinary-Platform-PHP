<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\configuration;

class InGameOptionsForm extends \org\allbinary\graphics\displayable\screen\CommandForm {
    public static $jci_InGameOptionsForm = false;
    public static $DISPLAY = null;
    public static $SAVE = null;
    public static $DEFAULT = null;

    public static function jclinit() {
        if (self::$jci_InGameOptionsForm) {
            return;
        }
        self::$jci_InGameOptionsForm = true;
        self::$DISPLAY = (new \javax\microedition\lcdui\Command())->jinit_Command_4('Options In Game', \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \javax\microedition\lcdui\Command::$SCREEN, 1);
        self::$SAVE = (new \javax\microedition\lcdui\Command())->jinit_Command_4('Save', \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \javax\microedition\lcdui\Command::$SCREEN, 1);
        self::$DEFAULT = (new \javax\microedition\lcdui\Command())->jinit_Command_4('Default', \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \javax\microedition\lcdui\Command::$SCREEN, 1);
    }

    public function initFields_InGameOptionsForm() {
        return $this;
    }
    public function jinit_InGameOptionsForm_4($commandListener, $title, $backgrounBasicColor, $foregroundBasicColor) {
        $this->jinit_CommandForm_4($commandListener, $title, $backgrounBasicColor, $foregroundBasicColor);
        $this->initFields_InGameOptionsForm();
        $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->CONSTRUCTOR);
        $gameFeatureFormUtil = \org\allbinary\game\configuration\feature\GameFeatureFormUtil::getInstance_0();
        $gameFeatureFormUtil->addChoiceGroup_3($this, \org\allbinary\game\configuration\feature\InGameFeatureChoiceGroups::getExclusiveInstance_0()->get_0(), \javax\microedition\lcdui\Choice_jstatics::$EXCLUSIVE);
        $gameFeatureFormUtil->addChoiceGroup_3($this, \org\allbinary\game\configuration\feature\InGameFeatureChoiceGroups::getMultipleInstance_0()->get_0(), \javax\microedition\lcdui\Choice_jstatics::$MULTIPLE);
        $this->initCommands_1($commandListener);
        return $this;
    }
    public function initCommands_1($cmdListener) {
        $this->removeAllCommands_0();
        $this->addCommand_1(\org\allbinary\game\commands\GameCommandsFactory::getInstance_0()->CLOSE_AND_SHOW_GAME_CANVAS);
        $this->addCommand_1(self::$DEFAULT);
        $this->setCommandListener_1($cmdListener);
    }
}

\org\allbinary\game\configuration\InGameOptionsForm::jclinit();

