<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\init;

class InitInfoDocument extends \java\lang\Object_ {
    public $initInfoDocument = null;
    public static $jci_InitInfoDocument = false;

    public static function jclinit() {
        if (self::$jci_InitInfoDocument) {
            return;
        }
        self::$jci_InitInfoDocument = true;
    }

    public function initFields_InitInfoDocument() {
        return $this;
    }
    public function jinit_InitInfoDocument_0() {
        $this->jinit_Object_0();
        $this->initFields_InitInfoDocument();
        return $this;
    }
}

\org\allbinary\business\init\InitInfoDocument::jclinit();

