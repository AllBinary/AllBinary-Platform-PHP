<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\displayable\canvas;

class NullAllBinaryGameCanvas extends \java\lang\Object_ implements \org\allbinary\game\displayable\canvas\AllBinaryGameCanvasInterface {
    public static $jci_NullAllBinaryGameCanvas = false;
    public static $NULL_ALLBINARY_GAME_CANVAS = null;

    public static function jclinit() {
        if (self::$jci_NullAllBinaryGameCanvas) {
            return;
        }
        self::$jci_NullAllBinaryGameCanvas = true;
        self::$NULL_ALLBINARY_GAME_CANVAS = (new \org\allbinary\game\displayable\canvas\NullAllBinaryGameCanvas())->jinit_NullAllBinaryGameCanvas_0();
    }

    public function initFields_NullAllBinaryGameCanvas() {
        return $this;
    }

    public function jinit_NullAllBinaryGameCanvas_0() {
        $this->jinit_Object_0();
        $this->initFields_NullAllBinaryGameCanvas();
        return $this;
    }
    public function getLayerManager_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function addCommand_1($cmd) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getHeight_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getWidth_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function removeCommand_1($cmd) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function setCommandListener_1($l) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
}

\org\allbinary\game\displayable\canvas\NullAllBinaryGameCanvas::jclinit();

