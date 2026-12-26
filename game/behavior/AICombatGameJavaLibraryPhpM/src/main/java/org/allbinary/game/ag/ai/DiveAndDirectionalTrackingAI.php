<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\ai;

class DiveAndDirectionalTrackingAI extends \org\allbinary\game\ai\BasicAI implements \org\allbinary\game\tracking\TrackingEventListenerInterface, \org\allbinary\game\combat\destroy\event\DestroyedEventListenerInterface {
    public $mathUtil = null;
    public $directionFactory = null;
    public $gameTickTimeDelayHelper = null;
    public $timeDelayHelper = null;
    public $list = null;
    public $directionalInterface = null;
    public $velocityInterface = null;
    public $directionToKeyMap = null;
    public $initialDropped = false;
    public $diveP = false;
    public $directionOfTarget = null;
    public $MIN_DISTANCE = 0;
    public $lastTrackingLayerInterface = null;
    public $artificialIntelligenceInterface = null;
    public $aiVistor = null;
    public $lastDirection = null;
    public static $jci_DiveAndDirectionalTrackingAI = false;

    public static function jclinit() {
        if (self::$jci_DiveAndDirectionalTrackingAI) {
            return;
        }
        self::$jci_DiveAndDirectionalTrackingAI = true;
    }

    public function initFields_DiveAndDirectionalTrackingAI() {
        $this->mathUtil = \org\allbinary\logic\math\MathUtil::getInstance_0();
        $this->directionFactory = \org\allbinary\direction\DirectionFactory::getInstance_0();
        $this->gameTickTimeDelayHelper = \org\allbinary\time\GameTickTimeDelayHelperFactory::getInstance_0();
        $this->timeDelayHelper = (new \org\allbinary\time\TimeDelayHelper())->jinit_TimeDelayHelper_1(500);
        $this->list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->directionToKeyMap = \JR::arr([\javax\microedition\lcdui\Canvas::$LEFT, \javax\microedition\lcdui\Canvas::$DOWN, \javax\microedition\lcdui\Canvas::$UP, \javax\microedition\lcdui\Canvas::$RIGHT]);
        $this->directionOfTarget = \org\allbinary\direction\Direction::getInstance_1(0);
        $this->MIN_DISTANCE = 40;
        $this->lastTrackingLayerInterface = \org\allbinary\layer\AllBinaryLayer::$NULL_ALLBINARY_LAYER;
        $this->lastDirection = \org\allbinary\direction\DirectionFactory::getInstance_0()->NO_DIRECTION;
        return $this;
    }
    public function jinit_DiveAndDirectionalTrackingAI_4($ownerLayerInterface, $artificialIntelligenceInterface, $gameInput, $visitor) {
        $this->jinit_BasicAI_2($ownerLayerInterface, $gameInput);
        $this->initFields_DiveAndDirectionalTrackingAI();
        $this->aiVistor = $visitor;
        $this->artificialIntelligenceInterface = $artificialIntelligenceInterface;
        $directionalCompositeInterface = $this->getOwnerLayerInterface_0();
        $this->directionalInterface = $directionalCompositeInterface->getDirectionalInterface_0();
        $velocityInterfaceCompositeInterface = $this->getOwnerLayerInterface_0();
        $this->velocityInterface = $velocityInterfaceCompositeInterface->getVelocityProperties_0();
        \org\allbinary\game\combat\destroy\event\DestroyedEventHandler::getInstance_0()->addListenerInterface_1($this);
        $this->init_0();
        return $this;
    }
    public function processAI_1($allBinaryLayerManager) {
        if ($this->isBeyondTarget_0()) {
            $this->init_0();
            $this->velocityInterface->zero_0();
        }
        if ((!$this->diveP)) {
            $this->target_1($allBinaryLayerManager);
        } else {
            $this->dive_0();
            $this->attack_0();
        }
        $this->list->clear_0();
    }
    public function init_0() {
        $this->diveP = false;
        $this->directionOfTarget = \org\allbinary\direction\DirectionFactory::getInstance_0()->NOT_BORDERED_WITH;
        \org\allbinary\game\tracking\TrackingEventHandler::getInstance_0()->addListenerInterface_1($this);
    }
    public function target_1($allBinaryLayerManager) {
        if (($this->list->size_0() == 0)) {
            return;
        }
        $lastTrackingEvent = $this->list->removeAt_1(0);
        $this->lastTrackingLayerInterface = $lastTrackingEvent->getLayerInterface_0();
        $layerInterface = $this->lastTrackingLayerInterface;
        $ownerLayerInterface = $this->getOwnerLayerInterface_0();
        $groupArray = $layerInterface->getGroupInterface_0();
        $ownerGroupArray = $ownerLayerInterface->getGroupInterface_0();
        if ((\JR::same($groupArray, $ownerGroupArray))) {
            return;
        }
        $x = $this->lastTrackingLayerInterface->getXP_0();
        $y = $this->lastTrackingLayerInterface->getYP_0();
        $yDistance = \JR::i32(\JR::i32($ownerLayerInterface->getYP_0() - $y) - $ownerLayerInterface->getHeight_0());
        $xDistance = \JR::i32(\JR::i32($ownerLayerInterface->getXP_0() - $x) - $ownerLayerInterface->getWidth_0());
        $directionFactory = \org\allbinary\direction\DirectionFactory::getInstance_0();
        if (($this->mathUtil->abs_1($yDistance) > $this->mathUtil->abs_1($xDistance))) {
            if (($yDistance > $this->MIN_DISTANCE)) {
                $this->directionOfTarget = $directionFactory->UP;
            } else if (($yDistance < \JR::i32(-$this->MIN_DISTANCE))) {
                $this->directionOfTarget = $directionFactory->DOWN;
            }
        } else {
            if (($xDistance > $this->MIN_DISTANCE)) {
                $this->directionOfTarget = $directionFactory->LEFT;
            } else if (($xDistance < \JR::i32(-$this->MIN_DISTANCE))) {
                $this->directionOfTarget = $directionFactory->RIGHT;
            }
        }
        if (((!$this->initialDropped) && (!\JR::same($this->directionOfTarget, $directionFactory->NOT_BORDERED_WITH)))) {
            $this->drop_0();
        }
        if ($this->initialDropped) {
            if (((\JR::same($this->directionOfTarget, $directionFactory->UP)) || (\JR::same($this->directionOfTarget, $directionFactory->DOWN)))) {
                $this->verticalTargeting_1($x);
            } else if (((\JR::same($this->directionOfTarget, $directionFactory->LEFT)) || (\JR::same($this->directionOfTarget, $directionFactory->RIGHT)))) {
                $this->horizontalTargeting_1($y);
            } else {
                $this->artificialIntelligenceInterface->processAI_1($allBinaryLayerManager);
            }
        }
    }
    public function verticalTargeting_1($x) {
        $ownerLayerInterface = $this->getOwnerLayerInterface_0();
        if (($ownerLayerInterface->getXP_0() < $x)) {
            $this->moveRight_0();
        }
        if (($ownerLayerInterface->getXP_0() > $x)) {
            $this->moveLeft_0();
        }
        if ((($ownerLayerInterface->getXP_0() > \JR::i32($x - 3)) && ($ownerLayerInterface->getXP_0() < \JR::i32($x + 3)))) {
            $this->setDive_0();
        }
    }
    public function horizontalTargeting_1($y) {
        $ownerLayerInterface = $this->getOwnerLayerInterface_0();
        if (($ownerLayerInterface->getYP_0() < $y)) {
            $this->moveDown_0();
        }
        if (($ownerLayerInterface->getYP_0() > $y)) {
            $this->moveUp_0();
        }
        if ((($ownerLayerInterface->getYP_0() > \JR::i32($y - 3)) && ($ownerLayerInterface->getYP_0() < \JR::i32($y + 3)))) {
            $this->setDive_0();
        }
    }
    public function setDive_0() {
        $this->diveP = true;
        $this->velocityInterface->zero_0();
        \org\allbinary\game\tracking\TrackingEventHandler::getInstance_0()->removeListener_1($this);
    }
    public function moveRight_0() {
        $this->setLastDirection_1($this->directionFactory->RIGHT);
        $this->directionalInterface->setFrameByDirection_1($this->lastDirection);
        $this->aiVistor->visit_1($this);
    }
    public function moveLeft_0() {
        $this->setLastDirection_1($this->directionFactory->LEFT);
        $this->directionalInterface->setFrameByDirection_1($this->lastDirection);
        $this->aiVistor->visit_1($this);
    }
    public function moveDown_0() {
        $this->setLastDirection_1($this->directionFactory->DOWN);
        $this->directionalInterface->setFrameByDirection_1($this->lastDirection);
        $this->aiVistor->visit_1($this);
    }
    public function moveUp_0() {
        $this->setLastDirection_1($this->directionFactory->UP);
        $this->directionalInterface->setFrameByDirection_1($this->lastDirection);
        $this->aiVistor->visit_1($this);
    }
    public function dive_0() {
        $this->directionalInterface->setFrameByDirection_1($this->directionOfTarget);
        $this->aiVistor->visit_1($this);
    }
    public function attack_0() {
        parent::processKeyAI_1(\javax\microedition\lcdui\Canvas::$KEY_NUM1);
    }
    public function drop_0() {
        if ($this->timeDelayHelper->isTime_1($this->gameTickTimeDelayHelper->startTime)) {
            $this->initialDropped = true;
            $this->aiVistor->visit_1($this);
        }
    }
    public function isBeyondTarget_0() {
        if ((\JR::same($this->directionOfTarget, $this->directionFactory->DOWN))) {
            if (($this->getOwnerLayerInterface_0()->getYP_0() > \JR::i32($this->lastTrackingLayerInterface->getYP_0() + $this->MIN_DISTANCE))) {
                return true;
            } else {
                return false;
            }
        } else if ((\JR::same($this->directionOfTarget, $this->directionFactory->UP))) {
            if (($this->getOwnerLayerInterface_0()->getYP_0() < \JR::i32($this->lastTrackingLayerInterface->getYP_0() + $this->MIN_DISTANCE))) {
                return true;
            } else {
                return false;
            }
        } else if ((\JR::same($this->directionOfTarget, $this->directionFactory->RIGHT))) {
            if (($this->getOwnerLayerInterface_0()->getXP_0() > \JR::i32($this->lastTrackingLayerInterface->getXP_0() + $this->MIN_DISTANCE))) {
                return true;
            } else {
                return false;
            }
        } else if ((\JR::same($this->directionOfTarget, $this->directionFactory->LEFT))) {
            if (($this->getOwnerLayerInterface_0()->getXP_0() < \JR::i32($this->lastTrackingLayerInterface->getXP_0() + $this->MIN_DISTANCE))) {
                return true;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
    public function onEvent_1($eventObject) {
        \org\allbinary\logic\communication\log\ForcedLogUtil::log_2(\org\allbinary\logic\util\event\EventStrings::getInstance_0()->PERFORMANCE_MESSAGE, $this);
    }
    public function onMovement_1($trackingEvent) {
        $this->list->add_1($trackingEvent);
    }
    public function onDestroyed_1($destroyedEvent) {
        if ((\JR::same($this->getOwnerLayerInterface_0(), $destroyedEvent->getLayerInterface_0()))) {
            \org\allbinary\game\tracking\TrackingEventHandler::getInstance_0()->removeListener_1($this);
            \org\allbinary\game\combat\destroy\event\DestroyedEventHandler::getInstance_0()->removeListener_1($this);
            $this->list->clear_0();
        }
    }
    public function setLastDirection_1($lastDirection) {
        $this->lastDirection = $lastDirection;
        $value = $this->getLastDirection_0()->getValue_0();
        if (($value < 4)) {
            parent::setLastKey_1($this->directionToKeyMap[$value]);
        }
    }
    public function setLastKey_1($lastKey) {
        parent::setLastKey_1($lastKey);
        if (($this->getLastKey_0() == \javax\microedition\lcdui\Canvas::$LEFT)) {
            $this->lastDirection = \org\allbinary\direction\DirectionFactory::getInstance_0()->LEFT;
        } else if (($this->getLastKey_0() == \javax\microedition\lcdui\Canvas::$DOWN)) {
            $this->lastDirection = \org\allbinary\direction\DirectionFactory::getInstance_0()->DOWN;
        } else if (($this->getLastKey_0() == \javax\microedition\lcdui\Canvas::$UP)) {
            $this->lastDirection = \org\allbinary\direction\DirectionFactory::getInstance_0()->UP;
        } else if (($this->getLastKey_0() == \javax\microedition\lcdui\Canvas::$RIGHT)) {
            $this->lastDirection = \org\allbinary\direction\DirectionFactory::getInstance_0()->RIGHT;
        }
    }
    public function getLastDirection_0() {
        return $this->lastDirection;
    }
    public function toString_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1(parent::toString_0());
        $stringBuffer->append_1(' LastDirection: ');
        $stringBuffer->append_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->toString_1($this->getLastDirection_0()));
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\game\ag\ai\DiveAndDirectionalTrackingAI::jclinit();

