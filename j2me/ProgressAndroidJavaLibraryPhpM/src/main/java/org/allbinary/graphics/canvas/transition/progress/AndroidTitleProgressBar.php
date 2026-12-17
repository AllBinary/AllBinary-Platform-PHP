<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\canvas\transition\progress;

class AndroidTitleProgressBar extends \org\allbinary\graphics\canvas\transition\progress\ProgressCanvas {
    public $showTitleProgressBarRunnable = null;
    public $dismissTitleProgressBarRunnable = null;
    public $progressDialogPortionSetProgressRunnable = null;
    public $progressDialogSetProgressRunnable = null;
    public $progressActivity = null;
    public $portion = 0;
    public static $jci_AndroidTitleProgressBar = false;

    public static function jclinit() {
        if (self::$jci_AndroidTitleProgressBar) {
            return;
        }
        self::$jci_AndroidTitleProgressBar = true;
    }

    public function initFields_AndroidTitleProgressBar() {
        $this->showTitleProgressBarRunnable = (new \org\allbinary\graphics\canvas\transition\progress\AndroidTitleProgressBar_ShowTitleProgressBarRunnable())->jinit_AndroidTitleProgressBar_ShowTitleProgressBarRunnable_1($this, $this);
        $this->dismissTitleProgressBarRunnable = (new \org\allbinary\graphics\canvas\transition\progress\AndroidTitleProgressBar_DismissTitleProgressBarRunnable())->jinit_AndroidTitleProgressBar_DismissTitleProgressBarRunnable_1($this, $this);
        $this->progressDialogPortionSetProgressRunnable = (new \org\allbinary\graphics\canvas\transition\progress\AndroidTitleProgressBar_TitleProgressBarPortionSetProgressRunnable())->jinit_AndroidTitleProgressBar_TitleProgressBarPortionSetProgressRunnable_1($this, $this);
        $this->progressDialogSetProgressRunnable = (new \org\allbinary\graphics\canvas\transition\progress\AndroidTitleProgressBar_TitleProgressBarSetProgressRunnable())->jinit_AndroidTitleProgressBar_TitleProgressBarSetProgressRunnable_1($this, $this);
        $this->progressActivity = \org\allbinary\android\activity\NullProgressActivity::$NULL_PROGRESS_ACTIVITY;
        $this->portion = 0;
        return $this;
    }
    public function jinit_AndroidTitleProgressBar_3($title, $backgroundBasicColor, $foregroundBasicColor) {
        $this->jinit_ProgressCanvas_3($title, $backgroundBasicColor, $foregroundBasicColor);
        $this->initFields_AndroidTitleProgressBar();
        return $this;
    }
    public function init_1_ProgressActivityInterface($activity) {
        $this->progressActivity = $activity;
    }
    public function isInitialized_0() {
        if ((!\JR::same($this->progressActivity, \org\allbinary\android\activity\NullProgressActivity::$NULL_PROGRESS_ACTIVITY))) {
            return true;
        } else {
            return false;
        }
    }
    public function start_0() {
        try {
            $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->START_METHOD_NAME);
            parent::start_0();
            $this->progressActivity->runOnUiThread_1($this->showTitleProgressBarRunnable);
        } catch (\Throwable $jxN82489) {
            $jcN82489 = \JR::caught($jxN82489);
            if (($jcN82489 instanceof \java\lang\Exception)) {
                $e = $jcN82489;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->START_METHOD_NAME, $e);
            } else {
                throw $jxN82489;
            }
        }
    }
    public function end_0() {
        try {
            $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->END_METHOD_NAME);
            $this->progressActivity->runOnUiThread_1($this->dismissTitleProgressBarRunnable);
            parent::end_0();
        } catch (\Throwable $jxN82766) {
            $jcN82766 = \JR::caught($jxN82766);
            if (($jcN82766 instanceof \java\lang\Exception)) {
                $e = $jcN82766;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->END_METHOD_NAME, $e);
            } else {
                throw $jxN82766;
            }
        }
    }
    public function addPortion_3($value, $text, $index) {
        try {
            parent::addPortion_3($value, $text, $index);
            $this->portion = $value;
            $this->progressActivity->runOnUiThread_1($this->progressDialogPortionSetProgressRunnable);
        } catch (\Throwable $jxN83043) {
            $jcN83043 = \JR::caught($jxN83043);
            if (($jcN83043 instanceof \java\lang\Exception)) {
                $e = $jcN83043;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->ADD_PORTION, $e);
            } else {
                throw $jxN83043;
            }
        }
    }
    public function addNormalPortion_2($value, $text) {
        try {
            parent::addNormalPortion_2($value, $text);
            $this->portion = $value;
            $this->progressActivity->runOnUiThread_1($this->progressDialogPortionSetProgressRunnable);
        } catch (\Throwable $jxN83346) {
            $jcN83346 = \JR::caught($jxN83346);
            if (($jcN83346 instanceof \java\lang\Exception)) {
                $e = $jcN83346;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->ADD_PORTION, $e);
            } else {
                throw $jxN83346;
            }
        }
    }
    public function setValue_1($value) {
        try {
            parent::setValue_1($value);
            $this->progressActivity->runOnUiThread_1($this->progressDialogSetProgressRunnable);
        } catch (\Throwable $jxN83628) {
            $jcN83628 = \JR::caught($jxN83628);
            if (($jcN83628 instanceof \java\lang\Exception)) {
                $e = $jcN83628;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'setValue', $e);
            } else {
                throw $jxN83628;
            }
        }
    }
    public function waitUntilDisplayed_0() {
    }
    public function paint_1($graphics) {
    }
    public function init_1_AllBinaryMidlet($a1) {
        return parent::init_1($a1);
    }
    public function init_1($a1) {
        if (\JR::isA($a1, 'ProgressActivityInterface')) {
            return $this->init_1_ProgressActivityInterface($a1);
        }
        if (\JR::isA($a1, 'AllBinaryMidlet')) {
            return $this->init_1_AllBinaryMidlet($a1);
        }
        return $this->init_1_ProgressActivityInterface($a1);
    }
}

