<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image\comparison\motion;

class MotionRectanglesResultsFrameCacheable extends \java\lang\Object_ implements \org\allbinary\logic\util\cache\CacheableInterface {
    public $motionRectangles = null;
    public $frame = null;
    public static $jci_MotionRectanglesResultsFrameCacheable = false;

    public static function jclinit() {
        if (self::$jci_MotionRectanglesResultsFrameCacheable) {
            return;
        }
        self::$jci_MotionRectanglesResultsFrameCacheable = true;
    }

    public function initFields_MotionRectanglesResultsFrameCacheable() {
        return $this;
    }
    public function jinit_MotionRectanglesResultsFrameCacheable_2($motionRectangles, $frame) {
        $this->jinit_Object_0();
        $this->initFields_MotionRectanglesResultsFrameCacheable();
        $this->frame = $frame;
        $this->setMotionRectangles_1($motionRectangles);
        return $this;
    }
    public function getKey_0() {
        return $this->frame;
    }
    public function getMotionRectangles_0() {
        return $this->motionRectangles;
    }
    public function setMotionRectangles_1($motionRectangles) {
        $this->motionRectangles = $motionRectangles;
    }
    public function toString_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1(\JR::getClass($this)->getName_0());
        $stringBuffer->append_1(' Frame: ');
        $stringBuffer->append_1(\JV::toString_0($this->getKey_0()));
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\media\image\comparison\motion\MotionRectanglesResultsFrameCacheable::jclinit();

