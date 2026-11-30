<?php
// Generated Code Do Not Modify
namespace org\allbinary\canvas;

class CustomGameMenuUtil extends \java\lang\Object_ {
    public static $jci_CustomGameMenuUtil = false;

    public static function jclinit() {
        if (self::$jci_CustomGameMenuUtil) {
            return;
        }
        self::$jci_CustomGameMenuUtil = true;
    }

    public function initFields_CustomGameMenuUtil() {
        return $this;
    }

    public function jinit_CustomGameMenuUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_CustomGameMenuUtil();
        return $this;
    }
    public static function add_1($canvas) {
        $gameCommandsFactory = \org\allbinary\game\commands\GameCommandsFactory::getInstance_0();
        if (\org\allbinary\AppletUtil::isAppletLoader_1($canvas)) {
        } else if (\org\allbinary\J2MEUtil::isHTML_0()) {
        } else {
            $canvas->addCommand_1($gameCommandsFactory->EXIT_COMMAND);
        }
    }
}

\org\allbinary\canvas\CustomGameMenuUtil::jclinit();

