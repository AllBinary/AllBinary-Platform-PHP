<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\score\displayable;

class HighScoreTextBox extends \org\allbinary\graphics\form\item\CustomTextBox {
    public $virtualKeyboardEventHandler = null;
    public $highScoreUtil = null;
    public $pleaseWait = null;
    public $paintable = null;
    public $submitted = false;
    public static $jci_HighScoreTextBox = false;

    public static function jclinit() {
        if (self::$jci_HighScoreTextBox) {
            return;
        }
        self::$jci_HighScoreTextBox = true;
    }

    public function initFields_HighScoreTextBox() {
        $this->virtualKeyboardEventHandler = \org\allbinary\input\event\VirtualKeyboardEventHandler::getInstance_0();
        $this->pleaseWait = (new \org\allbinary\graphics\paint\SimpleTextPaintable())->jinit_SimpleTextPaintable_2($this->commonStrings->PLEASE_WAIT, \org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->WHITE);
        $this->paintable = \org\allbinary\graphics\paint\NullPaintable::getInstance_0();
        $this->submitted = false;
        return $this;
    }
    public function jinit_HighScoreTextBox_9($highScoresFactoryInterface, $highScoresHelper, $abeClientInformation, $gameInfo, $cmdListener, $name, $highScore, $backgrounBasicColor, $foregroundBasicColor) {
        $this->jinit_CustomTextBox_8($cmdListener, 'New High Score Enter Name:', $name, 12, \javax\microedition\lcdui\TextField::$ANY, \javax\microedition\lcdui\Font::getDefaultFont_0(), $backgrounBasicColor, $foregroundBasicColor);
        $this->initFields_HighScoreTextBox();
        $this->highScoreUtil = (new \org\allbinary\game\score\displayable\HighScoreUtil())->jinit_HighScoreUtil_7($highScoresFactoryInterface, $highScoresHelper, $abeClientInformation, $gameInfo, $cmdListener, $name, $highScore);
        $operatingSystemInterface = \org\allbinary\logic\system\os\OperatingSystemFactory::getInstance_0()->getOperatingSystemInstance_0();
        if ($operatingSystemInterface->isOverScan_0()) {
            $username = \org\allbinary\logic\system\security\licensing\InApplicationPurchaseFactory::getInstance_0()->getUserName_0();
            $this->getTextFieldItem_0()->setString_1($username);
        }
        return $this;
    }
    public function initCommands_1($cmdListener) {
        $this->removeAllCommands_0();
        \org\allbinary\PostGameCommandFactory::getInstance_0()->addCommands_1($this);
        $this->addCommand_1(\org\allbinary\game\score\displayable\HighScoreUtil::$SUBMIT_TEXTBOX_COMMAND);
        $this->setCommandListener_1($cmdListener);
    }
    public function open_0() {
        $this->virtualKeyboardEventHandler->open_0();
        $this->paintable = \org\allbinary\graphics\paint\NullPaintable::getInstance_0();
        parent::open_0();
    }
    public function close_0() {
        $this->virtualKeyboardEventHandler->close_0();
        $this->paintable = $this->pleaseWait;
        $this->repaintBehavior->onChangeRepaint_1($this);
        parent::close_0();
        $this->removeCommand_1(\org\allbinary\game\score\displayable\HighScoreUtil::$SUBMIT_TEXTBOX_COMMAND);
        $this->update_0();
        if ($this->submitted) {
            $this->highScoreUtil->saveHighScore_0();
        } else {
        }
        $this->paintable = \org\allbinary\graphics\paint\NullPaintable::getInstance_0();
        $this->repaintBehavior->onChangeRepaint_1($this);
    }
    public function update_0() {
        $name = $this->getTextFieldItem_0()->getString_0();
        $this->highScoreUtil->update_1($name);
        parent::update_0();
    }
    public function paint_1($graphics) {
        parent::paint_1($graphics);
        $this->paintable->paint_1($graphics);
    }
    public function saveHighScore_0() {
        $this->highScoreUtil->saveHighScore_0();
    }
    public function submit_0() {
        $this->highScoreUtil->submit_1($this);
    }
}

\org\allbinary\game\score\displayable\HighScoreTextBox::jclinit();

