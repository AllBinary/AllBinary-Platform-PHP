<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\displayable\canvas;

class GameCommandCanvas extends \org\allbinary\graphics\displayable\MyCanvas implements \org\allbinary\game\displayable\canvas\MenuListener, \org\allbinary\graphics\displayable\event\DisplayChangeEventListener, \org\allbinary\graphics\font\UpdateMyFontInterface {
    public $repaintProcessor = null;
    public $gameInputStrings = null;
    public $foregroundBasicColor = null;
    public $backgroundBasicColor = null;
    public $inputToGameKeyMapping = null;
    public $gameKeyFactory = null;
    public $gameKeyEventFactory = null;
    public $downGameKeyEventHandler = null;
    public $upGameKeyEventHandler = null;
    public $repaintBehavior = null;
    public $updateMyFontProcessor = null;
    public $myFontProcessor = null;
    public $foregroundColor = 0;
    public $backgroundColor = 0;
    public $menuInputProcessor = null;
    public $menuPaintable = null;
    public $menuForm = null;
    public $isSingleKeyRepeatableProcessing = false;
    public $fontHeight = 0;
    public static $jci_GameCommandCanvas = false;
    public static $id = 0;

    public static function jclinit() {
        if (self::$jci_GameCommandCanvas) {
            return;
        }
        self::$jci_GameCommandCanvas = true;
    }

