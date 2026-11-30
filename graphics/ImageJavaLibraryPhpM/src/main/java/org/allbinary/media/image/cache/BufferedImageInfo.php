<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image\cache;

class BufferedImageInfo extends \java\lang\Object_ {
    public $width = 0;
    public $height = 0;
    public $type = 0;
    public static $jci_BufferedImageInfo = false;

    public static function jclinit() {
        if (self::$jci_BufferedImageInfo) {
            return;
        }
        self::$jci_BufferedImageInfo = true;
    }

    public function initFields_BufferedImageInfo() {
        return $this;
    }
    public function jinit_BufferedImageInfo_3($width, $height, $type) {
        $this->jinit_Object_0();
        $this->initFields_BufferedImageInfo();
        $this->width = $width;
        $this->height = $height;
        $this->type = $type;
        return $this;
    }
    public function getWidth_0() {
        return $this->width;
    }
    public function setWidth_1($width) {
        $this->width = $width;
    }
    public function getHeight_0() {
        return $this->height;
    }
    public function setHeight_1($height) {
        $this->height = $height;
    }
    public function getType_0() {
        return $this->type;
    }
    public function setType_1($type) {
        $this->type = $type;
    }
    public function toString_0() {
        $commonLabels = \org\allbinary\string\CommonLabels::getInstance_0();
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1('BufferedImageInfo -');
        $stringBuffer->append_1($commonLabels->WIDTH_LABEL);
        $stringBuffer->appendint_1($this->getWidth_0());
        $stringBuffer->append_1($commonLabels->HEIGHT_LABEL);
        $stringBuffer->appendint_1($this->getHeight_0());
        $stringBuffer->append_1(' Type: ');
        $stringBuffer->appendint_1($this->getType_0());
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\media\image\cache\BufferedImageInfo::jclinit();

