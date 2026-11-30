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
        } catch (\Throwable $jxN86632) {
            $jcN86632 = \JR::caught($jxN86632);
            if (($jcN86632 instanceof \java\lang\Exception)) {
                $e = $jcN86632;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->INIT, $e);
            } else {
                throw $jxN86632;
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
        } catch (\Throwable $jxN86972) {
            $jcN86972 = \JR::caught($jxN86972);
            if (($jcN86972 instanceof \java\lang\Exception)) {
                $e = $jcN86972;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->INIT, $e);
            } else {
                throw $jxN86972;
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
        } catch (\Throwable $jxN87424) {
            $jcN87424 = \JR::caught($jxN87424);
            if (($jcN87424 instanceof \java\lang\Exception)) {
                $e = $jcN87424;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->UPDATE, $e);
            } else {
                throw $jxN87424;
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
        } catch (\Throwable $jxN88106) {
            $jcN88106 = \JR::caught($jxN88106);
            if (($jcN88106 instanceof \java\lang\Exception)) {
                $e = $jcN88106;
            $this->logUtil->putF_3((\JR::s($this->commonStrings->EXCEPTION_LABEL) . \JR::s(\org\allbinary\logic\java\exception\ExceptionUtil::getInstance_0()->getStackTrace_1($e))), $this, $this->canvasStrings->ON_DISPLAY_CHANGE_EVENT);
            $this->animation = \org\allbinary\animation\NullAnimationFactory::getFactoryInstance_0()->getInstance_1(0);
            } else {
                throw $jxN88106;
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
        } catch (\Throwable $jxN88393) {
            $jcN88393 = \JR::caught($jxN88393);
            if (($jcN88393 instanceof \java\lang\IllegalArgumentException)) {
                $e = $jcN88393;
            $this->logUtil->putF_3(('IllegalArgumentException ' . \JR::s(\org\allbinary\logic\java\exception\ExceptionUtil::getInstance_0()->getStackTrace_1($e))), $this, 'loadProgressImages');
            $this->animation = \org\allbinary\animation\NullAnimationFactory::getFactoryInstance_0()->getInstance_1(0);
            } else if (($jcN88393 instanceof \java\lang\Exception)) {
                $e = $jcN88393;
            $this->logUtil->putF_3((\JR::s($this->commonStrings->EXCEPTION_LABEL) . \JR::s(\org\allbinary\logic\java\exception\ExceptionUtil::getInstance_0()->getStackTrace_1($e))), $this, 'loadProgressImages');
            $this->animation = \org\allbinary\animation\NullAnimationFactory::getFactoryInstance_0()->getInstance_1(0);
            } else {
                throw $jxN88393;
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
        } catch (\Throwable $jxN89107) {
            $jcN89107 = \JR::caught($jxN89107);
            if (($jcN89107 instanceof \java\lang\Exception)) {
                $e = $jcN89107;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->START_METHOD_NAME, $e);
            } else {
                throw $jxN89107;
            }
        }
    }
    public function end_0() {
        try {
            $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->END_METHOD_NAME);
            $this->midletActivity->runOnUiThread_1($this->dismissTitleProgressBarRunnable);
            parent::end_0();
        } catch (\Throwable $jxN89380) {
            $jcN89380 = \JR::caught($jxN89380);
            if (($jcN89380 instanceof \java\lang\Exception)) {
                $e = $jcN89380;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->END_METHOD_NAME, $e);
            } else {
                throw $jxN89380;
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
        } catch (\Throwable $jxN89653) {
            $jcN89653 = \JR::caught($jxN89653);
            if (($jcN89653 instanceof \java\lang\Exception)) {
                $e = $jcN89653;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->ADD_PORTION, $e);
            } else {
                throw $jxN89653;
            }
        }
    }
    public function addPortion_3($value, $text, $index) {
        try {
            $this->portion = $value;
            parent::addPortion_3($value, $text, $index);
            $this->midletActivity->runOnUiThread_1($this->titleProgressDialogPortionSetProgressRunnable);
        } catch (\Throwable $jxN89999) {
            $jcN89999 = \JR::caught($jxN89999);
            if (($jcN89999 instanceof \java\lang\Exception)) {
                $e = $jcN89999;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->ADD_PORTION, $e);
            } else {
                throw $jxN89999;
            }
        }
    }
    public function addNormalPortion_2($value, $text) {
        try {
            $this->portion = $value;
            parent::addNormalPortion_2($value, $text);
            $this->midletActivity->runOnUiThread_1($this->titleProgressDialogPortionSetProgressRunnable);
        } catch (\Throwable $jxN90302) {
            $jcN90302 = \JR::caught($jxN90302);
            if (($jcN90302 instanceof \java\lang\Exception)) {
                $e = $jcN90302;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->ADD_PORTION, $e);
            } else {
                throw $jxN90302;
            }
        }
    }
    public function setValue_1($value) {
        try {
            parent::setValue_1($value);
            $this->midletActivity->runOnUiThread_1($this->titleProgressDialogSetProgressRunnable);
        } catch (\Throwable $jxN90584) {
            $jcN90584 = \JR::caught($jxN90584);
            if (($jcN90584 instanceof \java\lang\Exception)) {
                $e = $jcN90584;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'setValue', $e);
            } else {
                throw $jxN90584;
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
        } catch (\Throwable $jxN92816) {
            $jcN92816 = \JR::caught($jxN92816);
            if (($jcN92816 instanceof \java\lang\Exception)) {
                $e = $jcN92816;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->canvasStrings->PAINT, $e);
            } else {
                throw $jxN92816;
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

