<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\gesture;

class MotionGestureRecognizer extends \java\lang\Object_ {
    public $logUtil = null;
    public $j2seMath = null;
    public $origin = null;
    public $previous = null;
    public $intermediate = null;
    public $line = null;
    public $motionGesturesHandler = null;
    public $movedMotionGesturesHandler = null;
    public $scrolledMotionGesturesHandler = null;
    public $motionEventCircularPool = null;
    public static $jci_MotionGestureRecognizer = false;

    public static function jclinit() {
        if (self::$jci_MotionGestureRecognizer) {
            return;
        }
        self::$jci_MotionGestureRecognizer = true;
    }

    public function initFields_MotionGestureRecognizer() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->j2seMath = \org\allbinary\logic\math\J2SEMath::getInstance_0();
        $this->origin = \org\allbinary\graphics\PointFactory::getInstance_0()->ZERO_ZERO;
        $this->previous = $this->origin;
        $this->intermediate = $this->origin;
        $this->line = (new \org\allbinary\graphics\Line())->jinit_Line_2($this->origin, $this->origin);
        return $this;
    }
    public function jinit_MotionGestureRecognizer_1($id) {
        $this->jinit_Object_0();
        $this->initFields_MotionGestureRecognizer();
        $this->motionEventCircularPool = \org\allbinary\input\motion\gesture\observer\MotionEventCircularPool::createPool_1($id);
        $motionGesturesHandler = (new \org\allbinary\logic\util\event\handler\BasicEventHandler())->jinit_BasicEventHandler_0();
        $movedMotionGesturesHandler = $motionGesturesHandler;
        $scrolledMotionGesturesHandler = $motionGesturesHandler;
        try {
            $motionGesturesHandler = \org\allbinary\input\motion\gesture\observer\BasicMotionGesturesHandler::getInstance_0();
            $movedMotionGesturesHandler = \org\allbinary\input\motion\gesture\observer\MovedMotionGesturesHandler::getInstance_0();
            $scrolledMotionGesturesHandler = \org\allbinary\input\motion\gesture\observer\ScrolledMotionGesturesHandler::getInstance_0();
        } catch (\Throwable $jxN70082) {
            $jcN70082 = \JR::caught($jxN70082);
            if (($jcN70082 instanceof \java\lang\Exception)) {
                $e = $jcN70082;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->CONSTRUCTOR, $e);
            } else {
                throw $jxN70082;
            }
        }
        $this->motionGesturesHandler = $motionGesturesHandler;
        $this->movedMotionGesturesHandler = $movedMotionGesturesHandler;
        $this->scrolledMotionGesturesHandler = $scrolledMotionGesturesHandler;
        return $this;
    }
    public function processPressedMotionEvent_3($current, $deviceId, $button) {
        $this->intermediate = $this->origin;
        $this->previous = $this->origin;
        $event = $this->motionEventCircularPool->getInstance_1(\org\allbinary\input\motion\gesture\TouchMotionGestureFactory::getInstance_0()->PRESSED);
        $event->setPreviousPoint_1($this->previous);
        $event->setCurrentPoint_1($current);
        $this->motionGesturesHandler->fireEvent_1($event);
        return true;
    }
    public function processReleasedMotionEvent_3($current, $deviceId, $button) {
        $event = $this->motionEventCircularPool->getInstance_1(\org\allbinary\input\motion\gesture\TouchMotionGestureFactory::getInstance_0()->RELEASED);
        $event->setPreviousPoint_1($this->previous);
        $event->setCurrentPoint_1($current);
        $this->motionGesturesHandler->fireEvent_1($event);
        return true;
    }
    public function processDraggedMotionEvent_3($current, $deviceId, $buttonMask) {
        if ((($this->previous === $this->origin) || ($this->intermediate === $this->origin))) {
            $this->previous = $current;
            $this->intermediate = $current;
            return;
        }
        $this->line->setP1_1($this->previous);
        $this->line->setP2_1($current);
        $minimumMotionGesture = \org\allbinary\input\motion\gesture\configuration\MotionGestureConfigurationFactory::getInstance_0()->getMinimumMotionGesture_0();
        if ((($this->j2seMath->abs_1(\JR::f32($this->line->getDeltaX_0())) < $minimumMotionGesture) && ($this->j2seMath->abs_1(\JR::f32($this->line->getDeltaY_0())) < $minimumMotionGesture))) {
            $this->intermediate = $current;
            return;
        }
        $gradient = $this->line->getGradient_0();
        $absGradient = ((float) ($this->j2seMath->abs_1(\JR::f32($gradient))));
        $conf = \org\allbinary\input\motion\gesture\configuration\MotionGestureConfigurationFactory::getInstance_0();
        $touchMotionGestureFactory = \org\allbinary\input\motion\gesture\TouchMotionGestureFactory::getInstance_0();
        $newMotionGesture = $touchMotionGestureFactory->NO_MOTION;
        $diagonalToleranceHigher = 12.0;
        $diagonalToleranceLower = 12.0;
        if ($conf->isDiagonalMotionGestureAllowed_0()) {
            $diagonalToleranceHigher = ((float) ((\JR::i32(90 - $conf->getDiagonalTolerance_0()))));
            $diagonalToleranceLower = ((float) ($conf->getDiagonalTolerance_0()));
        }
        if (($absGradient > \java\lang\Math::tan_1(\java\lang\Math::toRadians_1($diagonalToleranceHigher)))) {
            if (($this->line->getDeltaY_0() > 0.0)) {
                $newMotionGesture = $touchMotionGestureFactory->UP;
            } else {
                $newMotionGesture = $touchMotionGestureFactory->DOWN;
            }
        } else {
            if (($absGradient < \java\lang\Math::tan_1(\java\lang\Math::toRadians_1($diagonalToleranceLower)))) {
                if (($this->line->getDeltaX_0() > 0.0)) {
                    $newMotionGesture = $touchMotionGestureFactory->LEFT;
                } else {
                    $newMotionGesture = $touchMotionGestureFactory->RIGHT;
                }
            } else {
                if (($gradient > 0.0)) {
                    if (($this->line->getDeltaX_0() > 0.0)) {
                        $newMotionGesture = $touchMotionGestureFactory->DIAGONAL_UP_LEFT;
                    } else {
                        $newMotionGesture = $touchMotionGestureFactory->DIAGONAL_DOWN_RIGHT;
                    }
                } else {
                    if (($this->line->getDeltaX_0() > 0.0)) {
                        $newMotionGesture = $touchMotionGestureFactory->DIAGONAL_DOWN_LEFT;
                    } else {
                        $newMotionGesture = $touchMotionGestureFactory->DIAGONAL_UP_RIGHT;
                    }
                }
            }
        }
        $this->previous = $current;
        $this->intermediate = $current;
        $event = $this->motionEventCircularPool->getInstance_1($newMotionGesture);
        $event->setPreviousPoint_1($this->previous);
        $event->setCurrentPoint_1($current);
        $this->motionGesturesHandler->fireEvent_1($event);
        return;
    }
    public function processMovedMotionEvent_3($current, $deviceId, $button) {
        $event = $this->motionEventCircularPool->getInstance_1(\org\allbinary\input\motion\gesture\TouchMotionGestureFactory::getInstance_0()->NO_MOTION);
        $event->setPreviousPoint_1($this->previous);
        $event->setCurrentPoint_1($current);
        $this->movedMotionGesturesHandler->fireEvent_1($event);
        return true;
    }
    public function processScrolledMotionEvent_3($current, $deviceId, $button) {
        $touchMotionGestureFactory = \org\allbinary\input\motion\gesture\TouchMotionGestureFactory::getInstance_0();
        $newMotionGesture = $touchMotionGestureFactory->NO_MOTION;
        if (($button > 0)) {
            $newMotionGesture = $touchMotionGestureFactory->SCROLL_UP;
        } else if (($button < 0)) {
            $newMotionGesture = $touchMotionGestureFactory->SCROLL_DOWN;
        }
        $event = $this->motionEventCircularPool->getInstance_1($newMotionGesture);
        $event->setPreviousPoint_1($this->previous);
        $event->setCurrentPoint_1($current);
        $this->scrolledMotionGesturesHandler->fireEvent_1($event);
        return true;
    }
    public function getMotionGesturesHandler_0() {
        return $this->motionGesturesHandler;
    }
}

\org\allbinary\input\motion\gesture\MotionGestureRecognizer::jclinit();

