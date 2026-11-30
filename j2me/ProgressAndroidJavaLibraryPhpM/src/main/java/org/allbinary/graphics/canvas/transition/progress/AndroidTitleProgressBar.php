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
        $this->showTitleProgressBarRunnable = (new \org\allbinary\graphics\canvas\transition\progress\AndroidTitleProgressBar_ShowTitleProgressBarRunnable())->jinit_AndroidTitleProgressBar_ShowTitleProgressBarRunnable_1($this);
        $this->dismissTitleProgressBarRunnable = (new \org\allbinary\graphics\canvas\transition\progress\AndroidTitleProgressBar_DismissTitleProgressBarRunnable())->jinit_AndroidTitleProgressBar_DismissTitleProgressBarRunnable_1($this);
        $this->progressDialogPortionSetProgressRunnable = (new \org\allbinary\graphics\canvas\transition\progress\AndroidTitleProgressBar_TitleProgressBarPortionSetProgressRunnable())->jinit_AndroidTitleProgressBar_TitleProgressBarPortionSetProgressRunnable_1($this);
        $this->progressDialogSetProgressRunnable = (new \org\allbinary\graphics\canvas\transition\progress\AndroidTitleProgressBar_TitleProgressBarSetProgressRunnable())->jinit_AndroidTitleProgressBar_TitleProgressBarSetProgressRunnable_1($this);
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
        } catch (\Throwable $jxN82315) {
            $jcN82315 = \JR::caught($jxN82315);
            if (($jcN82315 instanceof \java\lang\Exception)) {
                $e = $jcN82315;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->START_METHOD_NAME, $e);
            } else {
                throw $jxN82315;
            }
        }
    }
    public function end_0() {
        try {
            $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->END_METHOD_NAME);
            $this->progressActivity->runOnUiThread_1($this->dismissTitleProgressBarRunnable);
            parent::end_0();
        } catch (\Throwable $jxN82592) {
            $jcN82592 = \JR::caught($jxN82592);
            if (($jcN82592 instanceof \java\lang\Exception)) {
                $e = $jcN82592;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->END_METHOD_NAME, $e);
            } else {
                throw $jxN82592;
            }
        }
    }
    public function addPortion_3($value, $text, $index) {
        try {
            parent::addPortion_3($value, $text, $index);
            $this->portion = $value;
            $this->progressActivity->runOnUiThread_1($this->progressDialogPortionSetProgressRunnable);
        } catch (\Throwable $jxN82869) {
            $jcN82869 = \JR::caught($jxN82869);
            if (($jcN82869 instanceof \java\lang\Exception)) {
                $e = $jcN82869;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->ADD_PORTION, $e);
            } else {
                throw $jxN82869;
            }
        }
    }
    public function addNormalPortion_2($value, $text) {
        try {
            parent::addNormalPortion_2($value, $text);
            $this->portion = $value;
            $this->progressActivity->runOnUiThread_1($this->progressDialogPortionSetProgressRunnable);
        } catch (\Throwable $jxN83172) {
            $jcN83172 = \JR::caught($jxN83172);
            if (($jcN83172 instanceof \java\lang\Exception)) {
                $e = $jcN83172;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->ADD_PORTION, $e);
            } else {
                throw $jxN83172;
            }
        }
    }
    public function setValue_1($value) {
        try {
            parent::setValue_1($value);
            $this->progressActivity->runOnUiThread_1($this->progressDialogSetProgressRunnable);
        } catch (\Throwable $jxN83454) {
            $jcN83454 = \JR::caught($jxN83454);
            if (($jcN83454 instanceof \java\lang\Exception)) {
                $e = $jcN83454;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'setValue', $e);
            } else {
                throw $jxN83454;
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
        public function jinit_AndroidTitleProgressBar_TitleProgressBarSetProgressRunnable_1($androidTitleProgressBar) {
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
            } catch (\Throwable $jxN80088) {
                $jcN80088 = \JR::caught($jxN80088);
                if (($jcN80088 instanceof \java\lang\Exception)) {
                    $e = $jcN80088;
                $logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->RUN, $e);
                } else {
                    throw $jxN80088;
                }
            }
        }
}

class AndroidTitleProgressBar_TitleProgressBarPortionSetProgressRunnable extends \java\lang\Object_ implements \java\lang\Runnable {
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
        public function jinit_AndroidTitleProgressBar_TitleProgressBarPortionSetProgressRunnable_1($androidTitleProgressBar) {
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
            } catch (\Throwable $jxN80560) {
                $jcN80560 = \JR::caught($jxN80560);
                if (($jcN80560 instanceof \java\lang\Exception)) {
                    $e = $jcN80560;
                $logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->RUN, $e);
                } else {
                    throw $jxN80560;
                }
            }
        }
}

class AndroidTitleProgressBar_ShowTitleProgressBarRunnable extends \java\lang\Object_ implements \java\lang\Runnable {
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
        public function jinit_AndroidTitleProgressBar_ShowTitleProgressBarRunnable_1($androidTitleProgressBar) {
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
            } catch (\Throwable $jxN81084) {
                $jcN81084 = \JR::caught($jxN81084);
                if (($jcN81084 instanceof \java\lang\Exception)) {
                    $e = $jcN81084;
                $logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->RUN, $e);
                } else {
                    throw $jxN81084;
                }
            }
        }
}

class AndroidTitleProgressBar_DismissTitleProgressBarRunnable extends \java\lang\Object_ implements \java\lang\Runnable {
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
        public function jinit_AndroidTitleProgressBar_DismissTitleProgressBarRunnable_1($androidTitleProgressBar) {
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
            } catch (\Throwable $jxN81560) {
                $jcN81560 = \JR::caught($jxN81560);
                if (($jcN81560 instanceof \java\lang\Exception)) {
                    $e = $jcN81560;
                $logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->RUN, $e);
                } else {
                    throw $jxN81560;
                }
            }
        }
}

\org\allbinary\graphics\canvas\transition\progress\AndroidTitleProgressBar::jclinit();
\org\allbinary\graphics\canvas\transition\progress\AndroidTitleProgressBar_TitleProgressBarSetProgressRunnable::jclinit();
\org\allbinary\graphics\canvas\transition\progress\AndroidTitleProgressBar_TitleProgressBarPortionSetProgressRunnable::jclinit();
\org\allbinary\graphics\canvas\transition\progress\AndroidTitleProgressBar_ShowTitleProgressBarRunnable::jclinit();
\org\allbinary\graphics\canvas\transition\progress\AndroidTitleProgressBar_DismissTitleProgressBarRunnable::jclinit();

