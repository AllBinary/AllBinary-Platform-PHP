<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\physics\velocity;

class BasicVelocityProperties extends \java\lang\Object_ implements \org\allbinary\game\physics\velocity\BasicVelocityInterface {
    public $logUtil = null;
    public $velocityXBasicDecimal = null;
    public $velocityYBasicDecimal = null;
    public $velocityZBasicDecimal = null;
    public $axisMathVectorUtil = null;
    public $directionUtil = null;
    public static $jci_BasicVelocityProperties = false;

    public static function jclinit() {
        if (self::$jci_BasicVelocityProperties) {
            return;
        }
        self::$jci_BasicVelocityProperties = true;
    }

    public function initFields_BasicVelocityProperties() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->axisMathVectorUtil = \org\allbinary\logic\math\vector\AxisMathVectorUtil::getInstance_0();
        $this->directionUtil = \org\allbinary\direction\DirectionUtil::getInstance_0();
        return $this;
    }
    public function jinit_BasicVelocityProperties_0() {
        $this->jinit_Object_0();
        $this->initFields_BasicVelocityProperties();
        $this->velocityXBasicDecimal = (new \org\allbinary\logic\math\BasicDecimal())->jinit_BasicDecimal_1(0);
        $this->velocityYBasicDecimal = (new \org\allbinary\logic\math\BasicDecimal())->jinit_BasicDecimal_1(0);
        $this->velocityZBasicDecimal = (new \org\allbinary\logic\math\BasicDecimal())->jinit_BasicDecimal_1(0);
        return $this;
    }
    public function zero_0() {
        $this->velocityXBasicDecimal->setint_1(0);
        $this->velocityYBasicDecimal->setint_1(0);
        $this->velocityZBasicDecimal->setint_1(0);
    }
    public function getVelocityXBasicDecimalP_0() {
        return $this->velocityXBasicDecimal;
    }
    public function getVelocityYBasicDecimalP_0() {
        return $this->velocityYBasicDecimal;
    }
    public function getVelocityZBasicDecimalP_0() {
        return $this->velocityZBasicDecimal;
    }
    public function setVelocityWithBigDecimalAndDirection_3($magnitudeBasicDecimal, $direction, $otherDirection) {
        $angle = $this->directionUtil->getAngle_1($direction);
        $otherAngle = $this->directionUtil->getAngle_1($otherDirection);
        $this->setVelocityWithBigDecimal_3($magnitudeBasicDecimal, $angle, $otherAngle);
    }
    public function setVelocityWithDirection_3($magnitude, $direction, $otherDirection) {
        $angle = $this->directionUtil->getAngle_1($direction);
        $otherAngle = $this->directionUtil->getAngle_1($otherDirection);
        $this->setVelocity_3($magnitude, $angle, $otherAngle);
    }
    public function addVelocityWithBigDecimalAndDirection_3($magnitudeBasicDecimal, $direction, $otherDirection) {
        $angle = $this->directionUtil->getAngle_1($direction);
        $otherAngle = $this->directionUtil->getAngle_1($otherDirection);
        $this->addVelocityWithBigDecimal_3($magnitudeBasicDecimal, $angle, $otherAngle);
    }
    public function addVelocityWithDirection_3($magnitude, $direction, $otherDirection) {
        $angle = $this->directionUtil->getAngle_1($direction);
        $otherAngle = $this->directionUtil->getAngle_1($otherDirection);
        $this->addVelocity_3($magnitude, $angle, $otherAngle);
    }
    public function setVelocityWithBigDecimal_3($magnitudeBasicDecimal, $angle, $otherAngle) {
        $magnitude = $magnitudeBasicDecimal->getUnscaled_0();
        $this->setVelocity_3($magnitude, $angle, $otherAngle);
    }
    public function addVelocityWithBigDecimal_3($magnitudeBasicDecimal, $angle, $otherAngle) {
        $magnitude = $magnitudeBasicDecimal->getUnscaled_0();
        $this->addVelocity_3($magnitude, $angle, $otherAngle);
    }
    public function setVelocity_3($magnitude, $angle, $otherAngle) {
        $this->setVelocityi_3($magnitude, $angle->getValue_0(), $otherAngle->getValue_0());
    }
    public function addVelocity_3($magnitude, $angle, $otherAngle) {
        $this->addVelocityi_3($magnitude, $angle->getValue_0(), $otherAngle->getValue_0());
    }
    public function setVelocityi_3($magnitude, $angle, $otherAngle) {
        $xVector = (\JR::ldiv($this->axisMathVectorUtil->calculateX_2($magnitude, $angle), $this->velocityXBasicDecimal->getScaledFactorValue_0()));
        $yVector = (\JR::ldiv($this->axisMathVectorUtil->calculateY_2($magnitude, $angle), $this->velocityYBasicDecimal->getScaledFactorValue_0()));
        $zVector = (\JR::ldiv($this->axisMathVectorUtil->calculateZ_2($magnitude, $otherAngle), $this->velocityZBasicDecimal->getScaledFactorValue_0()));
        $this->velocityXBasicDecimal->setlong_1($xVector);
        $this->velocityYBasicDecimal->setlong_1($yVector);
        $this->velocityZBasicDecimal->setlong_1($zVector);
    }
    public function addVelocityi_3($magnitude, $angle, $otherAngle) {
        $xVector = (\JR::ldiv($this->axisMathVectorUtil->calculateX_2($magnitude, $angle), $this->velocityXBasicDecimal->getScaledFactorValue_0()));
        $yVector = (\JR::ldiv($this->axisMathVectorUtil->calculateY_2($magnitude, $angle), $this->velocityYBasicDecimal->getScaledFactorValue_0()));
        $zVector = (\JR::ldiv($this->axisMathVectorUtil->calculateZ_2($magnitude, $otherAngle), $this->velocityZBasicDecimal->getScaledFactorValue_0()));
        $this->velocityXBasicDecimal->addlong_1($xVector);
        $this->velocityYBasicDecimal->addlong_1($yVector);
        $this->velocityZBasicDecimal->addlong_1($zVector);
    }
    public function toString_0() {
        $commonSeps = \org\allbinary\string\CommonSeps::getInstance_0();
        $positionStrings = \org\allbinary\math\PositionStrings::getInstance_0();
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringUtil = \org\allbinary\logic\string\StringUtil::getInstance_0();
        $stringBuffer->append_1('Velocity ');
        $stringBuffer->append_1($positionStrings->X_LABEL);
        $stringBuffer->append_1($stringUtil->toString_1($this->velocityXBasicDecimal));
        $stringBuffer->append_1($commonSeps->SPACE);
        $stringBuffer->append_1($positionStrings->Y_LABEL);
        $stringBuffer->append_1($stringUtil->toString_1($this->velocityYBasicDecimal));
        $stringBuffer->append_1($commonSeps->SPACE);
        $stringBuffer->append_1($positionStrings->Z_LABEL);
        $stringBuffer->append_1($stringUtil->toString_1($this->velocityZBasicDecimal));
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\game\physics\velocity\BasicVelocityProperties::jclinit();

