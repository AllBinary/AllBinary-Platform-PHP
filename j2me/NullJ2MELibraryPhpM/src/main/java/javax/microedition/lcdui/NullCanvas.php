<?php
// Generated Code Do Not Modify
namespace javax\microedition\lcdui;

class NullCanvas extends \javax\microedition\lcdui\Canvas {
    public static $jci_NullCanvas = false;
    public static $NULL_CANVAS = null;

    public static function jclinit() {
        if (self::$jci_NullCanvas) {
            return;
        }
        self::$jci_NullCanvas = true;
        self::$NULL_CANVAS = (new \javax\microedition\lcdui\NullCanvas())->jinit_NullCanvas_0();
    }

    public function initFields_NullCanvas() {
        return $this;
    }
    public function jinit_NullCanvas_0() {
        $this->jinit_Canvas_0();
        $this->initFields_NullCanvas();
        return $this;
    }
    public function setFullScreenMode_1($mode) {
    }
    public function sizeChanged_2($w, $h) {
    }
    public function getCommandStack_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function isCommand_1($command) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function addCommand_1($command) {
    }
    public function removeCommand_1($command) {
    }
    public function removeAllCommands_0() {
    }
    public function setCommandListener_1($l) {
    }
    public function getCustomCommandListener_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function isPaused_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function removePauseCommand_0() {
    }
    public function pause_0() {
    }
    public function unPause_0() {
    }
    public function process_0() {
    }
    public function paint_1($graphics) {
    }
    public function destroy_0() {
    }
    public function setPaused_1($isPaused) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function pointerDragged_2($x, $y) {
    }
    public function pointerPressed_2($x, $y) {
    }
    public function pointerReleased_2($x, $y) {
    }
}

\javax\microedition\lcdui\NullCanvas::jclinit();