    public function initFields_GameCommandCanvas() {
        $this->repaintProcessor = \org\allbinary\graphics\displayable\screen\ScreenRepaintProcessorFactory::getInstance_0()->create_1($this);
        $this->gameInputStrings = \org\allbinary\game\input\GameInputStrings::getInstance_0();
        $this->inputToGameKeyMapping = \org\allbinary\game\input\PlatformInputMappingFactory::getInstance_0()->getPersistentInputMappingInstance_0()->getInputMapping_0();
        $this->gameKeyFactory = \org\allbinary\game\input\GameKeyFactory::getInstance_0();
        $this->gameKeyEventFactory = \org\allbinary\game\input\event\GameKeyEventFactory::getInstance_0();
        $this->downGameKeyEventHandler = \org\allbinary\game\input\event\DownGameKeyEventHandler::getInstance_0();
        $this->upGameKeyEventHandler = \org\allbinary\game\input\event\UpGameKeyEventHandler::getInstance_0();
        $this->updateMyFontProcessor = (new \org\allbinary\graphics\font\UpdateMyFontProcessor())->jinit_UpdateMyFontProcessor_1($this);
        $this->myFontProcessor = $this->updateMyFontProcessor;
        $this->menuInputProcessor = \org\allbinary\game\displayable\canvas\NoMenuInputProcessor::getInstance_0();
        $this->menuPaintable = \org\allbinary\graphics\paint\NullPaintable::getInstance_0();
        $this->menuForm = \org\allbinary\graphics\form\PaintableForm::getNullPaintableForm_0();
        $this->isSingleKeyRepeatableProcessing = \org\allbinary\game\configuration\feature\Features::getInstance_0()->isFeature_1(\org\allbinary\game\configuration\feature\InputFeatureFactory::getInstance_0()->SINGLE_KEY_REPEAT_PRESS);
        $this->fontHeight = 0;
        return $this;
    }
    public function jinit_GameCommandCanvas_4($cmdListener, $name, $backgroundBasicColor, $foregroundBasicColor) {
        $this->jinit_MyCanvas_2($name, \org\allbinary\graphics\displayable\CanvasStrings::getInstance_0()->EMPTY_CHILD_NAME_LIST);
        $this->initFields_GameCommandCanvas();
        $this->repaintBehavior = \org\allbinary\game\displayable\RepaintBehavior::getInstance_0();
        $this->foregroundBasicColor = $foregroundBasicColor;
        $this->backgroundBasicColor = $backgroundBasicColor;
        $this->foregroundColor = $this->foregroundBasicColor->intValue_0();
        $this->backgroundColor = $this->backgroundBasicColor->intValue_0();
        $this->initCommands_1($cmdListener);
        if ((!\JR::same($cmdListener, \javax\microedition\lcdui\NullCommandListener::$NULL_COMMAND_LISTENER))) {
            try {
                $this->initMenu_0();
                $this->repaintProcessor->process_0();
            } catch (\Throwable $jxN86712) {
                $jcN86712 = \JR::caught($jxN86712);
                if (($jcN86712 instanceof \java\lang\Exception)) {
                    $e = $jcN86712;
                throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
                } else {
                    throw $jxN86712;
                }
            }
        }
        return $this;
    }
    public function updateMeasurement_1($graphics) {
        try {
            $font = $graphics->getFont_0();
            $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($this->commonStrings->START)->append_1($this->canvasStrings->FD_WIDTH)->appendint_1(\org\allbinary\graphics\font\MyFontProcessor::defaultCharWidth_1($font))->append_1($this->canvasStrings->FD_HEIGHT)->appendint_1($font->getHeight_0())->toString_0(), $this, $this->canvasStrings->UPDATE_MEASUREMENT);
            $this->fontHeight = $font->getHeight_0();
            $rectangle = $this->createRectangle_1($this->menuForm->size_0());
            $this->menuForm->init_2($rectangle, \org\allbinary\graphics\form\FormTypeFactory::getInstance_0()->VERTICAL_CENTER_FORM);
            $this->update_0();
        } catch (\Throwable $jxN86933) {
            $jcN86933 = \JR::caught($jxN86933);
            if (($jcN86933 instanceof \java\lang\Exception)) {
                $e = $jcN86933;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->canvasStrings->ON_DISPLAY_CHANGE_EVENT, $e);
            } else {
                throw $jxN86933;
            }
        }
        $this->myFontProcessor = \org\allbinary\graphics\font\MyFontProcessor::getInstance_0();
    }
    public function onEvent_1($eventObject) {
        \org\allbinary\logic\communication\log\ForcedLogUtil::log_2(\org\allbinary\logic\util\event\EventStrings::getInstance_0()->PERFORMANCE_MESSAGE, $this);
    }
    public function onDisplayChangeEvent_1($displayChangeEvent) {
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($this->commonStrings->START)->append_1(\org\allbinary\graphics\displayable\DisplayInfoSingleton::getInstance_0()->toString_0())->toString_0(), $this, $this->canvasStrings->ON_DISPLAY_CHANGE_EVENT);
        $this->myFontProcessor = $this->updateMyFontProcessor;
    }
    public function initCommands_1($cmdListener) {
        $this->removeAllCommands_0();
        $this->addCommand_1(\org\allbinary\game\commands\GameCommandsFactory::getInstance_0()->CLOSE_AND_SHOW_GAME_CANVAS);
        $this->setCommandListener_1($cmdListener);
    }
    public function initMenu_0() {
        $form = $this->createForm_0();
        $this->menuForm = $form;
        if ((!\JR::same($form, \org\allbinary\graphics\form\ScrollSelectionFormNoneFactory::getInstance_0()))) {
            $this->setMenuInputProcessor_1((new \org\allbinary\game\displayable\canvas\ImmediateCommandFormInputProcessor())->jinit_ImmediateCommandFormInputProcessor_4((new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0(), -1, $this, $form));
            $this->menuPaintable = (new \org\allbinary\graphics\form\FormPaintable())->jinit_FormPaintable_1($form);
        }
        $this->repaintBehavior->onChangeRepaint_1($this);
    }
    public function createForm_0() {
        $items = (new \org\allbinary\graphics\form\item\CommandTextItemArrayFactory())->jinit_CommandTextItemArrayFactory_1((new \org\allbinary\graphics\form\item\validation\AllCommandsVisitor())->jinit_AllCommandsVisitor_0())->getInstance_3($this->getCommandStack_0(), $this->backgroundBasicColor, $this->foregroundBasicColor);
        $rectangle = $this->createRectangle_1(\count($items));
        return \org\allbinary\graphics\form\CommandCurrentSelectionFormFactory::getInstance_8(\org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, $items, $rectangle, \org\allbinary\graphics\form\FormTypeFactory::getInstance_0()->VERTICAL_CENTER_FORM, 15, false, $this->backgroundBasicColor, $this->foregroundBasicColor);
    }
    public function createRectangle_1($size) {
        $height = \JR::i32($size * $this->fontHeight);
        $startY = \JR::i32((\JR::idiv(\JR::i32($this->displayInfo->getLastHeight_0() * 2), 3)) - $height);
        $pointFactory = \org\allbinary\graphics\PointFactory::getInstance_0();
        $rectangle = (new \org\allbinary\graphics\Rectangle())->jinit_Rectangle_3($pointFactory->createXY_2(30, $startY), \JR::i32($this->displayInfo->getLastWidth_0() - 30), $startY);
        return $rectangle;
    }
    public function open_0() {
        $this->logUtil->putF_3($this->commonStrings->START, $this, 'open');
        \org\allbinary\input\motion\gesture\observer\BasicMotionGesturesHandler::getInstance_0()->addListenerInterface_1($this->getMenuInputProcessor_0());
        \org\allbinary\game\input\event\GameKeyEventHandler::getInstance_0()->addListener_1($this->getMenuInputProcessor_0());
        \org\allbinary\graphics\displayable\event\DisplayChangeEventHandler::getInstance_0()->addListenerInterface_1($this);
    }
    public function close_0() {
        $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->CLOSE);
        \org\allbinary\input\motion\gesture\observer\BasicMotionGesturesHandler::getInstance_0()->removeListener_1($this->getMenuInputProcessor_0());
        \org\allbinary\game\input\event\GameKeyEventHandler::getInstance_0()->removeListener_1($this->getMenuInputProcessor_0());
        \org\allbinary\graphics\displayable\event\DisplayChangeEventHandler::getInstance_0()->removeListener_1($this);
    }
    public function update_0() {
        $this->repaintProcessor->process_0();
    }
    public function getSourceId_0() {
        return self::$id;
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
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->SPACE)->appendint_1($keyCode)->toString_0(), $this, $this->gameInputStrings->KEY_PRESSED);
        $this->addGameKeyEvent_3($keyCode, 0, false);
    }
    public function keyReleasedByDevice_2($keyCode, $deviceId) {
        $this->removeGameKeyEvent_3($keyCode, $deviceId, false);
    }
    public function keyRepeatedByDevice_2($keyCode, $deviceId) {
        if ($this->isSingleKeyRepeatableProcessing) {
            $this->addGameKeyEvent_3($keyCode, $deviceId, true);
        }
    }
    public function addGameKeyEvent_3($keyCode, $deviceId, $repeated) {
        try {
            $gameKey = $this->inputToGameKeyMapping->getInstanceForCanvas_2($this, $keyCode);
            if ((!\JR::same($gameKey, $this->gameKeyFactory->NONE))) {
                $gameKeyEvent = $this->gameKeyEventFactory->getInstanceForInput_2($this, $gameKey);
                $this->downGameKeyEventHandler->fireEvent_1($gameKeyEvent);
                $this->downGameKeyEventHandler->getInstanceForDevice_1($deviceId)->fireEvent_1($gameKeyEvent);
            } else {
                $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($this->gameInputStrings->NO_KEY)->appendint_1($keyCode)->toString_0(), $this, $this->gameInputStrings->ADD_KEY_EVENT);
            }
        } catch (\Throwable $jxN90417) {
            $jcN90417 = \JR::caught($jxN90417);
            if (($jcN90417 instanceof \java\lang\Exception)) {
                $e = $jcN90417;
            $this->logUtil->put_4('Key Event Error', $this, $this->gameInputStrings->ADD_KEY_EVENT, $e);
            } else {
                throw $jxN90417;
            }
        }
    }
    public function removeGameKeyEvent_3($keyCode, $deviceId, $repeated) {
        try {
            $gameKey = $this->inputToGameKeyMapping->getInstanceForCanvas_2($this, $keyCode);
            if ((!\JR::same($gameKey, $this->gameKeyFactory->NONE))) {
                $gameKeyEvent = $this->gameKeyEventFactory->getInstanceForInput_2($this, $gameKey);
                $this->upGameKeyEventHandler->fireEvent_1($gameKeyEvent);
                $this->upGameKeyEventHandler->getInstanceForDevice_1($deviceId)->fireEvent_1($gameKeyEvent);
            } else {
                $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($this->gameInputStrings->NO_KEY)->appendint_1($keyCode)->toString_0(), $this, $this->gameInputStrings->REMOVE_KEY_EVENT);
            }
        } catch (\Throwable $jxN91008) {
            $jcN91008 = \JR::caught($jxN91008);
            if (($jcN91008 instanceof \java\lang\Exception)) {
                $e = $jcN91008;
            $this->logUtil->put_4('Key Event Error', $this, $this->gameInputStrings->REMOVE_KEY_EVENT, $e);
            } else {
                throw $jxN91008;
            }
        }
    }
    public function paint_1($graphics) {
        $this->myFontProcessor->process_1($graphics);
        $this->menuPaintable->paint_1($graphics);
        $this->repaintBehavior->repaint_1($this);
    }
    public function setMenuInputProcessor_1($menuInputProcessor) {
        $this->menuInputProcessor = $menuInputProcessor;
    }
    public function getMenuInputProcessor_0() {
        return $this->menuInputProcessor;
    }
}

\org\allbinary\game\displayable\canvas\GameCommandCanvas::jclinit();

