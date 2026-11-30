<?php
// Generated Code Do Not Modify
namespace org\allbinary\android\input\motion;

class AnalogControllerHelper extends \java\lang\Object_ {
    public $reduceTimeFactor = 0;
    public $SCALE_VALUE = 0;
    public $rightTimeElapsedHelper = null;
    public $leftTimeElapsedHelper = null;
    public $downTimeElapsedHelper = null;
    public $upTimeElapsedHelper = null;
    public static $jci_AnalogControllerHelper = false;

    public static function jclinit() {
        if (self::$jci_AnalogControllerHelper) {
            return;
        }
        self::$jci_AnalogControllerHelper = true;
    }

    public function initFields_AnalogControllerHelper() {
        $this->SCALE_VALUE = \org\allbinary\android\input\motion\AnalogControllerConfigurationFactory::getInstance_0()->SCALE_VALUE;
        $this->rightTimeElapsedHelper = (new \org\allbinary\time\TimeDelayHelper())->jinit_TimeDelayHelper_1(0);
        $this->leftTimeElapsedHelper = (new \org\allbinary\time\TimeDelayHelper())->jinit_TimeDelayHelper_1(0);
        $this->downTimeElapsedHelper = (new \org\allbinary\time\TimeDelayHelper())->jinit_TimeDelayHelper_1(0);
        $this->upTimeElapsedHelper = (new \org\allbinary\time\TimeDelayHelper())->jinit_TimeDelayHelper_1(0);
        return $this;
    }
    public function jinit_AnalogControllerHelper_1($reduceTimeFactor) {
        $this->jinit_Object_0();
        $this->initFields_AnalogControllerHelper();
        $this->reduceTimeFactor = $reduceTimeFactor;
        return $this;
    }
    public function right_2($collidableDestroyableDamageableLayer, $xAnalogValue) {
        $this->rightTimeElapsedHelper->delay = (\JR::shr((\JR::i32($this->SCALE_VALUE - $xAnalogValue)), $this->reduceTimeFactor));
        if ($this->rightTimeElapsedHelper->isTimeTNT_0()) {
            $collidableDestroyableDamageableLayer->right_0();
        }
    }
    public function left_2($collidableDestroyableDamageableLayer, $xAnalogValue) {
        $this->leftTimeElapsedHelper->delay = (\JR::shr((\JR::i32($this->SCALE_VALUE + $xAnalogValue)), $this->reduceTimeFactor));
        if ($this->leftTimeElapsedHelper->isTimeTNT_0()) {
            $collidableDestroyableDamageableLayer->left_0();
        }
    }
    public function up_2($collidableDestroyableDamageableLayer, $xAnalogValue) {
        $this->upTimeElapsedHelper->delay = (\JR::shr((\JR::i32($this->SCALE_VALUE - $xAnalogValue)), $this->reduceTimeFactor));
        if ($this->upTimeElapsedHelper->isTimeTNT_0()) {
            $collidableDestroyableDamageableLayer->up_0();
        }
    }
    public function down_2($collidableDestroyableDamageableLayer, $xAnalogValue) {
        $this->downTimeElapsedHelper->delay = (\JR::shr((\JR::i32($this->SCALE_VALUE + $xAnalogValue)), $this->reduceTimeFactor));
        if ($this->downTimeElapsedHelper->isTimeTNT_0()) {
            $collidableDestroyableDamageableLayer->down_0();
        }
    }
}

\org\allbinary\android\input\motion\AnalogControllerHelper::jclinit();

