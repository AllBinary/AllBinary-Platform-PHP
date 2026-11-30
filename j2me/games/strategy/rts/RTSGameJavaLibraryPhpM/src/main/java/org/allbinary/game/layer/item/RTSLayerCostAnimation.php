<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\item;

class RTSLayerCostAnimation extends \org\allbinary\animation\Animation implements \org\allbinary\game\rts\technology\event\TechEventListenerInterface, \org\allbinary\graphics\font\UpdateMyFontInterface {
    public $logUtil = null;
    public $primitiveLongUtil = null;
    public $DOLLAR = null;
    public $image = null;
    public $layerInterfaceFactoryInterface = null;
    public $myFontProcessor = null;
    public $costString = null;
    public $len = 0;
    public $adjustedCostX = 0;
    public $fontHeight = 0;
    public static $jci_RTSLayerCostAnimation = false;

    public static function jclinit() {
        if (self::$jci_RTSLayerCostAnimation) {
            return;
        }
        self::$jci_RTSLayerCostAnimation = true;
    }

    public function initFields_RTSLayerCostAnimation() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->primitiveLongUtil = \org\allbinary\logic\math\PrimitiveLongUtil::createPowerOfTen_1(10000);
        $this->DOLLAR = '$';
        $this->myFontProcessor = (new \org\allbinary\graphics\font\UpdateMyFontProcessor())->jinit_UpdateMyFontProcessor_1($this);
        $this->costString = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_CHAR_ARRAY;
        $this->fontHeight = 0;
        return $this;
    }
    public function jinit_RTSLayerCostAnimation_2($image, $layerInterfaceFactoryInterface) {
        $this->jinit_Animation_0();
        $this->initFields_RTSLayerCostAnimation();
        $this->image = $image;
        $this->layerInterfaceFactoryInterface = $layerInterfaceFactoryInterface;
        $this->update_0();
        return $this;
    }
    public function updateMeasurement_1($graphics) {
        $font = $graphics->getFont_0();
        $this->fontHeight = $font->getHeight_0();
        $this->adjustedCostX = $font->stringWidth_1($this->DOLLAR);
        $this->myFontProcessor = \org\allbinary\graphics\font\MyFontProcessor::getInstance_0();
    }
    public function onEvent_1($event) {
        \org\allbinary\logic\communication\log\ForcedLogUtil::log_2(\org\allbinary\logic\util\event\EventStrings::getInstance_0()->PERFORMANCE_MESSAGE, $this);
    }
    public function onTechEvent_1($event) {
        try {
            $this->update_0();
        } catch (\Throwable $jxN75019) {
            $jcN75019 = \JR::caught($jxN75019);
            if (($jcN75019 instanceof \java\lang\Exception)) {
                $e = $jcN75019;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, 'onTechEvent', $e);
            } else {
                throw $jxN75019;
            }
        }
    }
    public function update_0() {
        $this->len = 0;
        $this->costString = $this->primitiveLongUtil->getCharArray_1($this->layerInterfaceFactoryInterface->getCost_0());
        $this->len = $this->primitiveLongUtil->getCurrentTotalDigits_0();
    }
    public function paintXY_3($graphics, $x, $y) {
        $this->myFontProcessor->process_1($graphics);
        parent::paintXY_3($graphics, $x, $y);
        $adjustedCostY = \JR::i32($this->image->getHeight_0() - $this->fontHeight);
        $xa = \JR::i32($x + 2);
        $graphics->drawString_4($this->DOLLAR, $xa, \JR::i32($y + $adjustedCostY), 0);
        $graphics->drawChars_6($this->costString, 0, $this->len, \JR::i32($x + $this->adjustedCostX), \JR::i32($y + $adjustedCostY), 0);
    }
}

\org\allbinary\game\layer\item\RTSLayerCostAnimation::jclinit();

