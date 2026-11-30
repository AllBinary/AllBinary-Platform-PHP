<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\physics\velocity;

class VelocityProperties extends \org\allbinary\game\physics\velocity\BasicVelocityProperties implements \org\allbinary\game\physics\velocity\VelocityInterface {
    public $maxForwardVelocity = 0;
    public $maxReverseVelocity = 0;
    public static $jci_VelocityProperties = false;
    public static $NULL_VELOCITY_PROPERTIES = null;

    public static function jclinit() {
        if (self::$jci_VelocityProperties) {
            return;
        }
        self::$jci_VelocityProperties = true;
        self::$NULL_VELOCITY_PROPERTIES = (new \org\allbinary\game\physics\velocity\VelocityProperties())->jinit_VelocityProperties_2(0, 0);
    }

    public function initFields_VelocityProperties() {
        return $this;
    }
    public function jinit_VelocityProperties_2($maxForwardVelocity, $maxReverseVelocity) {
        $this->jinit_BasicVelocityProperties_0();
        $this->initFields_VelocityProperties();
        $this->setMaxForwardVelocity_1($maxForwardVelocity);
        $this->setMaxReverseVelocity_1($maxReverseVelocity);
        return $this;
    }
    public function getMaxForwardVelocity_0() {
        return $this->maxForwardVelocity;
    }
    public function setMaxForwardVelocity_1($maxForwardVelocity) {
        $this->maxForwardVelocity = $maxForwardVelocity;
    }
    public function getMaxReverseVelocity_0() {
        return $this->maxReverseVelocity;
    }
    public function setMaxReverseVelocity_1($maxReverseVelocity) {
        $this->maxReverseVelocity = $maxReverseVelocity;
    }
    public function limitMaxXYForwardVelocity_0() {
        $this->limitMaxXYVelocity_1($this->getMaxForwardVelocity_0());
    }
    public function limitMaxXYReverseVelocity_0() {
        $this->limitMaxXYVelocity_1($this->getMaxReverseVelocity_0());
    }
    public function limitMaxYForwardVelocity_0() {
        $this->limitMaxYVelocity_1($this->getMaxForwardVelocity_0());
    }
    public function limitMaxYReverseVelocity_0() {
        $this->limitMaxYVelocity_1($this->getMaxReverseVelocity_0());
    }
    public function limitMaxXForwardVelocity_0() {
        $this->limitMaxXVelocity_1($this->getMaxForwardVelocity_0());
    }
    public function limitMaxXReverseVelocity_0() {
        $this->limitMaxXVelocity_1($this->getMaxReverseVelocity_0());
    }
    public function isOverXYMaxForwardVelocity_0() {
        return $this->isOverXYMaxVelocity_1($this->getMaxForwardVelocity_0());
    }
    public function isOverXYMaxReverseVelocity_0() {
        return $this->isOverXYMaxVelocity_1($this->getMaxReverseVelocity_0());
    }
    public function limitXYToForwardAndReverseMaxVelocity_0() {
        $this->limitMaxXYForwardVelocity_0();
        $this->limitMaxXYReverseVelocity_0();
    }
    public function limitMaxXYVelocity_1($maxVelocity) {
        $this->limitMaxXVelocity_1($maxVelocity);
        $this->limitMaxYVelocity_1($maxVelocity);
    }
    public function limitMaxPositiveYVelocity_1($maxVelocity) {
        if (($this->velocityYBasicDecimal->getUnscaled_0() > $maxVelocity)) {
            $this->velocityYBasicDecimal->setint_1($maxVelocity);
        }
    }
    public function limitMaxNegativeYVelocity_1($maxVelocity) {
        if (($this->velocityYBasicDecimal->getUnscaled_0() < \JR::i32(-$maxVelocity))) {
            $this->velocityYBasicDecimal->setint_1(\JR::i32(-$maxVelocity));
        }
    }
    public function limitMaxYVelocity_1($maxVelocity) {
        $this->limitMaxPositiveYVelocity_1($maxVelocity);
        $this->limitMaxNegativeYVelocity_1($maxVelocity);
    }
    public function limitMaxXVelocity_1($maxVelocity) {
        if (($this->velocityXBasicDecimal->getUnscaled_0() > $maxVelocity)) {
            $this->velocityXBasicDecimal->setint_1($maxVelocity);
        }
        if (($this->velocityXBasicDecimal->getUnscaled_0() < \JR::i32(-$maxVelocity))) {
            $this->velocityXBasicDecimal->setint_1(\JR::i32(-$maxVelocity));
        }
    }
    public function isOverXYMaxVelocity_1($maxVelocity) {
        if (($this->velocityXBasicDecimal->getUnscaled_0() > $maxVelocity)) {
            return true;
        }
        if (($this->velocityXBasicDecimal->getUnscaled_0() < \JR::i32(-$maxVelocity))) {
            return true;
        }
        if (($this->velocityYBasicDecimal->getUnscaled_0() > $maxVelocity)) {
            return true;
        }
        if (($this->velocityYBasicDecimal->getUnscaled_0() < \JR::i32(-$maxVelocity))) {
            return true;
        }
        return false;
    }
    public function setVelocityi_3($magnitude, $angle, $otherAngle) {
        parent::setVelocityi_3($magnitude, $angle, $otherAngle);
        $this->limitXYToForwardAndReverseMaxVelocity_0();
    }
    public function addVelocityi_3($magnitude, $angle, $otherAngle) {
        parent::addVelocityi_3($magnitude, $angle, $otherAngle);
        $this->limitXYToForwardAndReverseMaxVelocity_0();
    }
}

\org\allbinary\game\physics\velocity\VelocityProperties::jclinit();

