<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image\comparison\motion;

class ConstrainedMotionRectangles extends \org\allbinary\media\image\comparison\motion\MotionRectangles {
    public $logUtil = null;
    public $motionRectangleConstraintsInterface = null;
    public static $jci_ConstrainedMotionRectangles = false;
    public static $NAME = 'constrainedMotionRectangles_';

    public static function jclinit() {
        if (self::$jci_ConstrainedMotionRectangles) {
            return;
        }
        self::$jci_ConstrainedMotionRectangles = true;
    }

    public function initFields_ConstrainedMotionRectangles() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_ConstrainedMotionRectangles_2($motionRectangleConstraintsInterface, $motionRectangles) {
        $this->jinit_MotionRectangles_2(self::$NAME, $motionRectangles->getImageComparisonResult_0());
        $this->initFields_ConstrainedMotionRectangles();
        $this->setMotionRectangleConstraintsInterface_1($motionRectangleConstraintsInterface);
        return $this;
    }
    public function applyMotionRectangleConstraints_1($motionRectangles) {
        $this->logUtil->putF_3(('Start - Size Before: ' . ($motionRectangles->getVector_0()->size_0())), $this, 'applyMotionRectangleConstraints');
        $bufferedImageArray = $motionRectangles->getImageComparisonResult_0()->getBufferedImages_0();
        $bufferedImage = $bufferedImageArray[1];
        $vector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $vector2 = $motionRectangles->getVector_0();
        $size = $vector2->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $motionRectangle = $vector2->get_1($index);
            $rectangle = $motionRectangle->getRectangle_0();
            $isTooSmall = $this->getMotionRectangleConstraintsInterface_0()->isTooSmall_1($rectangle);
            if ($isTooSmall) {
                continue;
            }
            $isAreaTooSmall = $this->getMotionRectangleConstraintsInterface_0()->isAreaTooSmall_1($rectangle);
            if ($isAreaTooSmall) {
                continue;
            }
            $isTooBig = $this->getMotionRectangleConstraintsInterface_0()->isTooBig_1($rectangle);
            if ($isTooBig) {
                continue;
            }
            $isValid = $this->getMotionRectangleConstraintsInterface_0()->isValid_3($this->getImageComparisonResult_0()->getFrameTwo_0(), $bufferedImage, $motionRectangle->getRectangle_0());
            if ((!$isValid)) {
                continue;
            }
            if (((((!$isTooSmall) && (!$isAreaTooSmall)) && (!$isTooBig)) && $isValid)) {
                $vector->add_1($motionRectangle);
            }
        }
        $this->setVector_1($vector);
    }
    public function getMotionRectangleConstraintsInterface_0() {
        return $this->motionRectangleConstraintsInterface;
    }
    public function setMotionRectangleConstraintsInterface_1($motionRectangleConstraintsInterface) {
        $this->motionRectangleConstraintsInterface = $motionRectangleConstraintsInterface;
    }
}

\org\allbinary\media\image\comparison\motion\ConstrainedMotionRectangles::jclinit();

