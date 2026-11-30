<?php
// Generated Code Do Not Modify
namespace org\allbinary\android;

class NullAndroidCanvas extends \java\lang\Object_ {
    public static $jci_NullAndroidCanvas = false;
    public static $NULL_CANVAS = null;
    public static $NULL_MEDIA_PLAYER = null;

    public static function jclinit() {
        if (self::$jci_NullAndroidCanvas) {
            return;
        }
        self::$jci_NullAndroidCanvas = true;
        self::$NULL_CANVAS = (new \android\graphics\Canvas())->jinit_Canvas_0();
        self::$NULL_MEDIA_PLAYER = (new \android\media\MediaPlayer())->jinit_MediaPlayer_0();
    }

    public function initFields_NullAndroidCanvas() {
        return $this;
    }

    public function jinit_NullAndroidCanvas_0() {
        $this->jinit_Object_0();
        $this->initFields_NullAndroidCanvas();
        return $this;
    }
}

\org\allbinary\android\NullAndroidCanvas::jclinit();

