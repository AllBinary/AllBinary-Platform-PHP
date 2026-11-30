<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\displayable\canvas;

class GameInputMappingCanvas extends \org\allbinary\game\displayable\canvas\GameCommandCanvas implements \org\allbinary\game\input\mapping\InputMappingInterface {
    public $paintable = null;
    public $helpPaintable = null;
    public $colorFillPaintable = null;
    public $inputMapping = null;
    public $NONE = null;
    public $abeClientInformation = null;
    public $selectedGameKey = null;
    public $selectedInput = null;
    public $inputFactory = null;
    public static $jci_GameInputMappingCanvas = false;
    public static $NAME = 'GameInputMappingCanvas';
    public static $DISPLAY = null;
    public static $DEFAULT = null;

    public static function jclinit() {
        if (self::$jci_GameInputMappingCanvas) {
            return;
        }
        self::$jci_GameInputMappingCanvas = true;
        self::$DISPLAY = (new \javax\microedition\lcdui\Command())->jinit_Command_4('Controls', \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \javax\microedition\lcdui\Command::$SCREEN, 2);
        self::$DEFAULT = (new \javax\microedition\lcdui\Command())->jinit_Command_4('Default', \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \javax\microedition\lcdui\Command::$SCREEN, 2);
    }

    public function initFields_GameInputMappingCanvas() {
        $this->NONE = \org\allbinary\game\input\GameKeyFactory::getInstance_0()->NONE;
        $this->selectedGameKey = $this->NONE;
        $this->selectedInput = $this->NONE;
        $this->inputFactory = \org\allbinary\game\input\InputFactory::getInstance_0();
        return $this;
    }
    public function jinit_GameInputMappingCanvas_4($abeClientInformation, $commandListener, $allBinaryGameLayerManager, $helpPaintable) {
        $this->jinit_GameCommandCanvas_4($commandListener, self::$NAME, $allBinaryGameLayerManager->getBackgroundBasicColor_0(), $allBinaryGameLayerManager->getForegroundBasicColor_0());
        $this->initFields_GameInputMappingCanvas();
        $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->CONSTRUCTOR);
        if (($helpPaintable === null)) {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Help Paintable Exception'));
        }
        $this->abeClientInformation = $abeClientInformation;
        $this->helpPaintable = $helpPaintable;
        $this->inputMapping = \org\allbinary\game\input\PlatformInputMappingFactory::getInstance_0()->getPersistentInputMappingInstance_0();
        $this->paintable = (new \org\allbinary\graphics\paint\ProcessPaintable())->jinit_ProcessPaintable_0();
        $this->colorFillPaintable = \org\allbinary\game\paint\ColorFillPaintableFactory::getInstance_0()->getInstance_2($allBinaryGameLayerManager->getBackgroundBasicColor_0(), false);
        return $this;
    }
    public function close_0() {
        parent::close_0();
        $this->paintable->process_0();
        $this->selectedGameKey = $this->NONE;
        $this->selectedInput = $this->NONE;
        $this->update_0();
    }
    public function initCommands_1($cmdListener) {
        $this->removeAllCommands_0();
        $this->addCommand_1(\org\allbinary\game\commands\GameCommandsFactory::getInstance_0()->CLOSE_AND_SHOW_GAME_CANVAS);
        $this->addCommand_1(self::$DEFAULT);
        $this->addCommand_1(\org\allbinary\game\displayable\canvas\GameInputMappingInstructionsCanvas::$DISPLAY);
        $this->setCommandListener_1($cmdListener);
    }
    public function keyPressed_1($keyCode) {
        $this->keyPressedByDevice_2($keyCode, 0);
    }
    public function keyReleased_1($keyCode) {
        $this->keyReleasedByDevice_2($keyCode, 0);
    }
    public function keyRepeated_1($keyCode) {
        $this->keyRepeatedByDevice_2($keyCode, 0);
    }
    public function keyPressedByDevice_2($keyCode, $deviceId) {
        $this->addGameKey_2($keyCode, false);
        parent::keyPressedByDevice_2($keyCode, 0);
    }
    public function addGameKey_2($keyCode, $repeated) {
        try {
            $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('Raw Device Key Code: ')->append_1(\java\lang\Integer::toHexString_1($keyCode))->toString_0(), $this, $this->gameInputStrings->ADD_KEY_EVENT);
            $gameKey = $this->inputToGameKeyMapping->getInstanceForCanvas_2($this, $keyCode);
            $input = $this->inputFactory->getInstanceById_1($keyCode);
            $this->processInputMapping_2($gameKey, $input);
        } catch (\Throwable $jxN85298) {
            $jcN85298 = \JR::caught($jxN85298);
            if (($jcN85298 instanceof \java\lang\Exception)) {
                $e = $jcN85298;
            $this->logUtil->put_4('Key Event Error', $this, $this->gameInputStrings->ADD_KEY_EVENT, $e);
            } else {
                throw $jxN85298;
            }
        }
    }
    public function processInputMapping_2($gameKey, $input) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1('Start Passed GameKey: ');
        $stringBuffer->append_1(\JV::toString_1($this->stringUtil, $gameKey));
        $stringBuffer->append_1(' Input: ');
        $stringBuffer->append_1(\JV::toString_1($this->stringUtil, $input));
        $this->logUtil->putF_3($stringBuffer->toString_0(), $this, $this->commonStrings->PROCESS);
        if (($this->selectedGameKey !== $this->NONE)) {
            $this->gameActionCrud_2($gameKey, $input);
        } else {
            $this->setSelectedAction_1($gameKey);
        }
    }
    public function setSelectedAction_1($gameKey) {
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('Selected GameKey: ')->append_1(\JV::toString_1($this->stringUtil, $gameKey))->toString_0(), $this, 'setSelectedAction');
        $this->selectedGameKey = $gameKey;
        $this->selectedInput = $this->NONE;
        $this->helpPaintable->update_2($this->selectedGameKey, $this->selectedInput);
        $this->repaintBehavior->onChangeRepaint_1($this);
    }
    public function gameActionCrud_2($gameKey, $input) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1('Start GameKey: ');
        $stringBuffer->append_1(\JV::toString_1($this->stringUtil, $this->selectedGameKey));
        $stringBuffer->append_1(' Input: ');
        $stringBuffer->append_1(\JV::toString_1($this->stringUtil, $this->selectedInput));
        $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'gameActionCrud');
        if (($this->selectedInput === $this->NONE)) {
            $list = $this->inputMapping->getInputMapping_0()->getMappedInput_1($this->selectedGameKey);
            $isInputAlreadyMappedToSelectedAction = $list->contains_1($input);
            if ($isInputAlreadyMappedToSelectedAction) {
                $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('Already Mapped Input: ')->append_1(\JV::toString_1($this->stringUtil, $input))->toString_0(), $this, 'gameActionCrud');
                $this->selectedInput = $input;
                $this->helpPaintable->update_2($this->selectedGameKey, $this->selectedInput);
                $this->repaintBehavior->onChangeRepaint_1($this);
            } else {
                $this->addNewMapping_2($gameKey, $input);
            }
        } else if ($this->inputMapping->isDelete_1($input)) {
            $this->deleteCurrentMapping_0();
        } else {
            $this->setSelectedAction_1($gameKey);
        }
    }
    public function addNewMapping_2($gameKey, $input) {
        $METHOD_NAME = 'addNewMapping';
        $this->logUtil->putF_3($this->commonStrings->START, $this, $METHOD_NAME);
        $isInputAlreadyMapped = $this->inputMapping->getInputMapping_0()->isMapped_1($input);
        if (((!$isInputAlreadyMapped) && (!$this->inputMapping->isSystemInput_1($input)))) {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1('Add Key Mapping : GameKey: ');
            $stringBuffer->append_1(\JV::toString_1($this->stringUtil, $this->selectedGameKey));
            $stringBuffer->append_1(' Input: ');
            $stringBuffer->append_1(\JV::toString_1($this->stringUtil, $this->selectedInput));
            $this->logUtil->putF_3($stringBuffer->toString_0(), $this, $METHOD_NAME);
            $this->inputMapping->getInputMapping_0()->add_2($this->selectedGameKey, $input);
            $this->selectedInput = $input;
            $this->update_0();
        } else {
            $this->logUtil->putF_3('Unable to add Mapping since one already exists or is MENU, HOME, or BACK key and setting selected action to what it is already mapped to', $this, $METHOD_NAME);
            $this->setSelectedAction_1($gameKey);
        }
    }
    public function deleteCurrentMapping_0() {
        $METHOD_NAME = 'deleteCurrentMapping';
        $list = $this->inputMapping->getInputMapping_0()->getMappedInput_1($this->selectedGameKey);
        if (($list->size_0() > 1)) {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1('Start GameKey: ');
            $stringBuffer->append_1('Remove Key Mapping: GameKey: ');
            $stringBuffer->append_1(\JV::toString_1($this->stringUtil, $this->selectedGameKey));
            $stringBuffer->append_1(' Input: ');
            $stringBuffer->append_1(\JV::toString_1($this->stringUtil, $this->selectedInput));
            $this->logUtil->putF_3($stringBuffer->toString_0(), $this, $METHOD_NAME);
            $this->inputMapping->getInputMapping_0()->remove_2($this->selectedGameKey, $this->selectedInput);
            $this->selectedInput = $this->NONE;
            $this->update_0();
        } else {
            $this->logUtil->putF_3('Can\'t Remove Last Key Mapping', $this, $METHOD_NAME);
        }
    }
    public function setDefault_0() {
        $this->inputMapping->setDefault_1($this->abeClientInformation);
        $this->helpPaintable->update_2($this->NONE, $this->NONE);
        $this->repaintBehavior->onChangeRepaint_1($this);
    }
    public function update_0() {
        $this->inputMapping->update_1($this->abeClientInformation);
        $this->helpPaintable->update_2($this->selectedGameKey, $this->selectedInput);
        $this->repaintBehavior->onChangeRepaint_1($this);
    }
    public function paint_1($graphics) {
        $this->colorFillPaintable->paint_1($graphics);
        $this->helpPaintable->paint_1($graphics);
        $this->paintable->paint_1($graphics);
        parent::paint_1($graphics);
    }
}

\org\allbinary\game\displayable\canvas\GameInputMappingCanvas::jclinit();

