<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\media;

class MediaIOUtil extends \java\lang\Object_ {
    public static $jci_MediaIOUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_MediaIOUtil) {
            return;
        }
        self::$jci_MediaIOUtil = true;
        self::$instance = (new \org\allbinary\logic\visual\media\MediaIOUtil())->jinit_MediaIOUtil_0();
    }

    public function initFields_MediaIOUtil() {
        return $this;
    }

    public function jinit_MediaIOUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_MediaIOUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function getReaderFormatNames_0() {
        return \javax\imageio\ImageIO::getReaderFormatNames_0();
    }
    public function getWriterFormatNames_0() {
        return \javax\imageio\ImageIO::getWriterFormatNames_0();
    }
}

\org\allbinary\logic\visual\media\MediaIOUtil::jclinit();

