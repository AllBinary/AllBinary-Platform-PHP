<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\media\image\capture;

class ProcessingFrameIndexFactory extends \java\lang\Object_ {
    public static $jci_ProcessingFrameIndexFactory = false;
    public static $currentFrame = 0;

    public static function jclinit() {
        if (self::$jci_ProcessingFrameIndexFactory) {
            return;
        }
        self::$jci_ProcessingFrameIndexFactory = true;
    }

    public function initFields_ProcessingFrameIndexFactory() {
        return $this;
    }
    public function jinit_ProcessingFrameIndexFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_ProcessingFrameIndexFactory();
        return $this;
    }
    public static function next_0() {
        return \JR::postInc(self::$currentFrame, +1, 'LONG');
    }
}

\org\allbinary\input\media\image\capture\ProcessingFrameIndexFactory::jclinit();

