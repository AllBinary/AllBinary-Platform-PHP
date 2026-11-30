<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\caption;

class CaptionAnimationHelper extends \org\allbinary\animation\caption\CaptionAnimationHelperBase {
    public $timeHelper = null;
    public $textAnimation = null;
    public $captionAnimation = null;
    public $animation = null;
    public static $jci_CaptionAnimationHelper = false;

    public static function jclinit() {
        if (self::$jci_CaptionAnimationHelper) {
            return;
        }
        self::$jci_CaptionAnimationHelper = true;
    }

    public function initFields_CaptionAnimationHelper() {
        $this->timeHelper = (new \org\allbinary\time\TimeDelayHelper())->jinit_TimeDelayHelper_1(620);
        $this->textAnimation = (new \org\allbinary\animation\text\TextAnimation())->jinit_TextAnimation_2(\org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \org\allbinary\animation\AnimationBehavior::getInstance_0());
        $this->animation = \org\allbinary\animation\NullAnimationFactory::getFactoryInstance_0()->getInstance_1(0);
        return $this;
    }
    public function jinit_CaptionAnimationHelper_5($captionAnimation, $captionDx, $captionDy, $dx, $dy) {
        $this->jinit_CaptionAnimationHelperBase_0();
        $this->initFields_CaptionAnimationHelper();
        $this->captionAnimation = (new \org\allbinary\animation\caption\CaptionAnimation())->jinit_CaptionAnimation_6($captionAnimation, $this->textAnimation, $captionDx, $captionDy, $dx, $dy);
        return $this;
    }
    public function isShowing_0() {
        if (($this->animation === $this->captionAnimation)) {
            return true;
        } else {
            return false;
        }
    }
    public function tick_0() {
        if ($this->timeHelper->isTime_1(\org\allbinary\time\GameTickTimeDelayHelperFactory::getInstance_0()->startTime)) {
            $this->animation = \org\allbinary\animation\NullAnimationFactory::getFactoryInstance_0()->getInstance_1(0);
        }
    }
    public function update_2($message, $basicColor) {
        $this->textAnimation->setBasicColorP_1($basicColor);
        $this->textAnimation->setText_1($message);
        $this->animation = $this->captionAnimation;
        $this->timeHelper->setStartTimeTNT_0();
    }
    public function paintXY_3($graphics, $x, $y) {
        $this->animation->paintXY_3($graphics, $x, $y);
    }
}

\org\allbinary\animation\caption\CaptionAnimationHelper::jclinit();

