<?php
// Generated Code Do Not Modify
namespace org\allbinary\canvas;

class AndroidGameStatistics extends \org\allbinary\canvas\BaseGameStatistics {
    public $view = null;
    public $totalOnDraws = 0;
    public $ANDROID_STRING_ARRAY = null;
    public $TOTAL_ONDRAWS = null;
    public $ONDRAWS_RATE = null;
    public static $jci_AndroidGameStatistics = false;

    public static function jclinit() {
        if (self::$jci_AndroidGameStatistics) {
            return;
        }
        self::$jci_AndroidGameStatistics = true;
    }

    public function initFields_AndroidGameStatistics() {
        $this->view = \org\allbinary\android\view\BaseViewWrapper::$NULL_VIEW_WRAPPER;
        $this->ANDROID_STRING_ARRAY = \JR::newArray(14, null);
        $this->TOTAL_ONDRAWS = ' Total onDraws: ';
        $this->ONDRAWS_RATE = ' onDraws(/10) Sec: ';
        return $this;
    }
    public function jinit_AndroidGameStatistics_0() {
        $this->jinit_BaseGameStatistics_0();
        $this->initFields_AndroidGameStatistics();
        $stringUtil = \org\allbinary\logic\string\StringUtil::getInstance_0();
        $index = 0;
        for (; ($index < \count($this->ANDROID_STRING_ARRAY)); $index = \JR::i32($index + 1)) {
            $this->ANDROID_STRING_ARRAY[$index] = $stringUtil->EMPTY_STRING;
        }
        return $this;
    }
    public function initView_1($view) {
        parent::init_0();
        $this->view = (new \org\allbinary\android\view\ViewWrapper())->jinit_ViewWrapper_1($view);
        $this->totalOnDraws = 0;
    }
    public function process_0() {
        $this->view->postInvalidate_0();
    }
    public function nextOnDraw_0() {
        $this->totalOnDraws = \JR::ladd($this->totalOnDraws, +1);
    }
    public function toStringArray_0() {
        $stringArray = parent::toStringArray_0();
        $index = 0;
        for (; ($index < \count($stringArray)); $index = \JR::i32($index + 1)) {
            $this->ANDROID_STRING_ARRAY[$index] = $stringArray[$index];
        }
        $totalTime = $this->getTimeDelayHelper_0()->getElapsed_1($this->gameTickTimeDelayHelper->startTime);
        $totalTime = (\JR::ldiv($totalTime, 10000));
        $this->ANDROID_STRING_ARRAY[10] = $this->TOTAL_ONDRAWS;
        $this->ANDROID_STRING_ARRAY[11] = \java\lang\Long::toString_1($this->totalOnDraws);
        $this->ANDROID_STRING_ARRAY[12] = $this->ONDRAWS_RATE;
        $this->ANDROID_STRING_ARRAY[13] = \java\lang\Long::toString_1(\JR::ldiv($this->totalOnDraws, $totalTime));
        return $this->ANDROID_STRING_ARRAY;
    }
    public function toString_0() {
        $totalTime = $this->getTimeDelayHelper_0()->getElapsed_1($this->gameTickTimeDelayHelper->startTime);
        $totalTime = (\JR::ldiv($totalTime, 1000));
        if (($totalTime > 0)) {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1(parent::toStringAt_1($totalTime));
            if (($this->totalOnDraws > 0)) {
                $stringBuffer->append_1($this->TOTAL_ONDRAWS);
                $stringBuffer->append_1(\java\lang\Long::toString_1($this->totalOnDraws));
                $stringBuffer->append_1($this->ONDRAWS_RATE);
                $drawsOverTime = \java\lang\Long::toString_1(\JR::ldiv($this->totalOnDraws, $totalTime));
                $stringBuffer->append_1($drawsOverTime);
            }
            return $stringBuffer->toString_0();
        } else {
            return $this->NOT;
        }
    }
}

\org\allbinary\canvas\AndroidGameStatistics::jclinit();