class AndroidTitleProgressBar_TitleProgressBarSetProgressRunnable extends \java\lang\Object_ implements \java\lang\Runnable {
    public $jouter = null;
    public $androidTitleProgressBar = null;
    public static $jci_AndroidTitleProgressBar_TitleProgressBarSetProgressRunnable = false;

    public static function jclinit() {
        if (self::$jci_AndroidTitleProgressBar_TitleProgressBarSetProgressRunnable) {
            return;
        }
        self::$jci_AndroidTitleProgressBar_TitleProgressBarSetProgressRunnable = true;
    }

    public function initFields_AndroidTitleProgressBar_TitleProgressBarSetProgressRunnable() {
        return $this;
    }
        public function jinit_AndroidTitleProgressBar_TitleProgressBarSetProgressRunnable_1($jouter, $androidTitleProgressBar) {
            $this->jouter = $jouter;
            $this->jinit_Object_0();
            $this->initFields_AndroidTitleProgressBar_TitleProgressBarSetProgressRunnable();
            $this->androidTitleProgressBar = $androidTitleProgressBar;
            return $this;
        }
        public function run_0() {
            $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            try {
                $value = \JR::d2i($this->androidTitleProgressBar->getValue_0());
                $this->androidTitleProgressBar->progressActivity->onTitleProgressBarSetProgress_1($value);
            } catch (\Throwable $jxN80262) {
                $jcN80262 = \JR::caught($jxN80262);
                if (($jcN80262 instanceof \java\lang\Exception)) {
                    $e = $jcN80262;
                $logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->RUN, $e);
                } else {
                    throw $jxN80262;
                }
            }
        }
}

class AndroidTitleProgressBar_TitleProgressBarPortionSetProgressRunnable extends \java\lang\Object_ implements \java\lang\Runnable {
    public $jouter = null;
    public $androidTitleProgressBar = null;
    public static $jci_AndroidTitleProgressBar_TitleProgressBarPortionSetProgressRunnable = false;

    public static function jclinit() {
        if (self::$jci_AndroidTitleProgressBar_TitleProgressBarPortionSetProgressRunnable) {
            return;
        }
        self::$jci_AndroidTitleProgressBar_TitleProgressBarPortionSetProgressRunnable = true;
    }

