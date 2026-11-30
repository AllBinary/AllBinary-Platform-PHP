<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\hud\basic;

class VelocityWidget extends \org\allbinary\game\graphics\hud\BasicHud {
    public $KILOMETERS_PER_HOUR_STR = null;
    public $totalChars = 0;
    public $velocity = 0;
    public $maxVelocity = 0;
    public $string = null;
    public $totalDigits = 0;
    public $powerOfTenVelocity = 0;
    public $primitiveLongUtil = null;
    public $offset = 0;
    public $offset2 = 0;
    public static $jci_VelocityWidget = false;

    public static function jclinit() {
        if (self::$jci_VelocityWidget) {
            return;
        }
        self::$jci_VelocityWidget = true;
    }

    public function initFields_VelocityWidget() {
        $this->KILOMETERS_PER_HOUR_STR = \JR::arr([32, 107, 109, 47, 104]);
        $this->totalChars = \count($this->KILOMETERS_PER_HOUR_STR);
        $this->string = \org\allbinary\logic\math\PrimitiveLongSingleton::getInstance_0()->ZERO;
        $this->totalDigits = 1;
        $this->offset = 0;
        $this->offset2 = 0;
        return $this;
    }
    public function jinit_VelocityWidget_4($powerOfTenVelocity, $location, $direction, $basicColor) {
        $this->jinit_BasicHud_4($location, $direction, 2, $basicColor);
        $this->initFields_VelocityWidget();
        $this->powerOfTenVelocity = $powerOfTenVelocity;
        $this->maxVelocity = $powerOfTenVelocity;
        $this->velocity = 0;
        $this->primitiveLongUtil = \org\allbinary\logic\math\PrimitiveLongUtil::createPowerOfTen_1($powerOfTenVelocity);
        $this->updateMaxHeight = 14;
        return $this;
    }
    public function updateMeasurement_1($graphics) {
        $font = $graphics->getFont_0();
        $this->updateMaxWidth = \JR::i32($font->getSize_0() * (\JR::i32(\JR::i32(5 + \org\allbinary\logic\math\MathUtil::getInstance_0()->getTotalDigits_1($this->powerOfTenVelocity)) + 1)));
        parent::updateMeasurement_1($graphics);
        $this->offset = \JR::i32(\org\allbinary\graphics\font\MyFontProcessor::defaultStringWidth_2($font, $this->primitiveLongUtil->getMaxDigits_0()) + \org\allbinary\graphics\font\MyFontProcessor::defaultStringWidth_2($font, 2));
        $this->offset2 = \JR::i32(\JR::i32($this->offset - \org\allbinary\graphics\font\MyFontProcessor::defaultStringWidth_2($font, $this->totalDigits)) - \org\allbinary\graphics\font\MyFontProcessor::defaultStringWidth_2($font, 2));
    }
    public function get_0() {
        return $this->velocity;
    }
    public function add_1($value) {
        $this->set_1(\JR::i32($this->velocity + $value));
    }
    public function set_1($value) {
        $lastVelocity = $this->velocity;
        $this->velocity = $value;
        if (($this->velocity > $this->maxVelocity)) {
            $this->velocity = 0;
        }
        if (($lastVelocity != $this->velocity)) {
            $this->string = $this->primitiveLongUtil->getCharArray_1(\JR::i32($this->velocity * 18));
            if (\org\allbinary\graphics\opengles\OpenGLFeatureUtil::getInstance_0()->isAnyThreed_0()) {
                $this->totalDigits = \JR::i32($this->primitiveLongUtil->getCurrentTotalDigits_0() + 1);
            } else {
                $this->totalDigits = $this->primitiveLongUtil->getCurrentTotalDigits_0();
            }
            $this->myFontProcessor = $this->updateMyFontProcessor;
        }
    }
    public function reduce_1($value) {
        $this->set_1(\JR::i32($this->velocity - $value));
    }
    public function paint_1($graphics) {
        parent::paintDXY_9($graphics, $this->string, 0, $this->totalDigits, $this->KILOMETERS_PER_HOUR_STR, 0, $this->totalChars, $this->offset2, $this->offset);
    }
}

\org\allbinary\game\layer\hud\basic\VelocityWidget::jclinit();

