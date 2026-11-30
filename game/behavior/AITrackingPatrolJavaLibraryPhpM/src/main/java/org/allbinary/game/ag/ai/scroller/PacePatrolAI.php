<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\ai\scroller;

class PacePatrolAI extends \org\allbinary\game\ag\ai\scroller\BasePatrolAI implements \org\allbinary\game\tracking\TrackingEventListenerInterface {
    public $trackingList = null;
    public $firingDistance = 0;
    public $isFollowLimitedByTerrain = false;
    public static $jci_PacePatrolAI = false;

    public static function jclinit() {
        if (self::$jci_PacePatrolAI) {
            return;
        }
        self::$jci_PacePatrolAI = true;
    }

    public function initFields_PacePatrolAI() {
        $this->isFollowLimitedByTerrain = false;
        return $this;
    }
    public function jinit_PacePatrolAI_3($hashtable, $ownerLayerInterface, $gameInput) {
        $this->jinit_BasePatrolAI_3($hashtable, $ownerLayerInterface, $gameInput);
        $this->initFields_PacePatrolAI();
        \org\allbinary\game\tracking\TrackingEventHandler::getInstance_0()->addListenerInterface_1($this);
        $this->trackingList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public function processAI_1($allBinaryLayerManager) {
        $this->update_0();
        $direction = $this->setFiringDirectionForTargetIfInRange_0();
        $directionFactory = \org\allbinary\direction\DirectionFactory::getInstance_0();
        if ((\JR::same($direction, $directionFactory->LEFT))) {
            if (((!\JR::same($this->lastKeyDirection, $this->keyDirection)) || (!$this->isFollowLimitedByTerrain))) {
                parent::processKeyAI_1(\javax\microedition\lcdui\Canvas::$LEFT);
            }
            $this->keyDirection = \javax\microedition\lcdui\Canvas::$LEFT;
            $this->lastKeyDirection = $this->keyDirection;
            $this->xTotalDistance = 0;
            parent::processKeyAI_1(\javax\microedition\lcdui\Canvas::$KEY_NUM1);
        } else if ((\JR::same($direction, $directionFactory->RIGHT))) {
            if (((!\JR::same($this->lastKeyDirection, $this->keyDirection)) || (!$this->isFollowLimitedByTerrain))) {
                parent::processKeyAI_1(\javax\microedition\lcdui\Canvas::$RIGHT);
            }
            $this->keyDirection = \javax\microedition\lcdui\Canvas::$RIGHT;
            $this->lastKeyDirection = $this->keyDirection;
            $this->xTotalDistance = 0;
            parent::processKeyAI_1(\javax\microedition\lcdui\Canvas::$KEY_NUM1);
        } else {
            parent::processKeyAI_1($this->keyDirection);
        }
    }
    public function setFiringDirectionForTargetIfInRange_0() {
        $directionFactory = \org\allbinary\direction\DirectionFactory::getInstance_0();
        $ownerLayerInterface = $this->getOwnerLayerInterface_0();
        $direction = $directionFactory->NOT_BORDERED_WITH;
        $lastTrackingEvent = null;
        $lastTrackingLayerInterface = null;
        $directionCompositeInterface = null;
        $size = $this->trackingList->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $lastTrackingEvent = $this->trackingList->get_1(0);
            $lastTrackingLayerInterface = $lastTrackingEvent->getLayerInterface_0();
            $x = $lastTrackingLayerInterface->getXP_0();
            $y = $lastTrackingLayerInterface->getYP_0();
            $yDistance = \JR::i32(\JR::i32($ownerLayerInterface->getYP_0() - $y) - $ownerLayerInterface->getHeight_0());
            $xDistance = \JR::i32(\JR::i32($ownerLayerInterface->getXP_0() - $x) - $ownerLayerInterface->getWidth_0());
            $absXDistance = \java\lang\Math::abs_1($xDistance);
            $absYDistance = \java\lang\Math::abs_1($yDistance);
            if (($absYDistance <= 100)) {
                if (($absXDistance < \JR::idiv($this->getFiringDistance_0(), 2))) {
                    $directionCompositeInterface = $this->getOwnerLayerInterface_0();
                    if ((($xDistance < 0) && (\JR::same($directionCompositeInterface->getDirection_0(), $directionFactory->RIGHT)))) {
                        $direction = $directionFactory->RIGHT;
                    } else if ((($xDistance > 0) && (\JR::same($directionCompositeInterface->getDirection_0(), $directionFactory->LEFT)))) {
                        $direction = $directionFactory->LEFT;
                    }
                }
            }
        }
        return $direction;
    }
    public function disable_0() {
    }
    public function onEvent_1($eventObject) {
        \org\allbinary\logic\communication\log\ForcedLogUtil::log_2(\org\allbinary\logic\util\event\EventStrings::getInstance_0()->PERFORMANCE_MESSAGE, $this);
    }
    public function onMovement_1($trackingEvent) {
        $this->trackingList->clear_0();
        $this->trackingList->add_1($trackingEvent);
    }
    public function getFiringDistance_0() {
        return $this->firingDistance;
    }
    public function setFiringDistance_1($firingDistance) {
        $this->firingDistance = $firingDistance;
    }
}

\org\allbinary\game\ag\ai\scroller\PacePatrolAI::jclinit();

