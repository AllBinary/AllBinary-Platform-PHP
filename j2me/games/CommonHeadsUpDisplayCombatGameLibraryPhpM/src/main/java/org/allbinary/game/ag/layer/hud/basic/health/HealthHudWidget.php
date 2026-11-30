<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\layer\hud\basic\health;

class HealthHudWidget extends \org\allbinary\game\graphics\hud\BasicHud implements \org\allbinary\graphics\paint\PaintableInterface, \org\allbinary\game\health\HealthListenerInterface {
    public $healthScale = 0;
    public $animationInterface = null;
    public $healthInterface = null;
    public $max = 0;
    public $xArray = null;
    public $gameTickTimeDelayHelper = null;
    public $timeDelayHelper = null;
    public $slowBeatTimeDelayHelper = null;
    public $mediumBeatTimeDelayHelper = null;
    public $fastBeatTimeDelayHelper = null;
    public static $jci_HealthHudWidget = false;

    public static function jclinit() {
        if (self::$jci_HealthHudWidget) {
            return;
        }
        self::$jci_HealthHudWidget = true;
    }

    public function initFields_HealthHudWidget() {
        $this->gameTickTimeDelayHelper = \org\allbinary\time\GameTickTimeDelayHelperFactory::getInstance_0();
        $this->timeDelayHelper = \org\allbinary\time\NoTimeDelayHelper::$SINGLETON;
        $this->slowBeatTimeDelayHelper = (new \org\allbinary\time\TimeDelayHelper())->jinit_TimeDelayHelper_1(1280);
        $this->mediumBeatTimeDelayHelper = (new \org\allbinary\time\TimeDelayHelper())->jinit_TimeDelayHelper_1(640);
        $this->fastBeatTimeDelayHelper = (new \org\allbinary\time\TimeDelayHelper())->jinit_TimeDelayHelper_1(320);
        return $this;
    }
    public function jinit_HealthHudWidget_4($animationInterface, $healthInterface, $location, $direction) {
        $this->jinit_BasicHud_4($location, $direction, 2, \org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->WHITE);
        $this->initFields_HealthHudWidget();
        $this->animationInterface = $animationInterface;
        $this->healthInterface = $healthInterface;
        $this->healthInterface->addListener_1($this);
        $this->healthScale = \JR::i32((\JR::idiv($this->healthInterface->getMaxHealth_0(), 6)) + 1);
        $this->onHealthChange_0();
        $this->updateMaxWidth = \JR::i32($healthInterface->getMaxHealth_0() * 16);
        $this->updateMaxHeight = 16;
        $this->xArray = \JR::newArray(30, 0);
        $this->update_0();
        return $this;
    }
    public function update_0() {
        if (($this->xArray !== null)) {
            $index = 0;
            for (; ($index < \count($this->xArray)); $index = \JR::i32($index + 1)) {
                $this->xArray[$index] = \JR::i32($this->getX_0() + (\JR::i32($index * 16)));
            }
        }
    }
    public function setX_1($x) {
        parent::setX_1($x);
        $this->update_0();
    }
    public function onHealthChange_0() {
        $this->max = (\JR::idiv($this->healthInterface->getHealth_0(), $this->healthScale));
        $this->timeDelayHelper = \org\allbinary\time\NoTimeDelayHelper::$SINGLETON;
        if ((($this->max <= 1) && $this->healthInterface->isAlive_0())) {
            $this->max = 1;
            if ((\JR::i32($this->healthScale - $this->healthInterface->getHealth_0()) > \JR::idiv((\JR::i32($this->healthScale * 2)), 3))) {
                $this->timeDelayHelper = $this->slowBeatTimeDelayHelper;
            } else if ((\JR::i32($this->healthScale - $this->healthInterface->getHealth_0()) > \JR::idiv($this->healthScale, 3))) {
                $this->timeDelayHelper = $this->mediumBeatTimeDelayHelper;
            } else {
                $this->timeDelayHelper = $this->fastBeatTimeDelayHelper;
            }
        }
    }
    public function paint_1($graphics) {
        $this->myFontProcessor->process_1($graphics);
        $index = 0;
        for (; ($index < $this->max); $index = \JR::i32($index + 1)) {
            if ($this->timeDelayHelper->isTime_1($this->gameTickTimeDelayHelper->startTime)) {
                $this->animationInterface->paintXY_3($graphics, $this->xArray[$index], $this->getY_0());
            }
        }
    }
    public function paintThreed_1($graphics) {
    }
}

\org\allbinary\game\ag\layer\hud\basic\health\HealthHudWidget::jclinit();

