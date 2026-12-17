<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\canvas\transition\progress;

class AndroidBasicTitleProgressBar extends \org\allbinary\graphics\canvas\transition\progress\ProgressCanvas implements \org\allbinary\graphics\displayable\event\DisplayChangeEventListener {
    public $showTitleProgressBarRunnable = null;
    public $dismissTitleProgressBarRunnable = null;
    public $titleProgressDialogPortionSetProgressRunnable = null;
    public $titleProgressDialogSetProgressRunnable = null;
    public $midletActivity = null;
    public $portion = 0;
    public $IMAGE = null;
    public $image = null;
    public $animation = null;
    public static $jci_AndroidBasicTitleProgressBar = false;
    public static $RESOURCE = 'ProgressImage';
    public static $background = 0;

    public static function jclinit() {
        if (self::$jci_AndroidBasicTitleProgressBar) {
            return;
        }
        self::$jci_AndroidBasicTitleProgressBar = true;
    }

    public function initFields_AndroidBasicTitleProgressBar() {
        $this->showTitleProgressBarRunnable = \org\allbinary\thread\NullRunnable::getInstance_0();
        $this->dismissTitleProgressBarRunnable = \org\allbinary\thread\NullRunnable::getInstance_0();
        $this->titleProgressDialogPortionSetProgressRunnable = \org\allbinary\thread\NullRunnable::getInstance_0();
        $this->titleProgressDialogSetProgressRunnable = \org\allbinary\thread\NullRunnable::getInstance_0();
        $this->midletActivity = \org\allbinary\AndroidUtil::$NULL_ACTIVITY;
        $this->portion = 0;
        $this->IMAGE = \JR::newArray(4, null);
        $this->image = \javax\microedition\lcdui\NullImage::$NULL_IMAGE;
        $this->animation = \org\allbinary\animation\NullAnimationFactory::getFactoryInstance_0()->getInstance_1(0);
        return $this;
    }
    public function jinit_AndroidBasicTitleProgressBar_3($title, $backgroundBasicColor, $foregroundBasicColor) {
        $this->jinit_ProgressCanvas_3($title, $backgroundBasicColor, $foregroundBasicColor);
        $this->initFields_AndroidBasicTitleProgressBar();
        $this->init_0();
        \org\allbinary\graphics\displayable\event\DisplayChangeEventHandler::getInstance_0()->addListenerInterface_1($this);
        $size = \count($this->IMAGE);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $this->IMAGE[$index] = \javax\microedition\lcdui\NullImage::$NULL_IMAGE;
        }
        return $this;
    }
    public function init_0() {
        try {
            if ((self::$background != 0)) {
                \org\allbinary\data\resource\ResourceUtil::getInstance_0()->addResource_2(self::$RESOURCE, \JR::box('Integer', self::$background));
                \org\allbinary\image\GameFeatureImageCacheFactory::init_0();
                $this->image = \org\allbinary\image\ImageCacheFactory::getInstance_0()->getWithKey_1(self::$RESOURCE);
            }
        } catch (\Throwable $jxN87014) {
            $jcN87014 = \JR::caught($jxN87014);
            if (($jcN87014 instanceof \java\lang\Exception)) {
                $e = $jcN87014;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->INIT, $e);
            } else {
                throw $jxN87014;
            }
        }
    }
    public function initActivity_1($activity) {
        try {
            if (($this->midletActivity !== $activity)) {
                $this->midletActivity = $activity;
                $this->showTitleProgressBarRunnable = (new \org\allbinary\graphics\canvas\transition\progress\ShowTitleProgressBarRunnable())->jinit_ShowTitleProgressBarRunnable_2($this->midletActivity, $this);
                $this->dismissTitleProgressBarRunnable = (new \org\allbinary\graphics\canvas\transition\progress\DismissTitleProgressBarRunnable())->jinit_DismissTitleProgressBarRunnable_2($this->midletActivity, $this);
                $this->titleProgressDialogSetProgressRunnable = (new \org\allbinary\graphics\canvas\transition\progress\TitleProgressBarSetProgressRunnable())->jinit_TitleProgressBarSetProgressRunnable_2($this->midletActivity, $this);
                $this->titleProgressDialogPortionSetProgressRunnable = (new \org\allbinary\graphics\canvas\transition\progress\TitleProgressBarPortionSetProgressRunnable())->jinit_TitleProgressBarPortionSetProgressRunnable_2($this->midletActivity, $this);
                $this->loadProgressImages_0();
            }
            $this->updateCurrent_0();
        } catch (\Throwable $jxN87354) {
            $jcN87354 = \JR::caught($jxN87354);
            if (($jcN87354 instanceof \java\lang\Exception)) {
                $e = $jcN87354;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->INIT, $e);
            } else {
                throw $jxN87354;
            }
        }
    }
    public function updateCurrent_0() {
        try {
            if ((!$this->isBackground_0())) {
                $this->animation = \org\allbinary\animation\NullAnimationFactory::getFactoryInstance_0()->getInstance_1(0);
            } else if ((self::$background != 0)) {
                $displayInfo = \org\allbinary\graphics\displayable\DisplayInfoSingleton::getInstance_0();
                $currentImage = null;
                if ($displayInfo->isPortrait_0()) {
                    $currentImage = $this->getImage_1(0);
                } else {
                    $currentImage = $this->getImage_1(2);
                }
                if (($currentImage === null)) {
                    $this->animation = \org\allbinary\animation\NullAnimationFactory::getFactoryInstance_0()->getInstance_1(0);
                } else {
                    $this->animation = (new \org\allbinary\animation\image\ImageAnimation())->jinit_ImageAnimation_2($currentImage, \org\allbinary\animation\AnimationBehavior::getInstance_0());
                }
            }
        } catch (\Throwable $jxN87806) {
            $jcN87806 = \JR::caught($jxN87806);
            if (($jcN87806 instanceof \java\lang\Exception)) {
                $e = $jcN87806;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->UPDATE, $e);
            } else {
                throw $jxN87806;
            }
        }
    }
    public function onEvent_1($eventObject) {
        \org\allbinary\logic\communication\log\ForcedLogUtil::log_2(\org\allbinary\logic\util\event\EventStrings::getInstance_0()->PERFORMANCE_MESSAGE, $this);
    }
    public function onDisplayChangeEvent_1($displayChangeEvent) {
        try {
            $this->loadProgressImages_0();
            $this->updateCurrent_0();
        } catch (\Throwable $jxN88488) {
            $jcN88488 = \JR::caught($jxN88488);
            if (($jcN88488 instanceof \java\lang\Exception)) {
                $e = $jcN88488;
            $this->logUtil->putF_3((\JR::s($this->commonStrings->EXCEPTION_LABEL) . \JR::s(\org\allbinary\logic\java\exception\ExceptionUtil::getInstance_0()->getStackTrace_1($e))), $this, $this->canvasStrings->ON_DISPLAY_CHANGE_EVENT);
            $this->animation = \org\allbinary\animation\NullAnimationFactory::getFactoryInstance_0()->getInstance_1(0);
            } else {
                throw $jxN88488;
            }
        }
    }
    public function loadProgressImages_0() {
        try {
            $displayInfo = \org\allbinary\graphics\displayable\DisplayInfoSingleton::getInstance_0();
            $lastWidth = $displayInfo->getLastWidth_0();
            $lastHeight = $displayInfo->getLastHeight_0();
            if ($displayInfo->isPortraitWH_2($lastWidth, $lastHeight)) {
                $this->setImages_3(0, $lastWidth, $lastHeight);
            } else {
                $this->setImages_3(2, $lastWidth, $lastHeight);
            }
        } catch (\Throwable $jxN88775) {
            $jcN88775 = \JR::caught($jxN88775);
            if (($jcN88775 instanceof \java\lang\IllegalArgumentException)) {
                $e = $jcN88775;
            $this->logUtil->putF_3(('IllegalArgumentException ' . \JR::s(\org\allbinary\logic\java\exception\ExceptionUtil::getInstance_0()->getStackTrace_1($e))), $this, 'loadProgressImages');
            $this->animation = \org\allbinary\animation\NullAnimationFactory::getFactoryInstance_0()->getInstance_1(0);
            } else if (($jcN88775 instanceof \java\lang\Exception)) {
                $e = $jcN88775;
            $this->logUtil->putF_3((\JR::s($this->commonStrings->EXCEPTION_LABEL) . \JR::s(\org\allbinary\logic\java\exception\ExceptionUtil::getInstance_0()->getStackTrace_1($e))), $this, 'loadProgressImages');
            $this->animation = \org\allbinary\animation\NullAnimationFactory::getFactoryInstance_0()->getInstance_1(0);
            } else {
                throw $jxN88775;
            }
        }
    }
    public function isInitialized_0() {
        if ((!\JR::same($this->midletActivity, \org\allbinary\AndroidUtil::$NULL_ACTIVITY))) {
            return true;
        } else {
            return false;
        }
    }
    public function start_0() {
        try {
            $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->START_METHOD_NAME);
            parent::start_0();
            $this->midletActivity->runOnUiThread_1($this->showTitleProgressBarRunnable);
        } catch (\Throwable $jxN89489) {
            $jcN89489 = \JR::caught($jxN89489);
            if (($jcN89489 instanceof \java\lang\Exception)) {
                $e = $jcN89489;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->START_METHOD_NAME, $e);
            } else {
                throw $jxN89489;
            }
        }
    }
    public function end_0() {
        try {
            $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->END_METHOD_NAME);
            $this->midletActivity->runOnUiThread_1($this->dismissTitleProgressBarRunnable);
            parent::end_0();
        } catch (\Throwable $jxN89762) {
            $jcN89762 = \JR::caught($jxN89762);
            if (($jcN89762 instanceof \java\lang\Exception)) {
                $e = $jcN89762;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->END_METHOD_NAME, $e);
            } else {
                throw $jxN89762;
            }
        }
    }
    public function addEarlyPortion_3($value, $text, $index) {
        try {
            $this->portion = $value;
            parent::addEarlyPortion_3($value, $text, $index);
            if ((!\JR::same($this->midletActivity, \org\allbinary\AndroidUtil::$NULL_ACTIVITY))) {
                $this->midletActivity->runOnUiThread_1($this->titleProgressDialogPortionSetProgressRunnable);
            }
        } catch (\Throwable $jxN90035) {
            $jcN90035 = \JR::caught($jxN90035);
            if (($jcN90035 instanceof \java\lang\Exception)) {
                $e = $jcN90035;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->ADD_PORTION, $e);
            } else {
                throw $jxN90035;
            }
        }
    }
    public function addPortion_3($value, $text, $index) {
        try {
            $this->portion = $value;
            parent::addPortion_3($value, $text, $index);
            $this->midletActivity->runOnUiThread_1($this->titleProgressDialogPortionSetProgressRunnable);
        } catch (\Throwable $jxN90381) {
            $jcN90381 = \JR::caught($jxN90381);
            if (($jcN90381 instanceof \java\lang\Exception)) {
                $e = $jcN90381;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->ADD_PORTION, $e);
            } else {
                throw $jxN90381;
            }
        }
    }
    public function addNormalPortion_2($value, $text) {
        try {
            $this->portion = $value;
            parent::addNormalPortion_2($value, $text);
            $this->midletActivity->runOnUiThread_1($this->titleProgressDialogPortionSetProgressRunnable);
        } catch (\Throwable $jxN90684) {
            $jcN90684 = \JR::caught($jxN90684);
            if (($jcN90684 instanceof \java\lang\Exception)) {
                $e = $jcN90684;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->ADD_PORTION, $e);
            } else {
                throw $jxN90684;
            }
        }
    }
    public function setValue_1($value) {
        try {
            parent::setValue_1($value);
            $this->midletActivity->runOnUiThread_1($this->titleProgressDialogSetProgressRunnable);
        } catch (\Throwable $jxN90966) {
            $jcN90966 = \JR::caught($jxN90966);
            if (($jcN90966 instanceof \java\lang\Exception)) {
                $e = $jcN90966;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'setValue', $e);
            } else {
                throw $jxN90966;
            }
        }
    }
    public function waitUntilDisplayed_0() {
    }
    public function setImages_3($index, $lastWidth, $lastHeight) {
        $image = $this->image;
        if ((!\JR::same($image, \javax\microedition\lcdui\NullImage::$NULL_IMAGE))) {
            if (\org\allbinary\game\configuration\feature\Features::getInstance_0()->isFeature_1(\org\allbinary\game\configuration\feature\MainFeatureFactory::getInstance_0()->FULL_SCREEN)) {
                if ((\JR::same($this->IMAGE[$index], \javax\microedition\lcdui\NullImage::$NULL_IMAGE))) {
                    $this->IMAGE[$index] = \org\allbinary\media\image\ImageScaleUtil::getInstance_0()->createImage2_7(\org\allbinary\image\ImageCacheFactory::getInstance_0(), $image, \JR::f32($lastWidth), \JR::f32($image->getWidth_0()), \JR::f32(\JR::f32($lastHeight) - 20.0), \JR::f32($image->getHeight_0()), false);
                }
            } else {
                $nextIndex = \JR::i32($index + 1);
                if ((\JR::same($this->IMAGE[$nextIndex], \javax\microedition\lcdui\NullImage::$NULL_IMAGE))) {
                    $this->IMAGE[$nextIndex] = \org\allbinary\media\image\ImageScaleUtil::getInstance_0()->createImage2_7(\org\allbinary\image\ImageCacheFactory::getInstance_0(), $image, \JR::f32($lastWidth), \JR::f32($image->getWidth_0()), \JR::f32(\JR::f32($lastHeight) - 28.0), \JR::f32($image->getHeight_0()), false);
                }
            }
        }
    }
    public function initOpenGL_1($graphics) {
        $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->INIT);
        $this->image = \org\allbinary\image\GameFeatureImageCacheFactory::getInstance_0()->getWithKey_1(self::$RESOURCE);
        $preResourceImageUtil = \org\allbinary\image\PreResourceImageUtil::getInstance_0();
        $size = \count($this->IMAGE);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            if ((!\JR::same($this->IMAGE[$index], \javax\microedition\lcdui\NullImage::$NULL_IMAGE))) {
                $this->IMAGE[$index] = $preResourceImageUtil->encapsulate_1($this->IMAGE[$index]);
            }
        }
        $this->updateCurrent_0();
    }
    public function update_1($graphics) {
        $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->UPDATE);
        $this->initOpenGL_1($graphics);
        $this->image = \org\allbinary\image\GameFeatureImageCacheFactory::getInstance_0()->getWithKey_1(self::$RESOURCE);
        $preResourceImageUtil = \org\allbinary\image\PreResourceImageUtil::getInstance_0();
        $size = \count($this->IMAGE);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            if ((!\JR::same($this->IMAGE[$index], \javax\microedition\lcdui\NullImage::$NULL_IMAGE))) {
                $preResourceImageUtil->update_2($graphics, $this->IMAGE[$index]);
            }
        }
    }
    public function getImage_1($index) {
        $image = \javax\microedition\lcdui\NullImage::$NULL_IMAGE;
        if (\org\allbinary\game\configuration\feature\Features::getInstance_0()->isFeature_1(\org\allbinary\game\configuration\feature\MainFeatureFactory::getInstance_0()->FULL_SCREEN)) {
            $image = $this->IMAGE[$index];
        } else {
            $image = $this->IMAGE[\JR::i32($index + 1)];
        }
        return $image;
    }
    public function paint2_1($graphics) {
        try {
            $this->animation->paintXY_3($graphics, 0, 20);
            parent::paint2_1($graphics);
        } catch (\Throwable $jxN93198) {
            $jcN93198 = \JR::caught($jxN93198);
            if (($jcN93198 instanceof \java\lang\Exception)) {
                $e = $jcN93198;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->canvasStrings->PAINT, $e);
            } else {
                throw $jxN93198;
            }
        }
    }
    public static function setBackgroundResource_1($background) {
        self::$background = $background;
    }
    public function setBackground_1($background) {
        parent::setBackground_1($background);
        $this->updateCurrent_0();
    }
    public function setPortion_1($portion) {
        $this->portion = $portion;
    }
    public function getPortion_0() {
        return $this->portion;
    }
}

\org\allbinary\graphics\canvas\transition\progress\AndroidBasicTitleProgressBar::jclinit();

