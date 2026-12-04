<?php
// Generated Code Do Not Modify
namespace org\allbinary;

class MIDPUtil extends \java\lang\Object_ {
    public static $jci_MIDPUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_MIDPUtil) {
            return;
        }
        self::$jci_MIDPUtil = true;
        self::$instance = (new \org\allbinary\MIDPUtil())->jinit_MIDPUtil_0();
    }

    public function initFields_MIDPUtil() {
        return $this;
    }

    public function jinit_MIDPUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_MIDPUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function createImageWH_2($width, $height) {
        return \javax\microedition\lcdui\Image::createImageWH_2($width, $height);
    }
    public function createImageFromByteArray_3($imageData, $imageOffset, $imageLength) {
        return \javax\microedition\lcdui\Image::createImageFromByteArray_3($imageData, $imageOffset, $imageLength);
    }
    public function createImageFromInputStream_1($inputStream) {
        return \javax\microedition\lcdui\Image::createImageFromInputStream_1($inputStream);
    }
    public function createPlayerFromInputStream_2($inputStream, $type) {
        return \javax\microedition\media\Manager::createPlayerFromInputStream_2($inputStream, $type);
    }
    public function appendItem_2($form, $item) {
        return $form->appendItem_1($item);
    }
}

\org\allbinary\MIDPUtil::jclinit();

