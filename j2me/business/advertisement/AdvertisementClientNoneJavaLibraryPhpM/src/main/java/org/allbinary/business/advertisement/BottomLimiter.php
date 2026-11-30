<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\advertisement;

class BottomLimiter extends \java\lang\Object_ {
    public $bottom = 0;
    public $deltaY = 0;
    public $lower = 0;
    public $higher = 0;
    public static $jci_BottomLimiter = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_BottomLimiter) {
            return;
        }
        self::$jci_BottomLimiter = true;
        self::$instance = (new \org\allbinary\business\advertisement\BottomLimiter())->jinit_BottomLimiter_0();
    }

    public function initFields_BottomLimiter() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_BottomLimiter_0() {
        $this->jinit_Object_0();
        $this->initFields_BottomLimiter();
        return $this;
    }
    public function init_2($lower, $higher) {
        $this->lower = $lower;
        $this->higher = $higher;
    }
    public function update_0() {
        $displayInfo = \org\allbinary\graphics\displayable\DisplayInfoSingleton::getInstance_0();
        $gameAdState = \org\allbinary\business\advertisement\GameAdStateFactory::getInstance_0()->getCurrentInstance_0();
        if ($gameAdState->isShowingAt_0()) {
            $this->deltaY = $this->higher;
        } else {
            $this->deltaY = $this->lower;
        }
        $this->bottom = \JR::i32($displayInfo->getLastHeight_0() - $this->deltaY);
    }
    public function getDeltaY_0() {
        return $this->deltaY;
    }
    public function getBottom_0() {
        return $this->bottom;
    }
}

\org\allbinary\business\advertisement\BottomLimiter::jclinit();

