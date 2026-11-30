<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\gesture\configuration;

class MotionGestureConfiguration extends \java\lang\Object_ {
    public $diagonalMotionGestureAllowed = false;
    public $diagonalTolerance = 0;
    public $minimumMotionGesture = 0;
    public $button = null;
    public $color = null;
    public $executingActions = false;
    public $mouseButtonMask = 0;
    public $activeCommands = null;
    public static $jci_MotionGestureConfiguration = false;

    public static function jclinit() {
        if (self::$jci_MotionGestureConfiguration) {
            return;
        }
        self::$jci_MotionGestureConfiguration = true;
    }

    public function initFields_MotionGestureConfiguration() {
        $this->diagonalMotionGestureAllowed = true;
        $this->diagonalTolerance = 7;
        $this->minimumMotionGesture = 9;
        $this->button = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
        $this->color = \org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->BLUE;
        $this->executingActions = true;
        $this->mouseButtonMask = 0;
        $this->activeCommands = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public function jinit_MotionGestureConfiguration_0() {
        $this->jinit_Object_0();
        $this->initFields_MotionGestureConfiguration();
        return $this;
    }
    public function addMotionGestureAction_2($list, $commandAction) {
        $this->activeCommands->add_1((new \org\allbinary\input\motion\gesture\MotionGestureToMotionGestureActionAssociation())->jinit_MotionGestureToMotionGestureActionAssociation_2($list, $commandAction));
    }
    public function clearMotionGestureAction_0() {
        $this->activeCommands->clear_0();
    }
    public function getAssociateCommandActionsList_0() {
        return $this->activeCommands;
    }
    public function isDiagonalMotionGestureAllowed_0() {
        return $this->diagonalMotionGestureAllowed;
    }
    public function isExecutingActionsAllowed_0() {
        return $this->executingActions;
    }
    public function setExecutingActionsAllowed_1($executingActionAllowed) {
        $this->executingActions = $executingActionAllowed;
    }
    public function setDiagonalMotionGestureAllowed_1($diagonalMotionGestureAllowed) {
        $this->diagonalMotionGestureAllowed = $diagonalMotionGestureAllowed;
    }
    public function getDiagonalTolerance_0() {
        return $this->diagonalTolerance;
    }
    public function setDiagonalTolerance_1($diagonalTolerance) {
        $this->diagonalTolerance = $diagonalTolerance;
    }
    public function getMinimumMotionGesture_0() {
        return $this->minimumMotionGesture;
    }
    public function setMinimumMotionGesture_1($minimumMotionGesture) {
        $this->minimumMotionGesture = $minimumMotionGesture;
    }
    public function getButton_0() {
        return $this->button;
    }
    public function setButton_1($button) {
        $this->button = $button;
    }
    public function getColor_0() {
        return $this->color;
    }
    public function setColor_1($color) {
        $this->color = $color;
    }
    public function getMouseButtonMask_0() {
        return $this->mouseButtonMask;
    }
    public function setMouseButtonMask_1($mouseButtonMask) {
        $this->mouseButtonMask = $mouseButtonMask;
    }
}

\org\allbinary\input\motion\gesture\configuration\MotionGestureConfiguration::jclinit();

