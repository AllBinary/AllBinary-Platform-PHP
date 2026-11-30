<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\ai\scroller;

class BasePatrolAI extends \org\allbinary\game\ai\BasicAI {
    public $maxDistance = null;
    public $currentDistance = 0;
    public $xTotalDistance = 0;
    public $lastKeyDirection = 0;
    public $keyDirection = 0;
    public static $jci_BasePatrolAI = false;
    public static $MAX_DISTANCE = null;
    public static $DIRECTION_ARRAY = null;
    public static $FIRING_DISTANCE = null;
    public static $SPEED = null;

    public static function jclinit() {
        if (self::$jci_BasePatrolAI) {
            return;
        }
        self::$jci_BasePatrolAI = true;
        self::$MAX_DISTANCE = \org\allbinary\logic\math\SmallIntegerSingletonFactory::getInstance_0()->getAt_1(2);
        self::$DIRECTION_ARRAY = \org\allbinary\logic\math\SmallIntegerSingletonFactory::getInstance_0()->getAt_1(3);
        self::$FIRING_DISTANCE = \org\allbinary\logic\math\SmallIntegerSingletonFactory::getInstance_0()->getAt_1(4);
        self::$SPEED = \org\allbinary\logic\math\SmallIntegerSingletonFactory::getInstance_0()->getAt_1(5);
    }

    public function initFields_BasePatrolAI() {
        $this->lastKeyDirection = \javax\microedition\lcdui\Canvas::$RIGHT;
        $this->keyDirection = \javax\microedition\lcdui\Canvas::$RIGHT;
        return $this;
    }
    public function jinit_BasePatrolAI_3($hashtable, $ownerLayerInterface, $gameInput) {
        $this->jinit_BasicAI_2($ownerLayerInterface, $gameInput);
        $this->initFields_BasePatrolAI();
        $this->maxDistance = $hashtable->get_1(self::$MAX_DISTANCE);
        $this->currentDistance = \JN::intValue_0($this->maxDistance);
        return $this;
    }
    public function update_0() {
        $this->updateTotalDistance_0();
        $this->changeDirectionIfReachedPacingAreaMax_0();
    }
    public function updateTotalDistance_0() {
        $velocityInterfaceCompositeInterface = $this->getOwnerLayerInterface_0();
        $velocityProperties = $velocityInterfaceCompositeInterface->getVelocityProperties_0();
        $this->xTotalDistance = \JR::i32($this->xTotalDistance + $velocityProperties->getVelocityXBasicDecimalP_0()->getScaled_0());
    }
    public function changeDirectionIfReachedPacingAreaMax_0() {
        $mathUtil = \org\allbinary\logic\math\MathUtil::getInstance_0();
        $totalDistance = $mathUtil->abs_1($this->xTotalDistance);
        if (($totalDistance > $this->currentDistance)) {
            $this->nextDirection_0();
        }
    }
    public function nextDirection_0() {
        if (($this->lastKeyDirection == \javax\microedition\lcdui\Canvas::$LEFT)) {
            $this->keyDirection = \javax\microedition\lcdui\Canvas::$RIGHT;
            $this->lastKeyDirection = $this->keyDirection;
            $this->xTotalDistance = 0;
        } else if (($this->lastKeyDirection == \javax\microedition\lcdui\Canvas::$RIGHT)) {
            $this->keyDirection = \javax\microedition\lcdui\Canvas::$LEFT;
            $this->lastKeyDirection = $this->keyDirection;
            $this->xTotalDistance = 0;
        }
    }
    public function disable_0() {
    }
}

\org\allbinary\game\ag\ai\scroller\BasePatrolAI::jclinit();

