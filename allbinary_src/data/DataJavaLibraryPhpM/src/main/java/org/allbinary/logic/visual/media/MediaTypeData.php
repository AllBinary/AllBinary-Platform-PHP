<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\media;

class MediaTypeData extends \java\lang\Object_ {
    public $RESIZABLE_MEDIA = null;
    public $NOT_RESIZABLE_MEDIA = null;
    public static $jci_MediaTypeData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_MediaTypeData) {
            return;
        }
        self::$jci_MediaTypeData = true;
        self::$instance = (new \org\allbinary\logic\visual\media\MediaTypeData())->jinit_MediaTypeData_0();
    }

    public function initFields_MediaTypeData() {
        $this->RESIZABLE_MEDIA = 'RESIZABLE_MEDIA';
        $this->NOT_RESIZABLE_MEDIA = 'NOT_RESIZABLE_MEDIA';
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_MediaTypeData_0() {
        $this->jinit_Object_0();
        $this->initFields_MediaTypeData();
        return $this;
    }
}

\org\allbinary\logic\visual\media\MediaTypeData::jclinit();

