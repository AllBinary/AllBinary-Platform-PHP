<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ai\path;

class BasicDirectionAIHelper extends \java\lang\Object_ {
    public $name = null;
    public $angleInfo = null;
    public static $jci_BasicDirectionAIHelper = false;

    public static function jclinit() {
        if (self::$jci_BasicDirectionAIHelper) {
            return;
        }
        self::$jci_BasicDirectionAIHelper = true;
    }

    public function initFields_BasicDirectionAIHelper() {
        return $this;
    }
    public function jinit_BasicDirectionAIHelper_2($name, $angleInfo) {
        $this->jinit_Object_0();
        $this->initFields_BasicDirectionAIHelper();
        $this->name = $name;
        $this->angleInfo = $angleInfo;
        return $this;
    }
    public function turnAI_1($frame) {
        $keyDirection = -1;
        $directionAngle = $this->angleInfo->getAngleIncrementInfo_0()->getFrameAngle_1($frame);
        $angle = $this->angleInfo->getAngle_0();
        $degrees = \java\lang\Math::abs_1(\JR::i32($directionAngle - $angle));
        if (($degrees < 180)) {
            if (($angle > $directionAngle)) {
                $keyDirection = \javax\microedition\lcdui\Canvas::$LEFT;
            } else if (($angle < $directionAngle)) {
                $keyDirection = \javax\microedition\lcdui\Canvas::$RIGHT;
            }
        } else {
            if (($angle > $directionAngle)) {
                $keyDirection = \javax\microedition\lcdui\Canvas::$RIGHT;
            } else if (($angle < $directionAngle)) {
                $keyDirection = \javax\microedition\lcdui\Canvas::$LEFT;
            }
        }
        return $keyDirection;
    }
    public function getAIKeyPressed_1($frame) {
        $angle = \JR::i16($this->angleInfo->getAngleIncrementInfo_0()->getFrameAngle_1(\JN::intValue_0($frame)));
        if (($this->angleInfo->getAngle_0() != $angle)) {
            return $this->turnAI_1(\JN::intValue_0($frame));
        } else {
            return \javax\microedition\lcdui\Canvas::$UP;
        }
    }
    public function getAIKeyPressedFromDirection_1($geographicMapDirectionData) {
        $keyDirection = -1;
        $angleIncrementInfo = $this->angleInfo->getAngleIncrementInfo_0();
        $directionFactory = \org\allbinary\direction\DirectionFactory::getInstance_0();
        if ((\JR::same($geographicMapDirectionData, $directionFactory->DOWN))) {
            $keyDirection = $this->getAIKeyPressed_1($angleIncrementInfo->DOWN_FRAME);
        } else if ((\JR::same($geographicMapDirectionData, $directionFactory->UP))) {
            $keyDirection = $this->getAIKeyPressed_1($angleIncrementInfo->UP_FRAME);
        } else if ((\JR::same($geographicMapDirectionData, $directionFactory->LEFT))) {
            $keyDirection = $this->getAIKeyPressed_1($angleIncrementInfo->LEFT_FRAME);
        } else if ((\JR::same($geographicMapDirectionData, $directionFactory->RIGHT))) {
            $keyDirection = $this->getAIKeyPressed_1($angleIncrementInfo->RIGHT_FRAME);
        }
        return $keyDirection;
    }
    public function getAngleInfoP_0() {
        return $this->angleInfo;
    }
    public function getName_0() {
        return $this->name;
    }
}

\org\allbinary\game\ai\path\BasicDirectionAIHelper::jclinit();

