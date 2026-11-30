<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\displayable\canvas;

class NoMenuInputProcessor extends \org\allbinary\game\displayable\canvas\BasicMenuInputProcessor {
    public static $jci_NoMenuInputProcessor = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_NoMenuInputProcessor) {
            return;
        }
        self::$jci_NoMenuInputProcessor = true;
        self::$SINGLETON = (new \org\allbinary\game\displayable\canvas\NoMenuInputProcessor())->jinit_NoMenuInputProcessor_0();
    }

    public function initFields_NoMenuInputProcessor() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
    public function jinit_NoMenuInputProcessor_0() {
        $this->jinit_BasicMenuInputProcessor_3(\org\allbinary\util\BasicArrayListUtil::getInstance_0()->getImmutableInstance_0(), -1, \javax\microedition\lcdui\NullCanvas::$NULL_CANVAS);
        $this->initFields_NoMenuInputProcessor();
        return $this;
    }
    public function onDownGameKeyEvent_1($gameKeyEvent) {
    }
    public function onUpGameKeyEvent_1($gameKeyEvent) {
    }
    public function onMotionGestureEvent_1($motionGestureEvent) {
    }
}

\org\allbinary\game\displayable\canvas\NoMenuInputProcessor::jclinit();