    public function initFields_AndroidTitleProgressBar_TitleProgressBarPortionSetProgressRunnable() {
        return $this;
    }
        public function jinit_AndroidTitleProgressBar_TitleProgressBarPortionSetProgressRunnable_1($jouter, $androidTitleProgressBar) {
            $this->jouter = $jouter;
            $this->jinit_Object_0();
            $this->initFields_AndroidTitleProgressBar_TitleProgressBarPortionSetProgressRunnable();
            $this->androidTitleProgressBar = $androidTitleProgressBar;
            return $this;
        }
        public function run_0() {
            $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            try {
                $value = \JR::d2i((($this->androidTitleProgressBar->getValue_0() + \JR::ddiv($this->androidTitleProgressBar->getMaxValue_0(), $this->androidTitleProgressBar->portion))));
                $this->androidTitleProgressBar->progressActivity->onTitleProgressBarSetProgress_1($value);
            } catch (\Throwable $jxN80734) {
                $jcN80734 = \JR::caught($jxN80734);
                if (($jcN80734 instanceof \java\lang\Exception)) {
                    $e = $jcN80734;
                $logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->RUN, $e);
                } else {
                    throw $jxN80734;
                }
            }
        }
}

class AndroidTitleProgressBar_ShowTitleProgressBarRunnable extends \java\lang\Object_ implements \java\lang\Runnable {
    public $jouter = null;
    public $androidTitleProgressBar = null;
    public static $jci_AndroidTitleProgressBar_ShowTitleProgressBarRunnable = false;

    public static function jclinit() {
        if (self::$jci_AndroidTitleProgressBar_ShowTitleProgressBarRunnable) {
            return;
        }
        self::$jci_AndroidTitleProgressBar_ShowTitleProgressBarRunnable = true;
    }

    public function initFields_AndroidTitleProgressBar_ShowTitleProgressBarRunnable() {
        return $this;
    }
        public function jinit_AndroidTitleProgressBar_ShowTitleProgressBarRunnable_1($jouter, $androidTitleProgressBar) {
            $this->jouter = $jouter;
            $this->jinit_Object_0();
            $this->initFields_AndroidTitleProgressBar_ShowTitleProgressBarRunnable();
            $this->androidTitleProgressBar = $androidTitleProgressBar;
            return $this;
        }
        public function run_0() {
            $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            try {
                $maxValue = \JR::d2i($this->androidTitleProgressBar->getMaxValue_0());
                $this->androidTitleProgressBar->progressActivity->onShowTitleProgressBar_2($maxValue, false);
            } catch (\Throwable $jxN81258) {
                $jcN81258 = \JR::caught($jxN81258);
                if (($jcN81258 instanceof \java\lang\Exception)) {
                    $e = $jcN81258;
                $logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->RUN, $e);
                } else {
                    throw $jxN81258;
                }
            }
        }
}

class AndroidTitleProgressBar_DismissTitleProgressBarRunnable extends \java\lang\Object_ implements \java\lang\Runnable {
    public $jouter = null;
    public $androidTitleProgressBar = null;
    public static $jci_AndroidTitleProgressBar_DismissTitleProgressBarRunnable = false;

    public static function jclinit() {
        if (self::$jci_AndroidTitleProgressBar_DismissTitleProgressBarRunnable) {
            return;
        }
        self::$jci_AndroidTitleProgressBar_DismissTitleProgressBarRunnable = true;
    }

    public function initFields_AndroidTitleProgressBar_DismissTitleProgressBarRunnable() {
        return $this;
    }
        public function jinit_AndroidTitleProgressBar_DismissTitleProgressBarRunnable_1($jouter, $androidTitleProgressBar) {
            $this->jouter = $jouter;
            $this->jinit_Object_0();
            $this->initFields_AndroidTitleProgressBar_DismissTitleProgressBarRunnable();
            $this->androidTitleProgressBar = $androidTitleProgressBar;
            return $this;
        }
        public function run_0() {
            $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            try {
                $this->androidTitleProgressBar->progressActivity->onDismissTitleProgressBar_0();
            } catch (\Throwable $jxN81734) {
                $jcN81734 = \JR::caught($jxN81734);
                if (($jcN81734 instanceof \java\lang\Exception)) {
                    $e = $jcN81734;
                $logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->RUN, $e);
                } else {
                    throw $jxN81734;
                }
            }
        }
}

\org\allbinary\graphics\canvas\transition\progress\AndroidTitleProgressBar::jclinit();
\org\allbinary\graphics\canvas\transition\progress\AndroidTitleProgressBar_TitleProgressBarSetProgressRunnable::jclinit();
\org\allbinary\graphics\canvas\transition\progress\AndroidTitleProgressBar_TitleProgressBarPortionSetProgressRunnable::jclinit();
\org\allbinary\graphics\canvas\transition\progress\AndroidTitleProgressBar_ShowTitleProgressBarRunnable::jclinit();
\org\allbinary\graphics\canvas\transition\progress\AndroidTitleProgressBar_DismissTitleProgressBarRunnable::jclinit();

