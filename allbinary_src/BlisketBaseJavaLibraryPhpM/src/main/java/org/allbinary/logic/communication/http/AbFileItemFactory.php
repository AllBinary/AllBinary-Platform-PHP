<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\http;

class AbFileItemFactory extends \org\apache\commons\fileupload\DefaultFileItemFactory {
    public static $jci_AbFileItemFactory = false;

    public static function jclinit() {
        if (self::$jci_AbFileItemFactory) {
            return;
        }
        self::$jci_AbFileItemFactory = true;
    }

    public function initFields_AbFileItemFactory() {
        return $this;
    }
    public function jinit_AbFileItemFactory_0() {
        $this->jinit_DefaultFileItemFactory_0();
        $this->initFields_AbFileItemFactory();
        return $this;
    }
}

\org\allbinary\logic\communication\http\AbFileItemFactory::jclinit();

