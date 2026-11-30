<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\button;

class TouchButtonRecognizer extends \java\lang\Object_ {
    public $logUtil = null;
    public $rectangleCollisionUtil = null;
    public $upGameKeyEventHandler = null;
    public $downGameKeyEventHandler = null;
    public $lastPressedTouchButtonInput = null;
    public $currentlyPressedTouchButtonSingleton = null;
    public $releaseHelper = null;
    public static $jci_TouchButtonRecognizer = false;

    public static function jclinit() {
        if (self::$jci_TouchButtonRecognizer) {
            return;
        }
        self::$jci_TouchButtonRecognizer = true;
    }

    public function initFields_TouchButtonRecognizer() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->rectangleCollisionUtil = \org\allbinary\math\RectangleCollisionUtil::getInstance_0();
        $this->upGameKeyEventHandler = \org\allbinary\game\input\event\UpGameKeyEventHandler::getInstance_0();
        $this->downGameKeyEventHandler = \org\allbinary\game\input\event\DownGameKeyEventHandler::getInstance_0();
        $this->lastPressedTouchButtonInput = \org\allbinary\input\motion\button\BasicTouchInputFactory::getInstance_0()->NONE;
        $this->currentlyPressedTouchButtonSingleton = \org\allbinary\input\motion\button\CurrentlyPressedTouchButtonSingleton::getInstance_0();
        return $this;
    }
    public function jinit_TouchButtonRecognizer_0() {
        $this->jinit_Object_0();
        $this->initFields_TouchButtonRecognizer();
        if (\org\allbinary\input\motion\button\TouchScreenFactory::getInstance_0()->isMultiTouch_0()) {
            $this->releaseHelper = (new \org\allbinary\input\motion\button\MultitouchReleaseHelper())->jinit_MultitouchReleaseHelper_1($this);
        } else {
            $this->releaseHelper = (new \org\allbinary\input\motion\button\ReleaseHelper())->jinit_ReleaseHelper_1($this);
        }
        return $this;
    }
    public function processRelease_2($touchButtonInput, $deviceId) {
        $this->releaseHelper->release_2($touchButtonInput, $deviceId);
        $gameKeyEvent = $touchButtonInput->getGameKeyEvent_0();
        $this->upGameKeyEventHandler->fireEvent_1($gameKeyEvent);
        $this->upGameKeyEventHandler->getInstanceForDevice_1($deviceId)->fireEvent_1($gameKeyEvent);
        $this->currentlyPressedTouchButtonSingleton->remove_1($touchButtonInput);
    }
    public function releaseTouchButtonInput_3($x, $y, $deviceId) {
        $touchButtonInput = $this->lastPressedTouchButtonInput;
        if ($this->currentlyPressedTouchButtonSingleton->contains_1($touchButtonInput)) {
            $this->lastPressedTouchButtonInput = \org\allbinary\input\motion\button\BasicTouchInputFactory::getInstance_0()->NONE;
            $this->processRelease_2($touchButtonInput, $deviceId);
            return true;
        } else {
            $list = \org\allbinary\input\motion\button\TouchButtonFactory::getInstance_0()->getList_0();
            $rectangle = null;
            $point = null;
            $touchButton = null;
            $index = \JR::i32($list->size_0() - 1);
            for (; ($index >= 0); $index = \JR::i32($index - 1)) {
                $touchButton = $list->objectArray[$index];
                $rectangle = $touchButton->getRectangle_0();
                $point = $rectangle->getPoint_0();
                if ($this->rectangleCollisionUtil->isInside_6($point->getX_0(), $point->getY_0(), $rectangle->getMaxX_0(), $rectangle->getMaxY_0(), $x, $y)) {
                    $touchButtonInput = $touchButton->getTouchButtonInput_0();
                    $this->processRelease_2($touchButtonInput, $deviceId);
                    return true;
                }
            }
        }
        return false;
    }
    public function pressTouchButtonInput_3($x, $y, $deviceId) {
        $list = \org\allbinary\input\motion\button\TouchButtonFactory::getInstance_0()->getList_0();
        $rectangle = null;
        $point = null;
        $touchButton = null;
        $touchButtonInput = null;
        $gameKeyEvent = null;
        $index = \JR::i32($list->size_0() - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $touchButton = $list->objectArray[$index];
            $rectangle = $touchButton->getRectangle_0();
            $point = $rectangle->getPoint_0();
            if ($this->rectangleCollisionUtil->isInside_6($point->getX_0(), $point->getY_0(), $rectangle->getMaxX_0(), $rectangle->getMaxY_0(), $x, $y)) {
                $touchButtonInput = $touchButton->getTouchButtonInput_0();
                if ((!$this->currentlyPressedTouchButtonSingleton->contains_1($touchButtonInput))) {
                    $this->releaseHelper->release_2($touchButtonInput, $deviceId);
                    $this->lastPressedTouchButtonInput = $touchButtonInput;
                    $this->currentlyPressedTouchButtonSingleton->add_1($touchButtonInput);
                    $gameKeyEvent = $touchButtonInput->getGameKeyEvent_0();
                    $this->downGameKeyEventHandler->fireEvent_1($gameKeyEvent);
                    $this->downGameKeyEventHandler->getInstanceForDevice_1($deviceId)->fireEvent_1($gameKeyEvent);
                }
                return true;
            }
        }
        return false;
    }
}

\org\allbinary\input\motion\button\TouchButtonRecognizer::jclinit();

