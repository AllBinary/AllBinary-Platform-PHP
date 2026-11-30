<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\configuration;

class SaveGameForm extends \org\allbinary\graphics\displayable\screen\CommandForm {
    public $meUtil = null;
    public static $jci_SaveGameForm = false;
    public static $FORM = null;

    public static function jclinit() {
        if (self::$jci_SaveGameForm) {
            return;
        }
        self::$jci_SaveGameForm = true;
        self::$FORM = \org\allbinary\graphics\displayable\screen\CommandForm::getNullCommandForm_0();
    }

    public function initFields_SaveGameForm() {
        $this->meUtil = \org\allbinary\MIDPUtil::getInstance_0();
        return $this;
    }
    public static function createForm_4($commandListener, $title, $backgrounBasicColor, $foregroundBasicColor) {
        self::$FORM = (new \org\allbinary\game\configuration\SaveGameForm())->jinit_SaveGameForm_4($commandListener, $title, $backgrounBasicColor, $foregroundBasicColor);
        return self::$FORM;
    }
    public static function getInstance_0() {
        return self::$FORM;
    }
    public function jinit_SaveGameForm_4($commandListener, $title, $backgrounBasicColor, $foregroundBasicColor) {
        $this->jinit_CommandForm_4($commandListener, $title, $backgrounBasicColor, $foregroundBasicColor);
        $this->initFields_SaveGameForm();
        $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->CONSTRUCTOR);
        $timeString = \java\lang\Long::toString_1(\org\allbinary\logic\ABSystemWrapper::getInstance_0()->currentTimeMillis_0());
        $this->meUtil->appendItem_2($this, (new \javax\microedition\lcdui\TextField())->jinit_TextField_4('Name: ', $timeString, 30, \javax\microedition\lcdui\TextField::$ANY));
        $this->initCommands_1($commandListener);
        return $this;
    }
    public function initCommands_1($cmdListener) {
        $gameCommandsFactory = \org\allbinary\game\commands\GameCommandsFactory::getInstance_0();
        $this->removeAllCommands_0();
        $this->addCommand_1($gameCommandsFactory->SAVE);
        $this->addCommand_1($gameCommandsFactory->CLOSE_AND_SHOW_GAME_CANVAS);
        $this->setCommandListener_1($cmdListener);
    }
}

\org\allbinary\game\configuration\SaveGameForm::jclinit();

