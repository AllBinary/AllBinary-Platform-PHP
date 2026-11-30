<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\behavior\topview;

class TopViewGameLayerBehavior extends \org\allbinary\game\layer\behavior\GameLayerBehavior {
    public $maxGravityActionIndex = 0;
    public $isJumpAction = false;
    public $isJumpOver = false;
    public $isFallingWithoutJumpAttempt = false;
    public $gravityActionIndex = 0;
    public static $jci_TopViewGameLayerBehavior = false;

    public static function jclinit() {
        if (self::$jci_TopViewGameLayerBehavior) {
            return;
        }
        self::$jci_TopViewGameLayerBehavior = true;
    }

    public function initFields_TopViewGameLayerBehavior() {
        $this->isJumpAction = true;
        $this->isJumpOver = false;
        $this->isFallingWithoutJumpAttempt = false;
        $this->gravityActionIndex = 0;
        return $this;
    }
    public function jinit_TopViewGameLayerBehavior_1($maxGravityActionIndex) {
        $this->jinit_GameLayerBehavior_0();
        $this->initFields_TopViewGameLayerBehavior();
        $this->maxGravityActionIndex = $maxGravityActionIndex;
        return $this;
    }
    public function gravity_0() {
        if (($this->gravityActionIndex == 0)) {
            $this->gravityActionIndex = \JR::i32($this->gravityActionIndex + 1);
            $this->isFallingWithoutJumpAttempt = true;
        }
    }
    public function land_1($velocityProperties) {
        $velocityProperties->getVelocityYBasicDecimalP_0()->setint_1(0);
        $this->landReset_0();
    }
    public function landReset_0() {
        $this->gravityActionIndex = 0;
        $this->isFallingWithoutJumpAttempt = false;
        $this->isJumpAction = true;
        $this->isJumpOver = false;
    }
    public function up_4($velocityProperties, $acceleration, $jumpBehavior, $accelerationMultiplier) {
        if ((!$this->isJumpOver)) {
            if (($this->gravityActionIndex < $this->maxGravityActionIndex)) {
                $acceleration2 = \JR::i32(\JR::i32(-$acceleration->getForward_0()) * $accelerationMultiplier);
                $velocityProperties->getVelocityYBasicDecimalP_0()->addint_1($acceleration2);
                $velocityProperties->limitXYToForwardAndReverseMaxVelocity_0();
                $this->gravityActionIndex = \JR::i32($this->gravityActionIndex + 1);
            } else {
            }
        } else {
        }
        if ($this->isJumpAction) {
            $jumpBehavior->process_0();
            $this->isJumpAction = false;
        }
    }
    public function inputFrames_1($velocityProperties) {
        if ((($this->gravityActionIndex > 0) && ($velocityProperties->getVelocityYBasicDecimalP_0()->getUnscaled_0() > 0))) {
            $this->isJumpOver = true;
        }
    }
}

\org\allbinary\game\behavior\topview\TopViewGameLayerBehavior::jclinit();

