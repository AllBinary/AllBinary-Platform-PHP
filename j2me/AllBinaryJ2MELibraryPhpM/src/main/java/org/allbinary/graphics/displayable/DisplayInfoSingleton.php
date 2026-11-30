<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\displayable;

class DisplayInfoSingleton extends \java\lang\Object_ {
    public $logUtil = null;
    public $commonLabels = null;
    public $commonSeps = null;
    public $commonStrings = null;
    public $ORIENTATION = null;
    public $ADJUSTING_FOR_SCALING_IN_PORTRAIT = null;
    public $ADJUSTING_FOR_SCALING_IN_LANDSCAPE = null;
    public $last = null;
    public $lastHalf = null;
    public $full = null;
    public $top = 0;
    public $left = 0;
    public $xOffset = 0;
    public $yOffset = 0;
    public $scaleLargestTo = 0.0;
    public $WIDTH = 0;
    public $HEIGHT = 0;
    public $CUSTOM_WIDTH = 0;
    public $CUSTOM_HEIGHT = 0;
    public $scalableListener = null;
    public $displayRatio = 0.0;
    public $ratio = 0.0;
    public $SET_LAST_SIZE_METHOD_NAME = null;
    public $FULL_WIDTH = null;
    public $FULL_HEIGHT = null;
    public $LAST_WIDTH = null;
    public $LAST_HEIGHT = null;
    public $PORTRAIT = null;
    public $LANDSCAPE = null;
    public $displayChangeEvent = null;
    public $FIRE_METHOD_NAME = null;
    public $REASON = null;
    public $UPDATE_FROM_ORIENTATION_CHANGE = null;
    public $list = null;
    public $DISPLAY_INFO = null;
    public $FULL = null;
    public $LAST = null;
    public $LAST_HALF = null;
    public static $jci_DisplayInfoSingleton = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_DisplayInfoSingleton) {
            return;
        }
        self::$jci_DisplayInfoSingleton = true;
        self::$SINGLETON = (new \org\allbinary\graphics\displayable\DisplayInfoSingleton())->jinit_DisplayInfoSingleton_0();
    }

    public function initFields_DisplayInfoSingleton() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonLabels = \org\allbinary\string\CommonLabels::getInstance_0();
        $this->commonSeps = \org\allbinary\string\CommonSeps::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->ORIENTATION = 'ORIENTATION';
        $this->ADJUSTING_FOR_SCALING_IN_PORTRAIT = 'Adjusting for Scaling in portrait display ratio: ';
        $this->ADJUSTING_FOR_SCALING_IN_LANDSCAPE = 'Adjusting for Scaling in landscape display ratio: ';
        $this->last = \JR::newArray(4, 0);
        $this->lastHalf = \JR::newArray(4, 0);
        $this->full = \JR::newArray(4, 0);
        $this->WIDTH = 0;
        $this->HEIGHT = 1;
        $this->CUSTOM_WIDTH = 2;
        $this->CUSTOM_HEIGHT = 3;
        $this->scalableListener = (new \org\allbinary\graphics\displayable\BaseScalable())->jinit_BaseScalable_0();
        $this->ratio = \JR::f32(1.0);
        $this->SET_LAST_SIZE_METHOD_NAME = 'setLastSize';
        $this->FULL_WIDTH = ' FullWidth: ';
        $this->FULL_HEIGHT = ' FullHeight: ';
        $this->LAST_WIDTH = 'LastWidth: ';
        $this->LAST_HEIGHT = ' LastHeight: ';
        $this->PORTRAIT = 'Portrait';
        $this->LANDSCAPE = 'Landscape';
        $this->displayChangeEvent = (new \org\allbinary\graphics\displayable\event\DisplayChangeEvent())->jinit_DisplayChangeEvent_1($this);
        $this->FIRE_METHOD_NAME = 'fire';
        $this->REASON = 'reason: ';
        $this->UPDATE_FROM_ORIENTATION_CHANGE = 'Updating from Orientation Change ';
        $this->list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->DISPLAY_INFO = 'Display Info: ';
        $this->FULL = 'full';
        $this->LAST = 'last';
        $this->LAST_HALF = 'lastHalf';
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
    public function jinit_DisplayInfoSingleton_0() {
        $this->jinit_Object_0();
        $this->initFields_DisplayInfoSingleton();
        $size = \count($this->last);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $this->last[$index] = 0;
            $this->lastHalf[$index] = 0;
            $this->full[$index] = 0;
        }
        if (\org\allbinary\AndroidUtil::isAndroid_0()) {
            $this->scaleLargestTo = 640.0;
        } else {
            $this->scaleLargestTo = 1080.0;
        }
        return $this;
    }
    public function getLastHalf_0() {
        return $this->lastHalf;
    }
    public function getLast_0() {
        return $this->last;
    }
    public function getFull_0() {
        return $this->full;
    }
    public function getScaleLargestTo_0() {
        return $this->scaleLargestTo;
    }
    public function setScaleLargestTo_1($scaleLargestTo) {
        $this->scaleLargestTo = \JR::f32($scaleLargestTo);
    }
    public function setLastSize_3($aLastWidth, $aLastHeight, $reason) {
        if ((($this->full[$this->WIDTH] != $aLastWidth) || ($this->full[$this->HEIGHT] != $aLastHeight))) {
            $this->setLastSizeForce_3($aLastWidth, $aLastHeight, $reason);
        }
    }
    public function setLastSizeForce_3($aLastWidth, $aLastHeight, $reason) {
        $stringMaker = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $this->logUtil->putF_3($stringMaker->append_1(\org\allbinary\string\CommonLabels::getInstance_0()->START_LABEL)->append_1($reason)->toString_0(), $this, $this->SET_LAST_SIZE_METHOD_NAME);
        $aFullWidth = $aLastWidth;
        $aFullHeight = $aLastHeight;
        $stringMaker->delete_2(0, $stringMaker->length_0());
        $this->logUtil->putF_3($stringMaker->append_1($this->FULL_WIDTH)->appendint_1($aFullWidth)->append_1($this->FULL_HEIGHT)->appendint_1($aFullHeight)->append_1($this->toString_0())->toString_0(), $this, $this->SET_LAST_SIZE_METHOD_NAME);
        $operatingSystemInterface = \org\allbinary\logic\system\os\OperatingSystemFactory::getInstance_0()->getOperatingSystemInstance_0();
        if ($operatingSystemInterface->isOverScan_0()) {
            $aLastWidth = \JR::idiv(\JR::i32($aLastWidth * $operatingSystemInterface->getOverScanXPercent_0()), 100);
            $aLastHeight = \JR::idiv(\JR::i32($aLastHeight * $operatingSystemInterface->getOverScanYPercent_0()), 100);
        }
        if ($operatingSystemInterface->isScalable_0()) {
            if ($this->isPortraitWH_2($aLastWidth, $aLastHeight)) {
                if ((\JR::f32($aLastHeight) > $this->scaleLargestTo)) {
                    $this->displayRatio = \JR::f32(\JR::ddiv($this->scaleLargestTo, \JR::f32($aLastHeight)));
                    $this->ratio = \JR::f32(\JR::ddiv(\JR::f32($aLastHeight), $this->scaleLargestTo));
                    $stringMaker->delete_2(0, $stringMaker->length_0());
                    $this->logUtil->putF_3($stringMaker->append_1($this->ADJUSTING_FOR_SCALING_IN_PORTRAIT)->appendfloat_1($this->displayRatio)->toString_0(), $this, $this->SET_LAST_SIZE_METHOD_NAME);
                    $aLastWidth = \JR::d2i((\JR::f32(\JR::f32($aLastWidth) * $this->displayRatio)));
                    $aLastHeight = \JR::d2i((\JR::f32(\JR::f32($aLastHeight) * $this->displayRatio)));
                    $this->scalableListener->scale_1($this->ratio);
                } else {
                    $this->ratio = \JR::f32(1.0);
                    $this->scalableListener->scale_1($this->ratio);
                }
            } else {
                if ((\JR::f32($aLastWidth) > $this->scaleLargestTo)) {
                    $this->displayRatio = \JR::f32(\JR::ddiv($this->scaleLargestTo, \JR::f32($aLastWidth)));
                    $this->ratio = \JR::f32(\JR::ddiv(\JR::f32($aLastWidth), $this->scaleLargestTo));
                    $stringMaker->delete_2(0, $stringMaker->length_0());
                    $this->logUtil->putF_3($stringMaker->append_1($this->ADJUSTING_FOR_SCALING_IN_LANDSCAPE)->appendfloat_1($this->displayRatio)->toString_0(), $this, $this->SET_LAST_SIZE_METHOD_NAME);
                    $aLastWidth = \JR::d2i((\JR::f32(\JR::f32($aLastWidth) * $this->displayRatio)));
                    $aLastHeight = \JR::d2i((\JR::f32(\JR::f32($aLastHeight) * $this->displayRatio)));
                    $this->scalableListener->scale_1($this->ratio);
                } else {
                    $this->ratio = \JR::f32(1.0);
                    $this->scalableListener->scale_1($this->ratio);
                }
            }
        }
        $stringMaker->delete_2(0, $stringMaker->length_0());
        $this->logUtil->putF_3($stringMaker->append_1($this->LAST_WIDTH)->appendint_1($aLastWidth)->append_1($this->LAST_HEIGHT)->appendint_1($aLastHeight)->toString_0(), $this, $this->SET_LAST_SIZE_METHOD_NAME);
        $this->xOffset = \JR::i32($aFullWidth - $aLastWidth);
        $this->yOffset = \JR::i32($aFullHeight - $aLastHeight);
        $this->left = $this->scalableListener->getLeft_1($this->xOffset);
        $this->top = $this->scalableListener->getTop_1($this->yOffset);
        $this->full[$this->WIDTH] = $aFullWidth;
        $this->full[$this->HEIGHT] = $aFullHeight;
        $this->last[$this->WIDTH] = $aLastWidth;
        $this->lastHalf[$this->WIDTH] = (\JR::shr($this->last[$this->WIDTH], 1));
        $this->last[$this->HEIGHT] = $aLastHeight;
        $this->lastHalf[$this->HEIGHT] = (\JR::shr($this->last[$this->HEIGHT], 1));
        \org\allbinary\graphics\threed\SWTJOGLProcessor::getInstance_0()->setCustom_3($aLastWidth, $aLastHeight, $this->ratio);
        $this->add_1($this->SET_LAST_SIZE_METHOD_NAME);
    }
    public function isPortraitWH_2($lastWidth, $lastHeight) {
        if (($lastHeight > $lastWidth)) {
            return true;
        } else {
            return false;
        }
    }
    public function isPortrait_0() {
        return $this->isPortraitWH_2($this->last[$this->WIDTH], $this->last[$this->HEIGHT]);
    }
    public function add_1($reason) {
        $stringMaker = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $this->logUtil->putF_3($stringMaker->append_1($this->REASON)->append_1($reason)->toString_0(), $this, $this->FIRE_METHOD_NAME);
        $stringMaker->delete_2(0, $stringMaker->length_0());
        $this->logUtil->putF_3($this->toStringAppend_1($stringMaker), $this, $this->FIRE_METHOD_NAME);
        $this->list->add_1($reason);
    }
    public function process_0() {
        try {
            if (($this->list->size_0() > 0)) {
                $this->processForced_0();
            }
            $this->list->clear_0();
        } catch (\Throwable $jxN83361) {
            $jcN83361 = \JR::caught($jxN83361);
            if (($jcN83361 instanceof \java\lang\Exception)) {
                $e = $jcN83361;
            \org\allbinary\logic\communication\log\PreLogUtil::putOE_4($this->commonStrings->EXCEPTION, $this, $this->FIRE_METHOD_NAME, $e);
            } else {
                throw $jxN83361;
            }
        }
    }
    public function processForced_0() {
        try {
            $swtJOGLProcessor = \org\allbinary\graphics\threed\SWTJOGLProcessor::getInstance_0();
            $swtJOGLProcessor->clear_0();
            \org\allbinary\graphics\displayable\event\DisplayChangeEventHandler::getInstance_0()->fireEvent_1($this->displayChangeEvent);
            \org\allbinary\graphics\displayable\event\LastDisplayChangeEventHandler::getInstance_0()->fireEvent_1($this->displayChangeEvent);
            $swtJOGLProcessor->onSurfaceChanged_0();
        } catch (\Throwable $jxN83570) {
            $jcN83570 = \JR::caught($jxN83570);
            if (($jcN83570 instanceof \java\lang\Exception)) {
                $e = $jcN83570;
            \org\allbinary\logic\communication\log\PreLogUtil::putOE_4($this->commonStrings->EXCEPTION, $this, $this->FIRE_METHOD_NAME, $e);
            } else {
                throw $jxN83570;
            }
        }
    }
    public function update_2($displayable, $reason) {
        $aLastWidth = $displayable->getWidth_0();
        $aLastHeight = $displayable->getHeight_0();
        $aFullWidth = $aLastWidth;
        $aFullHeight = $aLastHeight;
        $stringMaker = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $this->logUtil->putF_3($stringMaker->append_1(\org\allbinary\string\CommonLabels::getInstance_0()->START_LABEL)->append_1($reason)->append_1($this->LAST_WIDTH)->appendint_1($aLastWidth)->append_1($this->LAST_HEIGHT)->appendint_1($aLastHeight)->append_1($this->commonSeps->SPACE)->append_1($this->toString_0())->toString_0(), $this, $this->commonStrings->UPDATE);
        if ((($aLastWidth > 0) && ($aLastHeight > 0))) {
            $features = \org\allbinary\game\configuration\feature\Features::getInstance_0();
            $openGLFeatureFactory = \org\allbinary\graphics\opengles\OpenGLFeatureFactory::getInstance_0();
            if ((((!$features->isDefault_1($openGLFeatureFactory->OPENGL)) || ($this->last[$this->WIDTH] != $aLastWidth)) || ($this->last[$this->HEIGHT] != $aLastHeight))) {
                $stringMaker->delete_2(0, $stringMaker->length_0());
                $this->logUtil->putF_3($stringMaker->append_1($this->UPDATE_FROM_ORIENTATION_CHANGE)->toString_0(), $this, $this->commonStrings->UPDATE);
                $operatingSystemInterface = \org\allbinary\logic\system\os\OperatingSystemFactory::getInstance_0()->getOperatingSystemInstance_0();
                if ($operatingSystemInterface->isOverScan_0()) {
                    $aLastWidth = \JR::idiv(\JR::i32($aLastWidth * $operatingSystemInterface->getOverScanXPercent_0()), 100);
                    $aLastHeight = \JR::idiv(\JR::i32($aLastHeight * $operatingSystemInterface->getOverScanYPercent_0()), 100);
                }
                if ($operatingSystemInterface->isScalable_0()) {
                    if ($this->isPortraitWH_2($aLastWidth, $aLastHeight)) {
                        if ((\JR::f32($aLastHeight) > $this->scaleLargestTo)) {
                            $this->displayRatio = \JR::f32(\JR::ddiv($this->scaleLargestTo, \JR::f32($aLastHeight)));
                            $this->ratio = \JR::f32(\JR::ddiv(\JR::f32($aLastHeight), $this->scaleLargestTo));
                            $stringMaker->delete_2(0, $stringMaker->length_0());
                            $this->logUtil->putF_3($stringMaker->append_1($this->ADJUSTING_FOR_SCALING_IN_PORTRAIT)->appendfloat_1($this->displayRatio)->toString_0(), $this, $this->commonStrings->UPDATE);
                            $aLastWidth = \JR::d2i((\JR::f32(\JR::f32($aLastWidth) * $this->displayRatio)));
                            $aLastHeight = \JR::d2i((\JR::f32(\JR::f32($aLastHeight) * $this->displayRatio)));
                            $this->scalableListener->scale_1($this->ratio);
                        } else {
                            $this->ratio = \JR::f32(1.0);
                            $this->scalableListener->scale_1($this->ratio);
                        }
                    } else {
                        if ((\JR::f32($aLastWidth) > $this->scaleLargestTo)) {
                            $this->displayRatio = \JR::f32(\JR::ddiv($this->scaleLargestTo, \JR::f32($aLastWidth)));
                            $this->ratio = \JR::f32(\JR::ddiv(\JR::f32($aLastWidth), $this->scaleLargestTo));
                            $stringMaker->delete_2(0, $stringMaker->length_0());
                            $this->logUtil->putF_3($stringMaker->append_1($this->ADJUSTING_FOR_SCALING_IN_LANDSCAPE)->appendfloat_1($this->displayRatio)->toString_0(), $this, $this->commonStrings->UPDATE);
                            $aLastWidth = \JR::d2i((\JR::f32(\JR::f32($aLastWidth) * $this->displayRatio)));
                            $aLastHeight = \JR::d2i((\JR::f32(\JR::f32($aLastHeight) * $this->displayRatio)));
                            $this->scalableListener->scale_1($this->ratio);
                        } else {
                            $this->ratio = \JR::f32(1.0);
                            $this->scalableListener->scale_1($this->ratio);
                        }
                    }
                }
                $stringMaker->delete_2(0, $stringMaker->length_0());
                $this->logUtil->putF_3($stringMaker->append_1($this->UPDATE_FROM_ORIENTATION_CHANGE)->append_1($this->LAST_WIDTH)->appendint_1($aLastWidth)->append_1($this->LAST_HEIGHT)->appendint_1($aLastHeight)->toString_0(), $this, $this->commonStrings->UPDATE);
                $this->xOffset = \JR::i32($aFullWidth - $aLastWidth);
                $this->yOffset = \JR::i32($aFullHeight - $aLastHeight);
                $this->left = $this->scalableListener->getLeft_1($this->xOffset);
                $this->top = $this->scalableListener->getTop_1($this->yOffset);
                $this->full[$this->WIDTH] = $aFullWidth;
                $this->full[$this->HEIGHT] = $aFullHeight;
                $this->last[$this->WIDTH] = $aLastWidth;
                $this->lastHalf[$this->WIDTH] = (\JR::shr($this->last[$this->WIDTH], 1));
                $this->last[$this->HEIGHT] = $aLastHeight;
                $this->lastHalf[$this->HEIGHT] = (\JR::shr($this->last[$this->HEIGHT], 1));
                \org\allbinary\graphics\threed\SWTJOGLProcessor::getInstance_0()->setCustom_3($aLastWidth, $aLastHeight, $this->ratio);
                $this->add_1($this->commonStrings->UPDATE);
            }
        }
    }
    public function toString_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        return $this->toStringAppend_1($stringBuffer);
    }
    public function toStringAppend_1($stringBuffer) {
        $stringBuffer->append_1($this->DISPLAY_INFO);
        $stringBuffer->append_1($this->FULL);
        $stringBuffer->append_1($this->commonLabels->WIDTH_LABEL);
        $stringBuffer->appendint_1($this->full[$this->WIDTH]);
        $stringBuffer->append_1($this->commonSeps->SPACE);
        $stringBuffer->append_1($this->FULL);
        $stringBuffer->append_1($this->commonLabels->HEIGHT_LABEL);
        $stringBuffer->appendint_1($this->full[$this->HEIGHT]);
        $stringBuffer->append_1($this->commonSeps->SPACE);
        $stringBuffer->append_1($this->LAST);
        $stringBuffer->append_1($this->commonLabels->WIDTH_LABEL);
        $stringBuffer->appendint_1($this->last[$this->WIDTH]);
        $stringBuffer->append_1($this->commonSeps->SPACE);
        $stringBuffer->append_1($this->LAST);
        $stringBuffer->append_1($this->commonLabels->HEIGHT_LABEL);
        $stringBuffer->appendint_1($this->last[$this->HEIGHT]);
        $stringBuffer->append_1($this->commonSeps->SPACE);
        $stringBuffer->append_1($this->LAST_HALF);
        $stringBuffer->append_1($this->commonLabels->WIDTH_LABEL);
        $stringBuffer->appendint_1($this->lastHalf[$this->WIDTH]);
        $stringBuffer->append_1($this->commonSeps->SPACE);
        $stringBuffer->append_1($this->LAST_HALF);
        $stringBuffer->append_1($this->commonLabels->HEIGHT_LABEL);
        $stringBuffer->appendint_1($this->lastHalf[$this->HEIGHT]);
        $stringBuffer->append_1($this->commonSeps->SPACE);
        $stringBuffer->append_1(($this->isPortrait_0() ? $this->PORTRAIT : $this->LANDSCAPE));
        return $stringBuffer->toString_0();
    }
    public function getTop_0() {
        return $this->top;
    }
    public function getLeft_0() {
        return $this->left;
    }
    public function getLastWidth_0() {
        return $this->last[$this->WIDTH];
    }
    public function getLastHeight_0() {
        return $this->last[$this->HEIGHT];
    }
    public function getLastHalfWidth_0() {
        return $this->lastHalf[$this->WIDTH];
    }
    public function getLastHalfHeight_0() {
        return $this->lastHalf[$this->HEIGHT];
    }
    public function getCustomLastWidth_0() {
        return $this->last[$this->CUSTOM_WIDTH];
    }
    public function getCustomLastHeight_0() {
        return $this->last[$this->CUSTOM_HEIGHT];
    }
    public function getRawLastWidth_0() {
        return $this->last[$this->WIDTH];
    }
    public function getRawLastHeight_0() {
        return $this->last[$this->HEIGHT];
    }
    public function setCustom_2($width, $height) {
        $this->last[$this->CUSTOM_WIDTH] = $width;
        $this->lastHalf[$this->CUSTOM_WIDTH] = (\JR::shr($this->last[$this->CUSTOM_WIDTH], 1));
        $this->last[$this->CUSTOM_HEIGHT] = $height;
        $this->lastHalf[$this->CUSTOM_HEIGHT] = (\JR::shr($this->last[$this->CUSTOM_HEIGHT], 1));
    }
    public function setScalableListener_1($scalableListener) {
        $this->scalableListener = $scalableListener;
    }
    public function getScalableListener_0() {
        return $this->scalableListener;
    }
    public function getRatio_0() {
        return $this->ratio;
    }
    public function getDisplayRatio_0() {
        return $this->displayRatio;
    }
    public function setOffset_2($left, $top) {
        $this->left = $left;
    }
    public function getxOffset_0() {
        return $this->xOffset;
    }
    public function getyOffset_0() {
        return $this->yOffset;
    }
}

\org\allbinary\graphics\displayable\DisplayInfoSingleton::jclinit();

