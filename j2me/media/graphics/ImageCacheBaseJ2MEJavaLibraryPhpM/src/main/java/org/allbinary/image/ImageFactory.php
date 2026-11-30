<?php
// Generated Code Do Not Modify
namespace org\allbinary\image;

class ImageFactory extends \java\lang\Object_ {
    public static $jci_ImageFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ImageFactory) {
            return;
        }
        self::$jci_ImageFactory = true;
        self::$instance = (new \org\allbinary\image\ImageFactory())->jinit_ImageFactory_0();
    }

    public function initFields_ImageFactory() {
        return $this;
    }

    public function jinit_ImageFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_ImageFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function createImageUrl_1($url) {
        return \javax\microedition\lcdui\Image::createImage_1($url);
    }
    public function createImage_3($caller, $width, $height) {
        return \org\allbinary\MIDPUtil::getInstance_0()->createImageWH_2($width, $height);
    }
    public function createImageFromInputStream_2($key, $inputStream) {
        $image = \org\allbinary\MIDPUtil::getInstance_0()->createImageFromInputStream_1($inputStream);
        return $image;
    }
    public function createImageFromInputStream_1($inputStream) {
        return \org\allbinary\MIDPUtil::getInstance_0()->createImageFromInputStream_1($inputStream);
    }
}

\org\allbinary\image\ImageFactory::jclinit();

