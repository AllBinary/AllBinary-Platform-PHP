<?php
// Generated Code Do Not Modify
namespace javax\microedition\lcdui;

class PreLoadPlatformImage extends \javax\microedition\lcdui\PlatformImage {
    public static $jci_PreLoadPlatformImage = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_PreLoadPlatformImage) {
            return;
        }
        self::$jci_PreLoadPlatformImage = true;
        self::$instance = (new \javax\microedition\lcdui\PreLoadPlatformImage())->jinit_PreLoadPlatformImage_0();
    }

    public function initFields_PreLoadPlatformImage() {
        return $this;
    }

    public function jinit_PreLoadPlatformImage_0() {
        $this->jinit_PlatformImage_0();
        $this->initFields_PreLoadPlatformImage();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\javax\microedition\lcdui\PreLoadPlatformImage::jclinit();

