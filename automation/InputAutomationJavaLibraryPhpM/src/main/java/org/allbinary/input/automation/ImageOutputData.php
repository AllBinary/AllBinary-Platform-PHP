<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation;

class ImageOutputData extends \java\lang\Object_ {
    public static $jci_ImageOutputData = false;
    public static $SAVE_PATH = null;

    public static function jclinit() {
        if (self::$jci_ImageOutputData) {
            return;
        }
        self::$jci_ImageOutputData = true;
        self::$SAVE_PATH = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1(\java\lang\System::getProperty_1('user.dir'))->appendchar_1(\org\allbinary\logic\io\file\FilePathData::getInstance_0()->SEPARATORCHAR)->append_1('saves')->appendchar_1(\org\allbinary\logic\io\file\FilePathData::getInstance_0()->SEPARATORCHAR)->toString_0();
    }

    public function initFields_ImageOutputData() {
        return $this;
    }
    public function jinit_ImageOutputData_0() {
        $this->jinit_Object_0();
        $this->initFields_ImageOutputData();
        return $this;
    }
}

\org\allbinary\input\automation\ImageOutputData::jclinit();

