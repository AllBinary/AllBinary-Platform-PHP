<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\displayable;

class MyCanvas extends \javax\microedition\lcdui\Canvas implements \org\allbinary\graphics\displayable\DisplayableInterface, \org\allbinary\graphics\displayable\command\MyCommandInterface {
    public $logUtil = null;
    public $commonStrings = null;
    public $canvasStrings = null;
    public $stringUtil = null;
    public $displayInfo = null;
    public $name = null;
    public $childNameList = null;
    public $commandStack = null;
    public $commandListener = null;
    public $paused = false;
    public $touchME = null;
    public static $jci_MyCanvas = false;

    public static function jclinit() {
        if (self::$jci_MyCanvas) {
            return;
        }
        self::$jci_MyCanvas = true;
    }

    public function initFields_MyCanvas() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->canvasStrings = \org\allbinary\graphics\displayable\CanvasStrings::getInstance_0();
        $this->stringUtil = \org\allbinary\logic\string\StringUtil::getInstance_0();
        $this->displayInfo = \org\allbinary\graphics\displayable\DisplayInfoSingleton::getInstance_0();
        $this->commandListener = \javax\microedition\lcdui\NullCommandListener::$NULL_COMMAND_LISTENER;
        $this->touchME = (new \org\allbinary\input\TouchJ2ME())->jinit_TouchJ2ME_0();
        return $this;
    }
    public function jinit_MyCanvas_2($name, $childNameList) {
        $this->jinit_Canvas_0();
        $this->initFields_MyCanvas();
        $this->logUtil->putF_3($this->commonStrings->CONSTRUCTOR, $this, $this->commonStrings->CONSTRUCTOR);
        $this->displayInfo->update_2($this, $this->canvasStrings->CONSTRUCTOR);
        $this->name = $name;
        $this->childNameList = $childNameList;
        $this->commandStack = \org\allbinary\logic\StdUtil::getInstance_0()->createStack_0();
        return $this;
    }
    public function getWidth_0() {
        return parent::getWidth_0();
    }
    public function getHeight_0() {
        return parent::getHeight_0();
    }
    public function setFullScreenMode_1($mode) {
        parent::setFullScreenMode_1($mode);
        $this->displayInfo->update_2($this, $this->canvasStrings->SET_FULL_SCREEN_MODE);
    }
    public function sizeChanged_2($w, $h) {
        $this->displayInfo->update_2($this, $this->canvasStrings->SIZE_CHANGED);
    }
    public function getCommandStack_0() {
        return $this->commandStack;
    }
    public function isCommand_1($command) {
        return $this->commandStack->contains_1($command);
    }
    public function addCommand_1($command) {
        if ((!$this->commandStack->contains_1($command))) {
            $this->commandStack->push_1($command);
            parent::addCommand_1($command);
        }
    }
    public function removeCommand_1($command) {
        $this->commandStack->removeElement_1($command);
        parent::removeCommand_1($command);
    }
    public function removeAllCommands_0() {
        $size = $this->commandStack->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            parent::removeCommand_1($this->commandStack->pop_0());
        }
    }
    public function setCommandListener_1($l) {
        parent::setCommandListener_1($l);
        $this->commandListener = $l;
    }
    public function getCustomCommandListener_0() {
        return $this->commandListener;
    }
    public function isPaused_0() {
        return $this->paused;
    }
    public function removePauseCommand_0() {
        $this->removeCommand_1(\org\allbinary\graphics\displayable\command\MyCommandsFactory::getInstance_0()->PAUSE_COMMAND);
    }
    public function pause_0() {
        $this->logUtil->putF_3($this->commonStrings->START, $this, $this->canvasStrings->PAUSE);
        $this->removePauseCommand_0();
        $this->addCommand_1(\org\allbinary\graphics\displayable\command\MyCommandsFactory::getInstance_0()->RESUME_COMMAND);
        $this->setPaused_1(true);
    }
    public function unPause_0() {
        $this->logUtil->putF_3($this->commonStrings->START, $this, $this->canvasStrings->UN_PAUSE);
        $this->removeCommand_1(\org\allbinary\graphics\displayable\command\MyCommandsFactory::getInstance_0()->RESUME_COMMAND);
        $this->addCommand_1(\org\allbinary\graphics\displayable\command\MyCommandsFactory::getInstance_0()->PAUSE_COMMAND);
        $this->setPaused_1(false);
    }
    public function process_0() {
        $this->displayInfo->process_0();
    }
    public function paint_1($graphics) {
    }
    public function draw_1_Graphics($graphics) {
    }
    public function hasChild_1($displayable) {
        return $this->childNameList->contains_1($displayable->name);
    }
    public function destroy_0() {
        $this->logUtil->putF_3('Destroyed MyCanvas', $this, 'destroy');
    }
    public function setPaused_1($isPaused) {
        $this->paused = $isPaused;
    }
    public function keyPressedByDevice_2($keyCode, $deviceId) {
    }
    public function keyRepeatedByDevice_2($keyCode, $deviceId) {
    }
    public function keyReleasedByDevice_2($keyCode, $deviceId) {
    }
    public function pointerDragged_2($x, $y) {
        $this->touchME->pointerDragged_2($x, $y);
    }
    public function pointerPressed_2($x, $y) {
        $this->touchME->pointerPressed_2($x, $y);
    }
    public function pointerReleased_2($x, $y) {
        $this->touchME->pointerReleased_2($x, $y);
    }
    public function nextSong_3($nextSongSound, $leftVolume, $rightVolume) {
    }
    public function draw_1_GL($a1) {
        return parent::draw_1($a1);
    }
    public function draw_1($a1) {
        if (\JR::isA($a1, 'Graphics')) {
            return $this->draw_1_Graphics($a1);
        }
        return $this->draw_1_GL($a1);
    }
}

\org\allbinary\graphics\displayable\MyCanvas::jclinit();

